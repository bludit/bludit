<?php defined('BLUDIT') or die('Bludit CMS.');

/*
 | OAuth 2.1 authorization server for the MCP endpoint
 |
 | The MCP client registers itself (RFC 7591), sends the user to the authorization
 | page, the user logs in with the Bludit account and allows the access, and the
 | app gets an access token bound to that user. The token carries the role of
 | the user, nothing else to configure.
 |
 | Everything is stored on one file in the workspace of the plugin, the file is
 | only read by the requests to the MCP and OAuth endpoints. The tokens are
 | stored hashed, a copy of the file is not enough to use them.
 */
class McpOAuth
{
	const ACCESS_TOKEN_TTL = 3600;		// 1 hour
	const REFRESH_TOKEN_TTL = 2592000;	// 30 days, renewed on every refresh
	const CODE_TTL = 300;			// 5 minutes
	const UNUSED_CLIENT_TTL = 86400;	// Registered apps the user never allowed
	const MAX_CLIENTS = 500;

	private $file;
	private $dbJSON = null;
	private $plugin;

	function __construct($plugin)
	{
		$this->plugin = $plugin;
		$this->file = $plugin->workspace() . 'oauth.php';
	}

	// URLS
	// ------------------------------------------------------------------------

	// The issuer is the base URL of the site, https://example.com or https://example.com/blog
	public function issuer()
	{
		return rtrim(DOMAIN_BASE, '/');
	}

	// The MCP endpoint, the tokens are issued for this resource only
	public function resource()
	{
		return DOMAIN_BASE . 'mcp';
	}

	public function protectedResourceMetadataURL()
	{
		return DOMAIN_BASE . '.well-known/oauth-protected-resource/mcp';
	}

	// STORAGE
	// ------------------------------------------------------------------------

	private function &db()
	{
		if ($this->dbJSON === null) {
			$directory = dirname($this->file);
			if (!is_dir($directory)) {
				mkdir($directory, DIR_PERMISSIONS, true);
			}
			$this->dbJSON = new dbJSON($this->file);
			$this->dbJSON->db = array_merge(
				array('clients' => array(), 'codes' => array(), 'grants' => array()),
				$this->dbJSON->db
			);
		}
		return $this->dbJSON->db;
	}

	private function save()
	{
		$this->prune();
		return $this->dbJSON->save();
	}

	// Nothing is acknowledged to the app before it is stored, a client ID,
	// code or token the next request can't find is worse than an error
	private function commit()
	{
		if (!$this->save()) {
			self::oauthError(500, 'server_error', 'The database could not be saved.');
		}
	}

	// Removes what is expired, the codes, the grants the app stopped refreshing
	// and the apps registered but never allowed by a user
	private function prune()
	{
		$db = &$this->db();
		$now = time();

		foreach ($db['codes'] as $hash => $code) {
			if ($code['expires'] < $now) {
				unset($db['codes'][$hash]);
			}
		}

		$clientsInUse = array();
		foreach ($db['grants'] as $id => $grant) {
			// Expired, or the user was deleted, the tokens can't work anymore
			if ($grant['refreshExpires'] < $now || !$this->grantAccountExists($grant)) {
				unset($db['grants'][$id]);
				continue;
			}
			$clientsInUse[$grant['clientId']] = true;
		}
		foreach ($db['codes'] as $code) {
			$clientsInUse[$code['clientId']] = true;
		}

		foreach ($db['clients'] as $clientId => $client) {
			if (!isset($clientsInUse[$clientId]) && ($client['created'] + self::UNUSED_CLIENT_TTL < $now)) {
				unset($db['clients'][$clientId]);
			}
		}

		// The registration endpoint is public, keep the file small even when
		// someone registers apps in a loop. The oldest unused apps go first.
		if (count($db['clients']) > self::MAX_CLIENTS) {
			uasort($db['clients'], function ($a, $b) {
				return $a['created'] - $b['created'];
			});
			foreach ($db['clients'] as $clientId => $client) {
				if (count($db['clients']) <= self::MAX_CLIENTS) {
					break;
				}
				if (!isset($clientsInUse[$clientId])) {
					unset($db['clients'][$clientId]);
				}
			}
		}
	}

	private static function hash($token)
	{
		return hash('sha256', (string) $token);
	}

	private static function randomToken()
	{
		return bin2hex(random_bytes(32));
	}

	// Returns the user if it exists and it is enabled, FALSE otherwise
	private function activeUser($username)
	{
		global $users;
		$userDB = $users->getUserDB($username);
		if ($userDB === false || $userDB['password'] === '!') {
			return false;
		}
		return $userDB;
	}

	// The account of a grant still exists, enabled or disabled. FALSE when the
	// user was deleted, or deleted and created again with the same username.
	private function grantAccountExists($grant)
	{
		global $users;
		$userDB = $users->getUserDB($grant['username']);
		return $userDB !== false && isset($grant['registered']) && $grant['registered'] === $userDB['registered'];
	}

	// The user of a code or grant, only while it is the same account that
	// allowed the access. A user deleted and created again with the same
	// username has another registration date and has to allow it again.
	private function grantUser($grant)
	{
		$userDB = $this->activeUser($grant['username']);
		if ($userDB === false || !isset($grant['registered']) || $grant['registered'] !== $userDB['registered']) {
			return false;
		}
		return $userDB;
	}

	// The resource is optional for old clients, when present it must be the MCP endpoint
	private function isValidResource($resource)
	{
		if ($resource === '' || $resource === null) {
			return true;
		}
		return self::normalizeURL($resource) === self::normalizeURL($this->resource());
	}

	private static function normalizeURL($url)
	{
		$parts = parse_url((string) $url);
		if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
			return '';
		}
		$normalized = strtolower($parts['scheme']) . '://' . strtolower($parts['host']);
		if (!empty($parts['port'])) {
			$normalized .= ':' . $parts['port'];
		}
		$path = isset($parts['path']) ? rtrim($parts['path'], '/') : '';
		return $normalized . $path;
	}

	// Redirect URIs: HTTPS, HTTP only for the loopback, or the custom scheme of
	// a desktop app (cursor://, vscode://). Never a scheme that runs code.
	public static function isValidRedirectURI($uri)
	{
		if (!is_string($uri) || $uri === '' || strlen($uri) > 2000) {
			return false;
		}
		$parts = parse_url($uri);
		if (!is_array($parts) || empty($parts['scheme']) || isset($parts['fragment'])) {
			return false;
		}
		$scheme = strtolower($parts['scheme']);
		if ($scheme === 'https') {
			return !empty($parts['host']);
		}
		if ($scheme === 'http') {
			$host = isset($parts['host']) ? strtolower(trim($parts['host'], '[]')) : '';
			return in_array($host, array('localhost', '127.0.0.1', '::1'), true);
		}
		$forbidden = array('javascript', 'data', 'file', 'vbscript', 'blob', 'about', 'ftp', 'ws', 'wss');
		if (in_array($scheme, $forbidden, true)) {
			return false;
		}
		return (bool) preg_match('/^[a-z][a-z0-9+.\-]*$/', $scheme);
	}

	// What the user sees to recognize where the code goes, the host or the custom scheme
	public static function redirectHost($uri)
	{
		$parts = parse_url($uri);
		if (!empty($parts['host'])) {
			return $parts['host'] . (empty($parts['port']) ? '' : ':' . $parts['port']);
		}
		return isset($parts['scheme']) ? $parts['scheme'] . '://' : $uri;
	}

	// RESPONSES
	// ------------------------------------------------------------------------

	// The endpoints are called from servers and from browser apps (MCP Inspector).
	// They are authenticated with tokens in headers, never with cookies, so any
	// origin is allowed.
	public static function sendCorsHeaders()
	{
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
		header('Access-Control-Allow-Headers: Authorization, Content-Type, Accept, MCP-Protocol-Version, Mcp-Session-Id, Last-Event-ID');
		header('Access-Control-Expose-Headers: WWW-Authenticate, Mcp-Session-Id');
		header('Access-Control-Max-Age: 86400');
	}

	public static function json($code, $data)
	{
		http_response_code($code);
		self::sendCorsHeaders();
		header('Cache-Control: no-store');
		header('Content-Type: application/json');
		exit(json_encode($data, JSON_UNESCAPED_SLASHES));
	}

	private static function oauthError($code, $error, $description)
	{
		self::json($code, array('error' => $error, 'error_description' => $description));
	}

	private static function preflight()
	{
		if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
			http_response_code(204);
			self::sendCorsHeaders();
			exit();
		}
	}

	// Inputs of the token and register endpoints, form encoded or JSON
	private static function inputs()
	{
		if (!empty($_POST)) {
			return $_POST;
		}
		$decoded = json_decode((string) file_get_contents('php://input'), true);
		return is_array($decoded) ? $decoded : array();
	}

	private static function input($inputs, $key)
	{
		return (isset($inputs[$key]) && is_string($inputs[$key])) ? trim($inputs[$key]) : '';
	}

	// METADATA
	// ------------------------------------------------------------------------

	// RFC 9728
	public function protectedResourceMetadata()
	{
		global $site;
		self::preflight();
		self::json(200, array(
			'resource' => $this->resource(),
			'authorization_servers' => array($this->issuer()),
			'bearer_methods_supported' => array('header'),
			'resource_name' => $site->title()
		));
	}

	// RFC 8414, also served as OpenID Connect discovery. A site installed on a
	// subdirectory can't answer on the root of the domain, the MCP clients try
	// <issuer>/.well-known/openid-configuration for that case.
	public function authorizationServerMetadata($openID = false)
	{
		self::preflight();
		$metadata = array(
			'issuer' => $this->issuer(),
			'authorization_endpoint' => DOMAIN_BASE . 'mcp/authorize',
			'token_endpoint' => DOMAIN_BASE . 'mcp/token',
			'registration_endpoint' => DOMAIN_BASE . 'mcp/register',
			'response_types_supported' => array('code'),
			'response_modes_supported' => array('query'),
			'grant_types_supported' => array('authorization_code', 'refresh_token'),
			'code_challenge_methods_supported' => array('S256'),
			'token_endpoint_auth_methods_supported' => array('none'),
			'authorization_response_iss_parameter_supported' => true,
			'client_id_metadata_document_supported' => false
		);

		// Fields the OpenID discovery format requires. No ID tokens are issued,
		// the clients only use the OAuth endpoints, the key set is empty.
		if ($openID) {
			$metadata['jwks_uri'] = DOMAIN_BASE . 'mcp/jwks';
			$metadata['subject_types_supported'] = array('public');
			$metadata['id_token_signing_alg_values_supported'] = array('RS256');
		}

		self::json(200, $metadata);
	}

	public function jwks()
	{
		self::preflight();
		self::json(200, array('keys' => array()));
	}

	// REGISTRATION, RFC 7591
	// ------------------------------------------------------------------------

	public function register()
	{
		self::preflight();
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Allow: POST');
			self::oauthError(405, 'invalid_request', 'Use POST.');
		}

		$inputs = self::inputs();

		$redirectURIs = isset($inputs['redirect_uris']) ? $inputs['redirect_uris'] : null;
		if (!is_array($redirectURIs) || empty($redirectURIs) || count($redirectURIs) > 10) {
			self::oauthError(400, 'invalid_redirect_uri', 'redirect_uris must have between 1 and 10 URIs.');
		}
		$redirectURIs = array_values($redirectURIs);
		foreach ($redirectURIs as $uri) {
			if (!self::isValidRedirectURI($uri)) {
				self::oauthError(400, 'invalid_redirect_uri', 'Redirect URIs must use HTTPS, HTTP on localhost, or the custom scheme of an app.');
			}
		}

		$name = self::input($inputs, 'client_name');
		$name = Text::truncate(trim(strip_tags($name)), 80, '');
		if ($name === '') {
			$name = 'MCP client';
		}

		$clientId = bin2hex(random_bytes(16));
		$now = time();

		$db = &$this->db();
		$db['clients'][$clientId] = array(
			'name' => $name,
			'redirectURIs' => $redirectURIs,
			'created' => $now
		);
		$this->commit();

		Log::set(__METHOD__ . LOG_SEP . 'MCP client registered: ' . $name);

		self::json(201, array(
			'client_id' => $clientId,
			'client_id_issued_at' => $now,
			'client_name' => $name,
			'redirect_uris' => $redirectURIs,
			'grant_types' => array('authorization_code', 'refresh_token'),
			'response_types' => array('code'),
			'token_endpoint_auth_method' => 'none'
		));
	}

	// AUTHORIZATION
	// ------------------------------------------------------------------------

	public function authorize()
	{
		global $security;
		global $login;
		global $L;
		global $site;

		// The page is never shown inside a frame, a hidden frame could get the click on Allow
		header('X-Frame-Options: DENY');
		header("Content-Security-Policy: frame-ancestors 'none'");
		header('Cache-Control: no-store');
		header('Referrer-Policy: no-referrer');

		$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
		$source = $isPost ? $_POST : $_GET;
		$params = array();
		foreach (array('response_type', 'client_id', 'redirect_uri', 'code_challenge', 'code_challenge_method', 'state', 'resource', 'scope') as $key) {
			$params[$key] = self::input($source, $key);
		}

		// Errors with the app or the redirect URI are shown on the page, the
		// user must never be sent to a URI that was not registered
		$db = &$this->db();
		if (!isset($db['clients'][$params['client_id']])) {
			$this->renderError();
		}
		$client = $db['clients'][$params['client_id']];

		// Optional when the app has only one, then the token request can omit it too
		if ($params['redirect_uri'] === '' && count($client['redirectURIs']) === 1) {
			$params['redirect_uri'] = $client['redirectURIs'][0];
		}
		if (!in_array($params['redirect_uri'], $client['redirectURIs'], true)) {
			$this->renderError();
		}

		// From here the errors go back to the app
		if ($params['response_type'] !== 'code') {
			$this->redirectError($params, 'unsupported_response_type', 'Only the response type code is supported.');
		}
		if ($params['code_challenge'] === '' || $params['code_challenge_method'] !== 'S256') {
			$this->redirectError($params, 'invalid_request', 'PKCE with S256 is required.');
		}
		if (!$this->isValidResource($params['resource'])) {
			$this->redirectError($params, 'invalid_target', 'The resource must be ' . $this->resource());
		}

		// The user logs in with the login form of the admin panel, the same
		// brute force protection and remember me, and comes back here. The
		// URL is kept in the session, never in a parameter that could point
		// to another site.
		$login = new Login();
		if (!$login->isLogged()) {
			Session::set('redirectAfterLogin', DOMAIN_BASE . 'mcp/authorize?' . http_build_query($params));
			Redirect::url(DOMAIN_ADMIN . 'login', 302);
		}
		if (empty($security->getTokenCSRF())) {
			$security->generateTokenCSRF();
		}

		if ($isPost) {
			$token = isset($_POST['tokenCSRF']) ? (string) $_POST['tokenCSRF'] : '';
			if (!$security->validateTokenCSRF($token)) {
				$this->renderError();
			}

			if (isset($_POST['deny'])) {
				$this->redirectError($params, 'access_denied', 'The user denied the access.');
			}

			// A user without a role that writes content can't connect an app
			if (in_array($login->role(), array('admin', 'editor', 'author'), true) && $this->activeUser($login->username()) !== false) {
				$this->issueCode($params, $login->username(), $client);
			}
		}

		$username = $login->username();
		$role = $login->role();
		$redirectHost = self::redirectHost($params['redirect_uri']);
		$tokenCSRF = $security->getTokenCSRF();
		$plugin = $this->plugin;
		include(dirname(__FILE__) . DS . 'views' . DS . 'consent.php');
		exit();
	}

	private function issueCode($params, $username, $client)
	{
		$code = self::randomToken();
		$db = &$this->db();
		$db['codes'][self::hash($code)] = array(
			'clientId' => $params['client_id'],
			'username' => $username,
			'registered' => $this->activeUser($username)['registered'],
			'redirectURI' => $params['redirect_uri'],
			'codeChallenge' => $params['code_challenge'],
			'expires' => time() + self::CODE_TTL
		);
		$this->commit();

		Log::set(__METHOD__ . LOG_SEP . 'MCP access allowed by ' . $username . ' for ' . $client['name']);

		$this->redirect($params['redirect_uri'], array(
			'code' => $code,
			'state' => $params['state'],
			'iss' => $this->issuer()
		));
	}

	private function redirectError($params, $error, $description)
	{
		$this->redirect($params['redirect_uri'], array(
			'error' => $error,
			'error_description' => $description,
			'state' => $params['state'],
			'iss' => $this->issuer()
		));
	}

	private function redirect($uri, $query)
	{
		if ($query['state'] === '') {
			unset($query['state']);
		}
		$separator = (strpos($uri, '?') === false) ? '?' : '&';
		header('Location: ' . $uri . $separator . http_build_query($query, '', '&', PHP_QUERY_RFC3986), true, 302);
		exit();
	}

	private function renderError()
	{
		global $L;
		global $site;
		http_response_code(400);
		$invalidRequest = true;
		$plugin = $this->plugin;
		include(dirname(__FILE__) . DS . 'views' . DS . 'consent.php');
		exit();
	}

	// TOKENS
	// ------------------------------------------------------------------------

	public function token()
	{
		self::preflight();
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Allow: POST');
			self::oauthError(405, 'invalid_request', 'Use POST.');
		}

		$inputs = self::inputs();
		$clientId = self::input($inputs, 'client_id');

		// Some clients send the client id with HTTP Basic even without a secret
		if ($clientId === '' && isset($_SERVER['PHP_AUTH_USER'])) {
			$clientId = (string) $_SERVER['PHP_AUTH_USER'];
		}

		$grantType = self::input($inputs, 'grant_type');
		if ($grantType === 'authorization_code') {
			$this->tokenFromCode($inputs, $clientId);
		} elseif ($grantType === 'refresh_token') {
			$this->tokenFromRefresh($inputs, $clientId);
		}
		self::oauthError(400, 'unsupported_grant_type', 'Use authorization_code or refresh_token.');
	}

	private function tokenFromCode($inputs, $clientId)
	{
		$db = &$this->db();
		$hash = self::hash(self::input($inputs, 'code'));
		if (!isset($db['codes'][$hash])) {
			self::oauthError(400, 'invalid_grant', 'The code is not valid or it was already used.');
		}

		// The code is used once, even if the request fails
		$code = $db['codes'][$hash];
		unset($db['codes'][$hash]);
		$this->commit();

		if ($code['expires'] < time()) {
			self::oauthError(400, 'invalid_grant', 'The code expired.');
		}
		if (!hash_equals($code['clientId'], $clientId)) {
			self::oauthError(400, 'invalid_grant', 'The code was issued to another client.');
		}
		$redirectURI = self::input($inputs, 'redirect_uri');
		// Required, unless the app has only one and the authorization could omit it
		$client = isset($db['clients'][$clientId]) ? $db['clients'][$clientId] : array('redirectURIs' => array());
		$optional = (count($client['redirectURIs']) === 1);
		if (($redirectURI !== '' || !$optional) && $redirectURI !== $code['redirectURI']) {
			self::oauthError(400, 'invalid_grant', 'The redirect_uri does not match.');
		}
		if (!$this->isValidResource(self::input($inputs, 'resource'))) {
			self::oauthError(400, 'invalid_target', 'The resource must be ' . $this->resource());
		}

		// PKCE, RFC 7636
		$verifier = self::input($inputs, 'code_verifier');
		if (!preg_match('/^[A-Za-z0-9\-._~]{43,128}$/', $verifier)) {
			self::oauthError(400, 'invalid_grant', 'The code_verifier is missing or not valid.');
		}
		$challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
		if (!hash_equals($code['codeChallenge'], $challenge)) {
			self::oauthError(400, 'invalid_grant', 'The code_verifier does not match.');
		}

		if ($this->grantUser($code) === false) {
			self::oauthError(400, 'invalid_grant', 'The user does not exist or is disabled.');
		}

		$grantId = bin2hex(random_bytes(8));
		$db['grants'][$grantId] = array(
			'clientId' => $clientId,
			'username' => $code['username'],
			'registered' => $code['registered'],
			'resource' => $this->resource(),
			'created' => time()
		);
		$this->issueTokens($grantId);
	}

	private function tokenFromRefresh($inputs, $clientId)
	{
		$db = &$this->db();
		$hash = self::hash(self::input($inputs, 'refresh_token'));
		$grantId = false;
		foreach ($db['grants'] as $id => $grant) {
			if (hash_equals($grant['refresh'], $hash)) {
				$grantId = $id;
				break;
			}
			// A refresh token already used, someone has a copy of it. The
			// grant is revoked, the app has to ask the user again (RFC 9700).
			if (isset($grant['previousRefresh']) && hash_equals($grant['previousRefresh'], $hash)) {
				unset($db['grants'][$id]);
				$this->commit();
				Log::set(__METHOD__ . LOG_SEP . 'MCP refresh token reused, access revoked for ' . $grant['username']);
				self::oauthError(400, 'invalid_grant', 'The refresh token was already used, the access was revoked.');
			}
		}

		if ($grantId === false || $db['grants'][$grantId]['refreshExpires'] < time()) {
			self::oauthError(400, 'invalid_grant', 'The refresh token is not valid.');
		}
		if (!hash_equals($db['grants'][$grantId]['clientId'], $clientId)) {
			self::oauthError(400, 'invalid_grant', 'The refresh token was issued to another client.');
		}
		if ($this->grantUser($db['grants'][$grantId]) === false) {
			unset($db['grants'][$grantId]);
			$this->commit();
			self::oauthError(400, 'invalid_grant', 'The user does not exist or is disabled.');
		}
		// Granted for the previous URL of the site, the app has to connect again
		if ($db['grants'][$grantId]['resource'] !== $this->resource()) {
			unset($db['grants'][$grantId]);
			$this->commit();
			self::oauthError(400, 'invalid_grant', 'The URL of the site changed, connect the app again.');
		}

		$this->issueTokens($grantId);
	}

	// New access and refresh tokens for the grant, the previous ones stop
	// working, the refresh token is rotated on every use (OAuth 2.1)
	private function issueTokens($grantId)
	{
		$db = &$this->db();
		$accessToken = self::randomToken();
		$refreshToken = self::randomToken();
		$now = time();

		if (isset($db['grants'][$grantId]['refresh'])) {
			$db['grants'][$grantId]['previousRefresh'] = $db['grants'][$grantId]['refresh'];
		}
		$db['grants'][$grantId]['access'] = self::hash($accessToken);
		$db['grants'][$grantId]['accessExpires'] = $now + self::ACCESS_TOKEN_TTL;
		$db['grants'][$grantId]['refresh'] = self::hash($refreshToken);
		$db['grants'][$grantId]['refreshExpires'] = $now + self::REFRESH_TOKEN_TTL;
		$db['grants'][$grantId]['lastActive'] = $now;
		$this->commit();

		self::json(200, array(
			'access_token' => $accessToken,
			'token_type' => 'Bearer',
			'expires_in' => self::ACCESS_TOKEN_TTL,
			'refresh_token' => $refreshToken
		));
	}

	// Returns array('username'=>, 'role'=>) for a valid access token, FALSE otherwise
	public function validateAccessToken($token)
	{
		if (!is_string($token) || $token === '') {
			return false;
		}

		$db = &$this->db();
		$hash = self::hash($token);
		foreach ($db['grants'] as $grant) {
			if (!isset($grant['access']) || !hash_equals($grant['access'], $hash)) {
				continue;
			}
			// The token is only valid for this MCP endpoint, if the URL of the
			// site changes the apps have to connect again
			if ($grant['accessExpires'] < time() || $grant['resource'] !== $this->resource()) {
				return false;
			}
			$userDB = $this->grantUser($grant);
			if ($userDB === false) {
				return false;
			}
			return array(
				'username' => $grant['username'],
				'role' => isset($userDB['role']) ? $userDB['role'] : ''
			);
		}
		return false;
	}

	// CONNECTED APPS
	// ------------------------------------------------------------------------

	// The apps connected, of one user or of every user when $username is FALSE
	public function connections($username = false)
	{
		$db = &$this->db();
		$list = array();
		foreach ($db['grants'] as $id => $grant) {
			if ($grant['refreshExpires'] < time()) {
				continue;
			}
			if ($username !== false && $grant['username'] !== $username) {
				continue;
			}
			// The user was deleted, the tokens can't work anymore. A disabled
			// user is listed, the tokens work again when the user is enabled.
			if (!$this->grantAccountExists($grant)) {
				continue;
			}
			$client = isset($db['clients'][$grant['clientId']]) ? $db['clients'][$grant['clientId']] : array('name' => '?', 'redirectURIs' => array(''));
			$list[$id] = array(
				'app' => $client['name'],
				'host' => self::redirectHost($client['redirectURIs'][0]),
				'username' => $grant['username'],
				'disabled' => ($this->grantUser($grant) === false),
				'created' => $grant['created'],
				'lastActive' => isset($grant['lastActive']) ? $grant['lastActive'] : $grant['created']
			);
		}
		uasort($list, function ($a, $b) {
			return $b['lastActive'] - $a['lastActive'];
		});
		return $list;
	}

	// Revokes the grant, the access and refresh tokens stop working right away
	public function revoke($grantId, $username = false)
	{
		$db = &$this->db();
		if (!isset($db['grants'][$grantId])) {
			return false;
		}
		if ($username !== false && $db['grants'][$grantId]['username'] !== $username) {
			return false;
		}
		unset($db['grants'][$grantId]);
		return $this->save();
	}
}
