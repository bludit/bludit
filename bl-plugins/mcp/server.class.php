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

	private function tools()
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
			)
		);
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

		$list = $pages->getList(1, -1, $all || $type === 'published', $all || $type === 'static', $all || $type === 'sticky', $all || $type === 'draft', $all || $type === 'scheduled');
		if ($list === false) {
			$list = array();
		}

		// Filter before paginating, an author doesn't see the drafts of others.
		// The index has the type and the author, the files of the pages are
		// only read for the slice returned.
		$visible = array();
		foreach ($list as $key) {
			$fields = $pages->db[$key];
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
}
