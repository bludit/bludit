<?php defined('BLUDIT') or die('Bludit CMS.');

require_once(dirname(__FILE__) . DS . 'oauth.class.php');
require_once(dirname(__FILE__) . DS . 'server.class.php');

/*
 | MCP
 |
 | Serves an MCP endpoint on <site>/mcp. The user pastes the URL in the MCP client
 | (Claude, ChatGPT, Cursor, Claude Code...), the app opens a Bludit page where
 | the user logs in and allows the access, and the app can manage the content
 | with the permissions of that user. No tokens to copy.
 |
 | Endpoints, relative to the base URL of the site:
 |   mcp					MCP, Streamable HTTP
 |   .well-known/oauth-protected-resource[/mcp]	RFC 9728
 |   .well-known/oauth-authorization-server		RFC 8414
 |   .well-known/openid-configuration		Same metadata, for sites on a subdirectory
 |   mcp/register				RFC 7591
 |   mcp/authorize				Login and consent page
 |   mcp/token
 */
class pluginMCP extends Plugin
{
	private $oauth = null;

	public function init()
	{
		$this->dbFields = array();
		$this->formButtons = false;
	}

	private function oauth()
	{
		if ($this->oauth === null) {
			$this->oauth = new McpOAuth($this);
		}
		return $this->oauth;
	}

	public function adminURL()
	{
		return HTML_PATH_ADMIN_ROOT . 'plugin/' . $this->className();
	}

	// SITE
	// ------------------------------------------------------------------------

	public function beforeAll()
	{
		global $url;

		$root = HTML_PATH_ROOT;
		$uri = $url->uri();
		if (strpos($uri, $root) !== 0) {
			return false;
		}
		$path = rtrim(substr($uri, strlen($root)), '/');

		switch ($path) {
			case 'mcp':
				$server = new McpServer($this->oauth());
				$server->handle();
				break;
			case '.well-known/oauth-protected-resource':
			case '.well-known/oauth-protected-resource/mcp':
				$this->oauth()->protectedResourceMetadata();
				break;
			case '.well-known/oauth-authorization-server':
				$this->oauth()->authorizationServerMetadata();
				break;
			case '.well-known/openid-configuration':
				$this->oauth()->authorizationServerMetadata(true);
				break;
			case 'mcp/jwks':
				$this->oauth()->jwks();
				break;
			case 'mcp/register':
				$this->oauth()->register();
				break;
			case 'mcp/authorize':
				$this->oauth()->authorize();
				break;
			case 'mcp/token':
				$this->oauth()->token();
				break;
		}
		return false;
	}

	// ADMIN
	// ------------------------------------------------------------------------

	public function form()
	{
		global $L;
		return '
		<div class="alert alert-primary" role="alert">' . $this->description() . '</div>
		<div>
			<label>' . $L->get('connection-url') . '</label>
			<input type="text" readonly value="' . Sanitize::html($this->oauth()->resource()) . '">
			<span class="tip">' . $L->get('connection-url-tip') . '</span>
		</div>
		<p class="mt-3"><a class="btn btn-primary" href="' . $this->adminURL() . '">' . $L->get('connected-apps') . '</a></p>
		';
	}

	public function adminSidebar()
	{
		global $L;
		return '<a class="nav-link" href="' . $this->adminURL() . '"><span class="fa fa-plug"></span>' . $L->get('mcp') . '</a>';
	}

	// Revoke, the CSRF token is validated by the admin panel for every POST
	public function adminController()
	{
		global $login;
		global $L;

		if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['revoke'])) {
			// The administrators manage the apps of every user, the others only their own
			$username = ($login->role() === 'admin') ? false : $login->username();
			if ($this->oauth()->revoke((string) $_POST['revoke'], $username)) {
				Log::set(__METHOD__ . LOG_SEP . 'MCP access revoked by ' . $login->username());
				Alert::set($L->get('access-revoked'));
			}
			Redirect::url(DOMAIN_ADMIN . 'plugin/' . $this->className(), 302);
		}
	}

	public function adminView()
	{
		global $login;
		global $security;
		global $L;

		$isAdmin = ($login->role() === 'admin');
		$mcpURL = $this->oauth()->resource();
		$connections = $this->oauth()->connections($isAdmin ? false : $login->username());

		$html = Bootstrap::pageTitle(array('title' => $L->get('mcp'), 'icon' => 'plug'));

		// Connection URL
		$html .= '
		<div class="card mt-3"><div class="card-body">
			<label class="form-label fw-semibold" for="jsmcpURL">' . $L->get('connection-url') . '</label>
			<div class="input-group">
				<input id="jsmcpURL" type="text" class="form-control" readonly value="' . Sanitize::html($mcpURL) . '">
				<button class="btn btn-primary" type="button" id="jsmcpCopy">' . $L->get('copy') . '</button>
			</div>
			<p class="form-text mb-3">' . $L->get('connection-url-tip') . '</p>

			<h6>' . $L->get('how-to-connect') . '</h6>
			<ul class="mb-2">
				<li>' . Sanitize::html($L->get('how-to-claude')) . '</li>
				<li>' . Sanitize::html($L->get('how-to-chatgpt')) . '</li>
				<li>' . Sanitize::html($L->get('how-to-claude-code')) . '<br><code>claude mcp add --transport http bludit ' . Sanitize::html($mcpURL) . '</code></li>
			</ul>
			<p class="form-text mb-0">' . $L->get('public-site-note') . '</p>
		</div></div>
		<script>
		document.getElementById("jsmcpCopy").addEventListener("click", function() {
			var button = this;
			navigator.clipboard.writeText(document.getElementById("jsmcpURL").value).then(function() {
				button.textContent = ' . json_encode($L->get('copied')) . ';
				setTimeout(function() { button.textContent = ' . json_encode($L->get('copy')) . '; }, 1500);
			});
		});
		</script>
		';

		// Connected apps
		$html .= '<h4 class="mt-4">' . $L->get('connected-apps') . '</h4>';
		if (empty($connections)) {
			$html .= '<p class="text-muted">' . $L->get('no-connected-apps') . '</p>';
			return $html;
		}

		$html .= '
		<div class="table-card mt-2">
		<table class="table">
			<thead><tr>
				<th scope="col">' . $L->get('app') . '</th>
				' . ($isAdmin ? '<th scope="col">' . $L->get('user') . '</th>' : '') . '
				<th class="d-none d-md-table-cell" scope="col">' . $L->get('connected') . '</th>
				<th class="d-none d-md-table-cell" scope="col">' . $L->get('last-active') . '</th>
				<th scope="col"></th>
			</tr></thead>
			<tbody>
		';
		foreach ($connections as $id => $connection) {
			$user = Sanitize::html($connection['username']);
			if ($connection['disabled']) {
				$user .= ' <span class="badge text-bg-secondary">' . $L->get('user-disabled') . '</span>';
			}
			$html .= '
				<tr>
					<td>' . Sanitize::html($connection['app']) . '<br><span class="text-muted small">' . Sanitize::html($connection['host']) . '</span></td>
					' . ($isAdmin ? '<td>' . $user . '</td>' : '') . '
					<td class="d-none d-md-table-cell">' . Date::format(date(DB_DATE_FORMAT, $connection['created']), DB_DATE_FORMAT, ADMIN_PANEL_DATE_FORMAT) . '</td>
					<td class="d-none d-md-table-cell">' . Date::format(date(DB_DATE_FORMAT, $connection['lastActive']), DB_DATE_FORMAT, ADMIN_PANEL_DATE_FORMAT) . '</td>
					<td class="text-end">
						<form method="post" class="d-inline">
							<input type="hidden" name="tokenCSRF" value="' . $security->getTokenCSRF() . '">
							<button type="submit" name="revoke" value="' . Sanitize::html($id) . '" class="btn btn-sm btn-outline-danger">' . $L->get('revoke') . '</button>
						</form>
					</td>
				</tr>
			';
		}
		$html .= '</tbody></table></div>';

		return $html;
	}
}
