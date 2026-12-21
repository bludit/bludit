<?php defined('BLUDIT') or die('Bludit CMS.');

/*
 | MCP server, Streamable HTTP transport without sessions
 |
 | Every request is a JSON-RPC message sent with POST and authenticated with
 | the access token of the user. The answer is always application/json, there
 | is nothing to stream, so GET returns 405.
 |
 | The tools act as the user who allowed the app, with the same permissions the
 | user has on the admin panel: administrators and editors on all the content,
 | authors only on their own content.
 */
class McpServer
{
	const PROTOCOL_VERSIONS = array('2025-11-25', '2025-06-18', '2025-03-26');

	// Fields of a page the tools can write
	const PAGE_FIELDS = array('title', 'content', 'description', 'type', 'slug', 'parent', 'category', 'tags', 'date', 'coverImage', 'template', 'position');

	// Fields of the settings the tools can write, the ones of the settings
	// page of the admin panel that don't break the URLs of the site
	const SETTINGS_FIELDS = array('title', 'slogan', 'description', 'footer', 'itemsPerPage', 'language', 'timezone', 'theme', 'homepage', 'pageNotFound', 'dateFormat', 'timeFormat', 'orderBy', 'defaultContentStatus', 'emailFrom', 'twitter', 'facebook', 'instagram', 'github', 'gitlab', 'linkedin', 'youtube', 'mastodon', 'bluesky');

	// Fields of a user the tools can write, the password and the tokens only
	// from the admin panel, a token of an app can't take over the account
	const USER_FIELDS = array('firstName', 'lastName', 'nickname', 'description', 'role', 'email', 'website', 'twitter', 'facebook', 'instagram', 'github', 'gitlab', 'linkedin', 'mastodon', 'youtube', 'bluesky');

	const ROLES = array('admin', 'editor', 'author');

	private $oauth;
	private $username;
	private $role;

	function __construct($oauth)
	{
		$this->oauth = $oauth;
	}

	public function handle()
	{
		if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
			http_response_code(204);
			McpOAuth::sendCorsHeaders();
			exit();
		}

		// The origin is not checked: the endpoint never uses cookies and every
		// request carries the token of the user, a page on another origin can't
		// get anything a token doesn't give (the DNS rebinding the spec warns
		// about is a risk for servers without authentication)

		$user = $this->oauth->validateAccessToken($this->bearerToken());
		if ($user === false) {
			$header = 'Bearer resource_metadata="' . $this->oauth->protectedResourceMetadataURL() . '"';
			if ($this->bearerToken() !== '') {
				$header .= ', error="invalid_token"';
			}
			header('WWW-Authenticate: ' . $header);
			McpOAuth::json(401, array('error' => 'invalid_token', 'error_description' => 'Missing or invalid access token.'));
		}

		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			header('Allow: POST, OPTIONS');
			McpOAuth::json(405, array('error' => 'This server does not stream, use POST.'));
		}

		$version = $this->header('MCP-Protocol-Version');
		if ($version !== '' && !in_array($version, self::PROTOCOL_VERSIONS, true)) {
			McpOAuth::json(400, $this->rpcError(null, -32600, 'Unsupported MCP-Protocol-Version: ' . $version));
		}

		$message = json_decode((string) file_get_contents('php://input'), true);
		if (!is_array($message)) {
			McpOAuth::json(400, $this->rpcError(null, -32700, 'Parse error.'));
		}
		if (!isset($message['jsonrpc']) || $message['jsonrpc'] !== '2.0' || !isset($message['method']) || !is_string($message['method'])) {
			// A batch, or a response the server didn't ask for
			McpOAuth::json(400, $this->rpcError(null, -32600, 'Invalid request.'));
		}

		// The functions that write content take the user from the session, this
		// is the session of this request only, no cookie is sent
		// Some functions of the core check the role with the global login, the
		// admin panel creates it, the site doesn't. It starts the session, so
		// it goes before the session is set.
		if (!isset($GLOBALS['login'])) {
			$GLOBALS['login'] = new Login();
		}
		$this->username = $user['username'];
		$this->role = $user['role'];
		Session::set('username', $this->username);
		Session::set('role', $this->role);

		// Notifications don't get an answer
		if (!array_key_exists('id', $message)) {
			http_response_code(202);
			McpOAuth::sendCorsHeaders();
			exit();
		}

		$id = $message['id'];
		$params = (isset($message['params']) && is_array($message['params'])) ? $message['params'] : array();

		switch ($message['method']) {
			case 'initialize':
				$result = $this->initialize($params);
				break;
			case 'ping':
				$result = new stdClass();
				break;
			case 'tools/list':
				$result = array('tools' => $this->tools());
				break;
			case 'tools/call':
				$result = $this->callTool($params);
				break;
			default:
				McpOAuth::json(200, $this->rpcError($id, -32601, 'Method not found: ' . $message['method']));
		}

		McpOAuth::json(200, array('jsonrpc' => '2.0', 'id' => $id, 'result' => $result));
	}

	private function rpcError($id, $code, $message)
	{
		return array('jsonrpc' => '2.0', 'id' => $id, 'error' => array('code' => $code, 'message' => $message));
	}

	private function header($name)
	{
		$key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
		if (!empty($_SERVER[$key])) {
			return trim($_SERVER[$key]);
		}
		if (!empty($_SERVER['REDIRECT_' . $key])) {
			return trim($_SERVER['REDIRECT_' . $key]);
		}
		if (function_exists('apache_request_headers')) {
			foreach ((array) apache_request_headers() as $header => $value) {
				if (strcasecmp($header, $name) === 0) {
					return trim($value);
				}
			}
		}
		return '';
	}

	private function bearerToken()
	{
		if (preg_match('/^Bearer\s+(\S+)$/i', $this->header('Authorization'), $matches)) {
			return $matches[1];
		}
		return '';
	}

	// INITIALIZE
	// ------------------------------------------------------------------------

	private function initialize($params)
	{
		global $site;

		$requested = isset($params['protocolVersion']) ? $params['protocolVersion'] : '';
		$version = in_array($requested, self::PROTOCOL_VERSIONS, true) ? $requested : self::PROTOCOL_VERSIONS[0];

		return array(
			'protocolVersion' => $version,
			'capabilities' => array('tools' => array('listChanged' => false)),
			'serverInfo' => array(
				'name' => 'bludit',
				'title' => $site->title(),
				'version' => BLUDIT_VERSION
			),
			'instructions' => $this->instructions()
		);
	}

	private function instructions()
	{
		global $site;

		$lines = array();
		$lines[] = 'You are managing the Bludit website "' . $site->title() . '" (' . DOMAIN_BASE . ').';
		if ($site->description()) {
			$lines[] = 'Description of the site: ' . $site->description();
		}
		$lines[] = 'Language of the site: ' . $site->language() . '. Write the content in this language unless the user asks otherwise.';
		$lines[] = 'Write the content of the pages as ' . $this->contentFormat() . ', the format of the editor the site uses.';
		$lines[] = 'You act as the user "' . $this->username . '" with the role "' . $this->role . '"' . ($this->role === 'author' ? ', you can only edit and delete the pages of this user.' : '.');
		$lines[] = 'New pages are created as drafts. Publish a page only when the user asks for it.';
		return implode("\n", $lines);
	}

	// HTML when a visual editor is active, Markdown otherwise
	private function contentFormat()
	{
		$htmlEditors = array('pluginTinymce', 'pluginQuill', 'pluginSuneditor', 'pluginJodit');
		foreach ($htmlEditors as $editor) {
			if (pluginActivated($editor)) {
				return 'HTML';
			}
		}
		return 'Markdown';
	}

	// TOOLS
	// ------------------------------------------------------------------------

	// Only the tools the role of the user can use, like the admin panel
	private function tools()
	{
		$list = array();
		foreach ($this->toolDefinitions() as $tool) {
			if (isset($tool['roles'])) {
				if (!in_array($this->role, $tool['roles'], true)) {
					continue;
				}
				unset($tool['roles']);
			}
			$list[] = $tool;
		}
		return $list;
	}

	private function canUseTool($name)
	{
		foreach ($this->toolDefinitions() as $tool) {
			if ($tool['name'] === $name) {
				return !isset($tool['roles']) || in_array($this->role, $tool['roles'], true);
			}
		}
		return false;
	}

	private function toolDefinitions()
	{
		$types = array('published', 'draft', 'static', 'sticky', 'scheduled');
		$pageProperties = array(
			'title' => array('type' => 'string', 'description' => 'Title of the page.'),
			'content' => array('type' => 'string', 'description' => 'Content of the page, ' . $this->contentFormat() . '.'),
			'description' => array('type' => 'string', 'description' => 'Short description, used by search engines and social networks.'),
			'type' => array('type' => 'string', 'enum' => $types, 'description' => 'published, draft, static (a page outside the blog list, like About), sticky (pinned on top) or scheduled (published on the date).'),
			'slug' => array('type' => 'string', 'description' => 'URL of the page. Generated from the title when empty.'),
			'parent' => array('type' => 'string', 'description' => 'Key of the parent page, for a child page.'),
			'category' => array('type' => 'string', 'description' => 'Key of the category, see list_categories.'),
			'tags' => array('type' => 'string', 'description' => 'Tags separated by commas.'),
			'date' => array('type' => 'string', 'description' => 'Date of the page, YYYY-MM-DD HH:MM:SS.'),
			'coverImage' => array('type' => 'string', 'description' => 'URL of the cover image.'),
			'template' => array('type' => 'string', 'description' => 'Template of the theme for the page.'),
			'position' => array('type' => 'integer', 'description' => 'Position of the page, for static pages.')
		);

		$createProperties = $pageProperties;
		$createProperties['type']['description'] .= ' Default draft.';

		$editProperties = array_merge(
			array('key' => array('type' => 'string', 'description' => 'Key of the page to edit.')),
			$pageProperties
		);
		$editProperties['slug']['description'] = 'New URL of the page, the key of the page changes with it.';

		$readOnly = array('readOnlyHint' => true, 'openWorldHint' => false);
		$creates = array('readOnlyHint' => false, 'destructiveHint' => false, 'openWorldHint' => false);
		$edits = array('readOnlyHint' => false, 'destructiveHint' => true, 'idempotentHint' => true, 'openWorldHint' => false);
		$deletes = array('readOnlyHint' => false, 'destructiveHint' => true, 'openWorldHint' => false);
		$noArgs = array('type' => 'object', 'properties' => new stdClass());
		$keyArg = function ($description) {
			return array(
				'type' => 'object',
				'properties' => array('key' => array('type' => 'string', 'description' => $description)),
				'required' => array('key')
			);
		};

		$userProperties = array();
		foreach (self::USER_FIELDS as $field) {
			$userProperties[$field] = array('type' => 'string');
		}
		$userProperties['role'] = array('type' => 'string', 'enum' => self::ROLES, 'description' => 'admin, editor (all the content) or author (only its own content).');
		$userProperties['nickname']['description'] = 'Name shown as the author of the pages.';

		$settingsProperties = array();
		foreach (self::SETTINGS_FIELDS as $field) {
			$settingsProperties[$field] = array('type' => 'string');
		}
		$settingsProperties['itemsPerPage'] = array('type' => 'integer', 'minimum' => 1, 'description' => 'Pages per page of the blog.');
		$settingsProperties['language']['description'] = 'Language of the site, a file of bl-languages without .json, for example en or es.';
		$settingsProperties['timezone']['description'] = 'PHP timezone, for example America/Argentina/Buenos_Aires.';
		$settingsProperties['theme']['description'] = 'Directory of the theme to activate, see get_settings themes.';
		$settingsProperties['homepage']['description'] = 'Key of the page shown as the homepage, empty for the blog.';
		$settingsProperties['pageNotFound']['description'] = 'Key of the page shown when a page is not found, empty for the default.';
		$settingsProperties['dateFormat']['description'] = 'PHP date format, for example F j, Y.';
		$settingsProperties['orderBy'] = array('type' => 'string', 'enum' => array('date', 'position'), 'description' => 'Order of the pages of the blog.');
		$settingsProperties['defaultContentStatus'] = array('type' => 'string', 'enum' => array('published', 'draft'), 'description' => 'Default status of new pages on the admin panel.');

		$templateFiles = array();
		foreach (HtmlTemplate::FILES as $file => $description) {
			$templateFiles[$file] = array('type' => 'string', 'description' => $description);
		}

		return array(
			array(
				'name' => 'get_site',
				'title' => 'Get the site',
				'description' => 'Title, description, URL and language of the site, the format of the content and the user the app acts as.',
				'inputSchema' => array('type' => 'object', 'properties' => new stdClass()),
				'annotations' => $readOnly
			),
			array(
				'name' => 'list_pages',
				'title' => 'List pages',
				'description' => 'List the pages, newest first, without the content. Use get_page to read one.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array(
						'type' => array('type' => 'string', 'enum' => array_merge($types, array('all')), 'description' => 'Type of the pages, default published.'),
						'untagged' => array('type' => 'boolean', 'description' => 'Only the pages without tags.'),
						'page' => array('type' => 'integer', 'minimum' => 1, 'description' => 'Page of the results, default 1.'),
						'perPage' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 100, 'description' => 'Results per page, default 20.')
					)
				),
				'annotations' => $readOnly
			),
			array(
				'name' => 'get_page',
				'title' => 'Get a page',
				'description' => 'Get a page with its content.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array('key' => array('type' => 'string', 'description' => 'Key of the page, for example about or parent/child.')),
					'required' => array('key')
				),
				'annotations' => $readOnly
			),
			array(
				'name' => 'create_page',
				'title' => 'Create a page',
				'description' => 'Create a page. It is a draft unless type says otherwise.',
				'inputSchema' => array('type' => 'object', 'properties' => $createProperties, 'required' => array('title')),
				'annotations' => array('readOnlyHint' => false, 'destructiveHint' => false, 'openWorldHint' => false)
			),
			array(
				'name' => 'edit_page',
				'title' => 'Edit a page',
				'description' => 'Edit a page. Send only the fields to change.',
				'inputSchema' => array('type' => 'object', 'properties' => $editProperties, 'required' => array('key')),
				'annotations' => array('readOnlyHint' => false, 'destructiveHint' => true, 'idempotentHint' => true, 'openWorldHint' => false)
			),
			array(
				'name' => 'delete_page',
				'title' => 'Delete a page',
				'description' => 'Delete a page. A page with child pages can not be deleted.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array('key' => array('type' => 'string', 'description' => 'Key of the page.')),
					'required' => array('key')
				),
				'annotations' => array('readOnlyHint' => false, 'destructiveHint' => true, 'openWorldHint' => false)
			),
			array(
				'name' => 'list_categories',
				'title' => 'List categories',
				'description' => 'List the categories with their keys and number of pages.',
				'inputSchema' => array('type' => 'object', 'properties' => new stdClass()),
				'annotations' => $readOnly
			),
			array(
				'name' => 'list_tags',
				'title' => 'List tags',
				'description' => 'List the tags with their keys and number of pages.',
				'inputSchema' => array('type' => 'object', 'properties' => new stdClass()),
				'annotations' => $readOnly
			),
			array(
				'name' => 'get_tag',
				'title' => 'Get a tag',
				'description' => 'Get a tag and its pages, without the content.',
				'inputSchema' => $keyArg('Key of the tag, see list_tags.'),
				'annotations' => $readOnly
			),
			array(
				'name' => 'get_category',
				'title' => 'Get a category',
				'description' => 'Get a category and its pages, without the content.',
				'inputSchema' => $keyArg('Key of the category, see list_categories.'),
				'annotations' => $readOnly
			),
			array(
				'name' => 'create_category',
				'roles' => array('admin'),
				'title' => 'Create a category',
				'description' => 'Create a category, the key is generated from the name.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array(
						'name' => array('type' => 'string', 'description' => 'Name of the category.'),
						'description' => array('type' => 'string', 'description' => 'Description of the category.')
					),
					'required' => array('name')
				),
				'annotations' => $creates
			),
			array(
				'name' => 'edit_category',
				'roles' => array('admin'),
				'title' => 'Edit a category',
				'description' => 'Edit a category. Send only the fields to change. The pages of the category follow a new key.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array(
						'key' => array('type' => 'string', 'description' => 'Key of the category to edit.'),
						'name' => array('type' => 'string', 'description' => 'New name.'),
						'description' => array('type' => 'string', 'description' => 'New description.'),
						'newKey' => array('type' => 'string', 'description' => 'New key, the URL of the category changes with it.')
					),
					'required' => array('key')
				),
				'annotations' => $edits
			),
			array(
				'name' => 'delete_category',
				'roles' => array('admin'),
				'title' => 'Delete a category',
				'description' => 'Delete a category, its pages stay without a category.',
				'inputSchema' => $keyArg('Key of the category.'),
				'annotations' => $deletes
			),
			array(
				'name' => 'list_users',
				'roles' => array('admin'),
				'title' => 'List users',
				'description' => 'List the users with their role and profile.',
				'inputSchema' => $noArgs,
				'annotations' => $readOnly
			),
			array(
				'name' => 'get_user',
				'title' => 'Get a user',
				'description' => 'Get the profile of a user. Only administrators can get other users.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array('username' => array('type' => 'string', 'description' => 'Username, default the user the app acts as.'))
				),
				'annotations' => $readOnly
			),
			array(
				'name' => 'create_user',
				'roles' => array('admin'),
				'title' => 'Create a user',
				'description' => 'Create a user. Tell the user the password you set, it is needed to log in.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array_merge(
						array(
							'username' => array('type' => 'string', 'description' => 'Username, letters and numbers.'),
							'password' => array('type' => 'string', 'minLength' => PASSWORD_LENGTH, 'description' => 'Password, at least ' . PASSWORD_LENGTH . ' characters.')
						),
						$userProperties
					),
					'required' => array('username', 'password')
				),
				'annotations' => $creates
			),
			array(
				'name' => 'edit_user',
				'title' => 'Edit a user',
				'description' => 'Edit the profile of a user. Send only the fields to change. Only administrators can edit other users and roles. The password is changed only on the admin panel.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array_merge(
						array('username' => array('type' => 'string', 'description' => 'Username, default the user the app acts as.')),
						$userProperties
					)
				),
				'annotations' => $edits
			),
			array(
				'name' => 'delete_user',
				'roles' => array('admin'),
				'title' => 'Delete a user',
				'description' => 'Delete a user. The pages of the user go to the user admin, unless deleteContent is true. The user admin can not be deleted.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array(
						'username' => array('type' => 'string', 'description' => 'Username.'),
						'deleteContent' => array('type' => 'boolean', 'description' => 'Delete the pages of the user too, default false.')
					),
					'required' => array('username')
				),
				'annotations' => $deletes
			),
			array(
				'name' => 'get_settings',
				'roles' => array('admin'),
				'title' => 'Get the settings',
				'description' => 'Get the settings of the site, the themes and the languages available.',
				'inputSchema' => $noArgs,
				'annotations' => $readOnly
			),
			array(
				'name' => 'edit_settings',
				'roles' => array('admin'),
				'title' => 'Edit the settings',
				'description' => 'Edit the settings of the site. Send only the fields to change.',
				'inputSchema' => array('type' => 'object', 'properties' => $settingsProperties),
				'annotations' => $edits
			),
			array(
				'name' => 'get_template',
				'roles' => array('admin'),
				'title' => 'Get the template',
				'description' => 'Get the HTML template of the Template theme, the way to redesign the site: the files, the placeholders they can use and guide, the instructions to build a theme. Call it before update_template and follow the guide. active says if the site uses the Template theme, if not ask the user before activating it with edit_settings theme template.',
				'inputSchema' => $noArgs,
				'annotations' => $readOnly
			),
			array(
				'name' => 'update_template',
				'roles' => array('admin'),
				'title' => 'Update the template',
				'description' => 'Save files of the HTML template of the Template theme. Send only the files to change, the others keep their content. {{ name }} prints a placeholder, {{#if name}} ... {{else}} ... {{/if}} and {{#if not name}} test one, only the placeholders of get_template are allowed and PHP is not. layout.html must contain {{ content }}. Nothing is saved if a file has an error, the message says the file and the line.',
				'inputSchema' => array(
					'type' => 'object',
					'properties' => array(
						'files' => array(
							'type' => 'object',
							'properties' => $templateFiles,
							'additionalProperties' => false,
							'description' => 'Name of the file and its full new content.'
						)
					),
					'required' => array('files')
				),
				'annotations' => $edits
			)
		);
	}

	private function isAdmin()
	{
		return $this->role === 'admin';
	}

	private function callTool($params)
	{
		$name = isset($params['name']) ? $params['name'] : '';
		$args = (isset($params['arguments']) && is_array($params['arguments'])) ? $params['arguments'] : array();

		switch ($name) {
			case 'get_site':
				return $this->toolResult($this->getSite());
			case 'list_pages':
				return $this->toolResult($this->listPages($args));
			case 'get_page':
				return $this->toolResult($this->getPage($args));
			case 'create_page':
				return $this->toolResult($this->createPage($args));
			case 'edit_page':
				return $this->toolResult($this->editPage($args));
			case 'delete_page':
				return $this->toolResult($this->deletePage($args));
			case 'list_categories':
				return $this->toolResult($this->listTaxonomy('categories'));
			case 'list_tags':
				return $this->toolResult($this->listTaxonomy('tags'));
			case 'get_tag':
				return $this->toolResult($this->getTaxonomy('tags', $args));
			case 'get_category':
				return $this->toolResult($this->getTaxonomy('categories', $args));
		}

		// The tools of the settings, categories, users and themes, only for
		// the roles that have them on the admin panel
		if (!$this->canUseTool($name)) {
			return $this->toolError('Unknown tool: ' . $name);
		}
		switch ($name) {
			case 'create_category':
				return $this->toolResult($this->createCategory($args));
			case 'edit_category':
				return $this->toolResult($this->editCategory($args));
			case 'delete_category':
				return $this->toolResult($this->deleteCategory($args));
			case 'list_users':
				return $this->toolResult($this->listUsers());
			case 'get_user':
				return $this->toolResult($this->getUser($args));
			case 'create_user':
				return $this->toolResult($this->createUser($args));
			case 'edit_user':
				return $this->toolResult($this->editUser($args));
			case 'delete_user':
				return $this->toolResult($this->deleteUser($args));
			case 'get_settings':
				return $this->toolResult($this->getSettings());
			case 'edit_settings':
				return $this->toolResult($this->editSettings($args));
			case 'get_template':
				return $this->toolResult($this->getTemplate());
			case 'update_template':
				return $this->toolResult($this->updateTemplate($args));
		}
		return $this->toolError('Unknown tool: ' . $name);
	}

	// The errors of a tool go back to the model, it can fix the arguments and try again
	private function toolResult($data)
	{
		if (is_string($data)) {
			return $this->toolError($data);
		}
		return array(
			'content' => array(array('type' => 'text', 'text' => json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT))),
			'structuredContent' => $data,
			'isError' => false
		);
	}

	private function toolError($message)
	{
		return array(
			'content' => array(array('type' => 'text', 'text' => $message)),
			'isError' => true
		);
	}

	// PERMISSIONS
	// ------------------------------------------------------------------------

	private function canWriteContent()
	{
		return in_array($this->role, array('admin', 'editor', 'author'), true);
	}

	// Authors only manage their own pages, like on the admin panel
	private function canWritePage($page)
	{
		if (in_array($this->role, array('admin', 'editor'), true)) {
			return true;
		}
		return ($this->role === 'author') && ($page->username() === $this->username);
	}

	// Everybody can read what the site publishes, the drafts and scheduled
	// pages only who can edit them
	private function canReadPage($page)
	{
		if (in_array($page->type(), array('published', 'static', 'sticky'), true)) {
			return true;
		}
		return $this->canWritePage($page);
	}

	private function loadPage($args)
	{
		$key = isset($args['key']) ? (string) $args['key'] : '';
		if ($key === '' || strpos($key, '..') !== false || strpos($key, "\0") !== false) {
			return false;
		}
		try {
			return new Page($key);
		} catch (Exception $e) {
			return false;
		}
	}

	// TOOLS IMPLEMENTATION
	// ------------------------------------------------------------------------

	private function getSite()
	{
		global $site;
		return array(
			'title' => $site->title(),
			'slogan' => $site->slogan(),
			'description' => $site->description(),
			'url' => DOMAIN_BASE,
			'language' => $site->language(),
			'contentFormat' => $this->contentFormat(),
			'user' => $this->username,
			'role' => $this->role
		);
	}

	private function pageSummary($page)
	{
		return array(
			'key' => $page->key(),
			'title' => $page->title(),
			'type' => $page->type(),
			'description' => $page->description(),
			'date' => $page->dateRaw(),
			'permalink' => $page->permalink(true),
			'category' => $page->categoryKey(),
			'tags' => array_keys($page->tags(true)),
			'author' => $page->username()
		);
	}

	private function listPages($args)
	{
		global $pages;

		$type = isset($args['type']) ? (string) $args['type'] : 'published';
		$all = ($type === 'all');
		$pageNumber = isset($args['page']) ? max(1, (int) $args['page']) : 1;
		$perPage = isset($args['perPage']) ? min(100, max(1, (int) $args['perPage'])) : 20;
		$untagged = !empty($args['untagged']);

		$list = $pages->getList(1, -1, $all || $type === 'published', $all || $type === 'static', $all || $type === 'sticky', $all || $type === 'draft', $all || $type === 'scheduled');
		if ($list === false) {
			$list = array();
		}

		// Filter before paginating, an author doesn't see the drafts of others
		// and the total counts only the pages without tags when asked.
		// The index has the type and the author, the files of the pages are
		// only read for the slice returned.
		$visible = array();
		foreach ($list as $key) {
			$fields = $pages->db[$key];
			if ($untagged && !empty($fields['tags'])) {
				continue;
			}
			$public = in_array($fields['type'], array('published', 'static', 'sticky'), true);
			$editable = in_array($this->role, array('admin', 'editor'), true)
				|| ($this->role === 'author' && $fields['username'] === $this->username);
			if ($public || $editable) {
				$visible[] = $key;
			}
		}

		$total = count($visible);
		$summaries = array();
		foreach (array_slice($visible, ($pageNumber - 1) * $perPage, $perPage) as $key) {
			try {
				$summaries[] = $this->pageSummary(new Page($key));
			} catch (Exception $e) {
				// Continue
			}
		}

		return array(
			'total' => $total,
			'page' => $pageNumber,
			'perPage' => $perPage,
			'hasMore' => ($pageNumber * $perPage) < $total,
			'pages' => $summaries
		);
	}

	private function pageDetail($page)
	{
		$data = $page->json(true);
		// The raw content is what the editor shows and what edit_page expects.
		// json() escapes it for HTML, the app gets JSON, not HTML.
		$data['content'] = $page->contentRaw(false);
		unset($data['contentRaw']);
		return $data;
	}

	private function getPage($args)
	{
		$page = $this->loadPage($args);
		if ($page === false || !$this->canReadPage($page)) {
			return 'Page not found.';
		}
		return $this->pageDetail($page);
	}

	private function pageArgs($args)
	{
		$fields = array();
		foreach (self::PAGE_FIELDS as $field) {
			if (!array_key_exists($field, $args) || $args[$field] === null) {
				continue;
			}
			$value = $args[$field];
			if ($field === 'tags' && is_array($value)) {
				$value = implode(',', $value);
			}
			if (!is_scalar($value)) {
				continue;
			}
			$fields[$field] = $value;
		}
		if (isset($fields['type']) && !in_array($fields['type'], array('published', 'draft', 'static', 'sticky', 'scheduled'), true)) {
			unset($fields['type']);
		}
		return $fields;
	}

	private function vetoMessage($default)
	{
		$reason = Theme::lastVetoReason();
		return ($reason !== false) ? $reason : $default;
	}

	private function createPage($args)
	{
		global $pages;

		if (!$this->canWriteContent()) {
			return 'Your user can not create pages.';
		}

		$fields = $this->pageArgs($args);
		if (empty($fields['title'])) {
			return 'The title is required.';
		}
		if (!isset($fields['type'])) {
			$fields['type'] = 'draft';
		}
		if (!empty($fields['parent']) && !$pages->exists($fields['parent'])) {
			return 'The parent page does not exist.';
		}

		$key = createPage($fields);
		if ($key === false) {
			return $this->vetoMessage('Error trying to create the page.');
		}

		try {
			return $this->pageDetail(new Page($key));
		} catch (Exception $e) {
			return array('key' => $key);
		}
	}

	private function editPage($args)
	{
		global $pages;

		$page = $this->loadPage($args);
		if ($page === false || !$this->canReadPage($page)) {
			return 'Page not found.';
		}
		if (!$this->canWritePage($page)) {
			return 'Your user can only edit its own pages.';
		}

		$fields = $this->pageArgs($args);
		// The tools send only the fields to change, the core treats a missing
		// parent as no parent and would move the page to the root
		if (!array_key_exists('parent', $fields)) {
			$fields['parent'] = $page->parentKey();
		}
		if (!empty($fields['parent']) && !$pages->exists($fields['parent'])) {
			return 'The parent page does not exist.';
		}
		// The core keeps the current content when it is empty
		if (array_key_exists('content', $fields) && $fields['content'] === '') {
			return 'The content can not be empty. Omit content to keep the current content.';
		}
		$fields['key'] = $page->key();

		$newKey = editPage($fields);
		if ($newKey === false) {
			return $this->vetoMessage('Error trying to edit the page.');
		}

		try {
			return $this->pageDetail(new Page($newKey));
		} catch (Exception $e) {
			return array('key' => $newKey);
		}
	}

	private function deletePage($args)
	{
		global $pages;

		$page = $this->loadPage($args);
		if ($page === false || !$this->canReadPage($page)) {
			return 'Page not found.';
		}
		if (!$this->canWritePage($page)) {
			return 'Your user can only delete its own pages.';
		}
		if (count($pages->getChildren($page->key())) > 0) {
			return 'The page has child pages, delete or move them first.';
		}

		if (!deletePage($page->key())) {
			return $this->vetoMessage('Error trying to delete the page.');
		}
		return array('deleted' => $page->key());
	}

	private function listTaxonomy($type)
	{
		global $categories;
		global $tags;

		$db = ($type === 'categories') ? $categories->db : $tags->db;
		$list = array();
		foreach ($db as $key => $fields) {
			$item = array(
				'key' => $key,
				'name' => $fields['name'],
				'pages' => isset($fields['list']) ? count($fields['list']) : 0
			);
			if (!empty($fields['description'])) {
				$item['description'] = $fields['description'];
			}
			$list[] = $item;
		}
		return array($type => $list);
	}

	// The tag or category with its pages, the drafts only for who can edit them
	private function getTaxonomy($type, $args)
	{
		$key = isset($args['key']) ? (string) $args['key'] : '';
		try {
			$item = ($type === 'tags') ? new Tag($key) : new Category($key);
		} catch (Exception $e) {
			return ($type === 'tags') ? 'Tag not found.' : 'Category not found.';
		}

		$data = $item->json(true);
		$list = array();
		foreach ($item->pages() as $pageKey) {
			try {
				$page = new Page($pageKey);
				if ($this->canReadPage($page)) {
					$list[] = $this->pageSummary($page);
				}
			} catch (Exception $e) {
				// Continue
			}
		}
		$data['pages'] = $list;
		return $data;
	}

	private function categoryDetail($key)
	{
		try {
			$category = new Category($key);
			$data = $category->json(true);
			$data['pages'] = count($data['pages']);
			return $data;
		} catch (Exception $e) {
			return array('key' => $key);
		}
	}

	private function createCategory($args)
	{
		global $categories;

		$name = isset($args['name']) && is_string($args['name']) ? trim($args['name']) : '';
		if ($name === '') {
			return 'The name is required.';
		}
		$key = Text::cleanUrl($name);
		if ($key === '') {
			return 'The name needs at least one letter or number.';
		}
		if ($categories->exists($key)) {
			return 'A category with the key ' . $key . ' already exists.';
		}
		$description = isset($args['description']) && is_string($args['description']) ? $args['description'] : '';
		if (createCategory(array('name' => $name, 'description' => $description)) === false) {
			return 'Error trying to create the category.';
		}
		return $this->categoryDetail($key);
	}

	private function editCategory($args)
	{
		global $categories;

		$key = isset($args['key']) ? (string) $args['key'] : '';
		try {
			$category = new Category($key);
		} catch (Exception $e) {
			return 'Category not found.';
		}

		$name = isset($args['name']) && is_string($args['name']) && trim($args['name']) !== '' ? trim($args['name']) : $category->name();
		$description = isset($args['description']) && is_string($args['description']) ? $args['description'] : $category->description();
		// A key with a slash or other characters would be unreachable
		$newKey = isset($args['newKey']) && is_string($args['newKey']) && $args['newKey'] !== '' ? Text::cleanUrl($args['newKey']) : $key;
		if ($newKey === '') {
			return 'The new key is not valid.';
		}

		$template = isset($categories->db[$key]['template']) ? $categories->db[$key]['template'] : '';
		if (editCategory(array('oldKey' => $key, 'newKey' => $newKey, 'name' => $name, 'description' => $description, 'template' => $template)) === false) {
			return 'Error trying to edit the category, the new key may already exist.';
		}
		return $this->categoryDetail($newKey);
	}

	private function deleteCategory($args)
	{
		$key = isset($args['key']) ? (string) $args['key'] : '';
		try {
			new Category($key);
		} catch (Exception $e) {
			return 'Category not found.';
		}
		if (!deleteCategory(array('oldKey' => $key))) {
			return 'Error trying to delete the category.';
		}
		return array('deleted' => $key);
	}

	private function userDetail($username)
	{
		global $users;
		try {
			$user = new User($username);
		} catch (Exception $e) {
			return 'User not found.';
		}
		$data = $user->json(true);
		$userDB = $users->getUserDB($username);
		$data['role'] = $user->role();
		$data['email'] = $user->email();
		$data['enabled'] = $user->enabled();
		$data['registered'] = $userDB['registered'];
		return $data;
	}

	private function listUsers()
	{
		global $users;
		$list = array();
		foreach (array_keys($users->db) as $username) {
			$user = $this->userDetail($username);
			if (is_array($user)) {
				$list[] = $user;
			}
		}
		return array('users' => $list);
	}

	// The username of the arguments, the user the app acts as by default.
	// FALSE when the user can't manage other users and asks for one.
	private function targetUser($args)
	{
		$username = isset($args['username']) && is_string($args['username']) && $args['username'] !== '' ? $args['username'] : $this->username;
		if ($username !== $this->username && !$this->isAdmin()) {
			return false;
		}
		return $username;
	}

	private function getUser($args)
	{
		$username = $this->targetUser($args);
		if ($username === false) {
			return 'Only administrators can get other users.';
		}
		return $this->userDetail($username);
	}

	private function userArgs($args)
	{
		$fields = array();
		foreach (self::USER_FIELDS as $field) {
			if (isset($args[$field]) && is_scalar($args[$field])) {
				$fields[$field] = (string) $args[$field];
			}
		}
		return $fields;
	}

	private function createUser($args)
	{
		global $users;

		$username = isset($args['username']) && is_string($args['username']) ? Text::removeSpecialCharacters($args['username']) : '';
		$password = isset($args['password']) && is_string($args['password']) ? $args['password'] : '';
		if ($username === '') {
			return 'The username is required, letters and numbers.';
		}
		if ($users->exists($username)) {
			return 'The username already exists.';
		}
		if (Text::length($password) < PASSWORD_LENGTH) {
			return 'The password must be at least ' . PASSWORD_LENGTH . ' characters long.';
		}

		$fields = $this->userArgs($args);
		$role = isset($fields['role']) ? $fields['role'] : 'author';
		if (!in_array($role, self::ROLES, true)) {
			return 'The role must be admin, editor or author.';
		}

		$created = createUser(array(
			'new_username' => $username,
			'new_password' => $password,
			'confirm_password' => $password,
			'role' => $role,
			'email' => isset($fields['email']) ? $fields['email'] : '',
			'nickname' => isset($fields['nickname']) ? $fields['nickname'] : ''
		));
		if ($created === false) {
			return 'Error trying to create the user.';
		}

		// The rest of the profile
		unset($fields['role'], $fields['email'], $fields['nickname']);
		if (!empty($fields)) {
			$fields['username'] = $username;
			if (editUser($fields) === false) {
				return 'The user ' . $username . ' was created, but the rest of the profile was not saved. Use edit_user to set it.';
			}
		}
		return $this->userDetail($username);
	}

	private function editUser($args)
	{
		global $users;

		$username = $this->targetUser($args);
		if ($username === false) {
			return 'Only administrators can edit other users.';
		}
		if (!$users->exists($username)) {
			return 'User not found.';
		}

		$fields = $this->userArgs($args);
		if (isset($fields['role'])) {
			if (!$this->isAdmin()) {
				return 'Only administrators can change the role.';
			}
			if (!in_array($fields['role'], self::ROLES, true)) {
				return 'The role must be admin, editor or author.';
			}
			// The site needs an administrator
			if ($username === 'admin' && $fields['role'] !== 'admin') {
				return 'The user admin is always an administrator.';
			}
		}
		if (empty($fields)) {
			return 'Nothing to change, send the fields to edit.';
		}

		$fields['username'] = $username;
		if (editUser($fields) === false) {
			return 'Error trying to edit the user.';
		}
		return $this->userDetail($username);
	}

	private function deleteUser($args)
	{
		global $users;

		$username = isset($args['username']) && is_string($args['username']) ? $args['username'] : '';
		if (!$users->exists($username)) {
			return 'User not found.';
		}
		if ($username === 'admin') {
			return 'The user admin can not be deleted.';
		}
		if ($username === $this->username) {
			return 'You can not delete the user the app acts as.';
		}
		$deleteContent = isset($args['deleteContent']) && $args['deleteContent'] === true;
		if (!deleteUser(array('username' => $username, 'deleteContent' => $deleteContent))) {
			return 'Error trying to delete the user.';
		}
		return array('deleted' => $username, 'pagesDeleted' => $deleteContent);
	}

	private function getSettings()
	{
		global $site;

		$settings = array();
		foreach (self::SETTINGS_FIELDS as $field) {
			$settings[$field] = $site->getField($field);
		}

		$themes = array();
		foreach (Filesystem::listDirectories(PATH_THEMES) as $path) {
			$themes[] = basename($path);
		}
		$languages = array();
		foreach (Filesystem::listFiles(PATH_LANGUAGES, '*', 'json') as $file) {
			$languages[] = basename($file, '.json');
		}

		return array(
			'settings' => $settings,
			'url' => DOMAIN_BASE,
			'themes' => $themes,
			'languages' => $languages
		);
	}

	private function editSettings($args)
	{
		global $site;
		global $pages;

		$fields = array();
		foreach (self::SETTINGS_FIELDS as $field) {
			if (isset($args[$field]) && is_scalar($args[$field])) {
				$fields[$field] = $args[$field];
			}
		}
		if (empty($fields)) {
			return 'Nothing to change, send the fields to edit.';
		}

		if (isset($fields['itemsPerPage']) && (int) $fields['itemsPerPage'] < 1) {
			return 'itemsPerPage must be 1 or more.';
		}
		if (isset($fields['language']) && !Sanitize::pathFile(PATH_LANGUAGES . $fields['language'] . '.json')) {
			return 'The language does not exist, see get_settings languages.';
		}
		if (isset($fields['timezone']) && !in_array($fields['timezone'], timezone_identifiers_list(), true)) {
			return 'The timezone is not valid.';
		}
		foreach (array('homepage', 'pageNotFound') as $field) {
			if (!empty($fields[$field]) && !$pages->exists($fields[$field])) {
				return 'The page of ' . $field . ' does not exist.';
			}
		}

		// The theme is activated like on the admin panel, with its plugin
		if (isset($fields['theme'])) {
			$theme = (string) $fields['theme'];
			unset($fields['theme']);
			if ($theme !== $site->getField('theme')) {
				if ($theme === '' || strpos($theme, '/') !== false || strpos($theme, '.') !== false || !activateTheme($theme)) {
					return 'The theme does not exist or can not be activated, see get_settings themes.';
				}
			}
		}

		if (!empty($fields)) {
			// The core empties the homepage and the page not found when they
			// are missing, and resets the blog URL, the tools send only what changes
			foreach (array('homepage', 'pageNotFound', 'uriBlog') as $field) {
				if (!array_key_exists($field, $fields)) {
					$fields[$field] = $site->getField($field);
				}
			}
			if (!editSettings($fields)) {
				return 'Error trying to edit the settings.';
			}
		}
		return $this->getSettings();
	}

	private function getTemplate()
	{
		global $site;
		return array(
			'active' => $site->theme() === 'template',
			'files' => HtmlTemplate::files(),
			'fileDescriptions' => HtmlTemplate::FILES,
			'placeholders' => HtmlTemplate::reference(),
			'syntax' => '{{ name }} prints a placeholder. {{#if name}} ... {{else}} ... {{/if}} and {{#if not name}} test one. Everything else is printed as written.',
			'guide' => HtmlTemplate::guide()
		);
	}

	private function updateTemplate($args)
	{
		if (empty($args['files']) || !is_array($args['files'])) {
			return 'Send files, the name of the file and its full new content.';
		}
		$result = HtmlTemplate::save($args['files']);
		if ($result !== true) {
			return $result;
		}
		return array('saved' => array_keys($args['files']));
	}
}
