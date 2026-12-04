<?php defined('BLUDIT') or die('Bludit CMS.');

/*
| Client for the plugins directory, the database with all the plugins available
| to install, https://github.com/bludit/plugins
|
| The index is downloaded and cached on disk, Bludit never downloads the index
| on a regular request, only when the admin opens the page to add a plugin and
| only when the cache is older than PLUGINS_DIRECTORY_CACHE_TTL
*/

class PluginsDirectory {

	// Absolute path to the cached index
	public static function cacheFilename()
	{
		// Only written with an index already verified, the name is not the one
		// of the unsigned index cached by the versions before the signature
		return PATH_TMP . 'plugins-directory-verified.json';
	}

	// Returns the amount of seconds since the cache was created, FALSE if there is no cache
	public static function cacheAge()
	{
		$filename = self::cacheFilename();
		if (!file_exists($filename)) {
			return false;
		}
		return time() - filemtime($filename);
	}

	/*
	| Returns the list of plugins from the directory, FALSE when the directory
	| is not available and there is no cache to fall back to
	|
	| @force		boolean	TRUE to ignore the cache and download the index again
	|
	| @return		array|false
	*/
	public static function getIndex($force = false)
	{
		// Without sodium or openssl the index can't be verified, the plugins
		// directory is not available, the user can still upload a zip file
		if (!Signature::available()) {
			return false;
		}

		$filename = self::cacheFilename();

		$age = self::cacheAge();
		$expired = ($age === false) || ($age > PLUGINS_DIRECTORY_CACHE_TTL);

		if ($force || $expired) {
			$content = self::download();
			if ($content !== false) {
				file_put_contents($filename, $content, LOCK_EX);
				return self::parse($content);
			}

			// The download failed, keep working with the cache when there is one
			if ($age === false) {
				return false;
			}
		}

		return self::parse(file_get_contents($filename));
	}

	/*
	| Download the index and verify its signature, returns the content of the
	| index, FALSE when it's not available or not valid
	|
	| The cache holds the index already verified, so reading it later is a
	| plain JSON decode
	|
	| @return		string|false
	*/
	private static function download()
	{
		$signed = TCP::http(PLUGINS_DIRECTORY_URL, 'GET', true, 15);
		$content = Signature::open($signed, PLUGINS_DIRECTORY_PUBLIC_KEYS);
		if ($content === false) {
			Log::set('PluginsDirectory' . LOG_SEP . 'Unable to get a valid signed plugins directory from ' . PLUGINS_DIRECTORY_URL, LOG_TYPE_ERROR);
			return false;
		}

		$index = self::decode($content);
		if ($index === false) {
			return false;
		}

		// Refuse an index older than the one already cached, an old index is
		// signed too, serving it again would offer the versions of the plugins
		// that were replaced, maybe for a security issue
		$filename = self::cacheFilename();
		if (file_exists($filename)) {
			$cached = self::decode(file_get_contents($filename));
			if (($cached !== false) && (strcmp($index['generated'], $cached['generated']) < 0)) {
				Log::set('PluginsDirectory' . LOG_SEP . 'The plugins directory downloaded is older than the cached one, ignored.', LOG_TYPE_ERROR);
				return false;
			}
		}

		return $content;
	}

	/*
	| Returns the list of plugins from the cache, never downloads anything and
	| never refreshes an expired cache, this is what the pages other than
	| add-plugin use so a regular page load is always free of network calls
	|
	| @return		array|false
	*/
	public static function getCachedIndex()
	{
		if (!Signature::available()) {
			return false;
		}

		$filename = self::cacheFilename();
		if (!file_exists($filename)) {
			return false;
		}
		return self::parse(file_get_contents($filename));
	}

	/*
	| Parse and validate the index, returns the list of plugins or FALSE when
	| the content is not a valid index
	|
	| @content		string	Content of the index, already verified
	|
	| @return		array|false
	*/
	private static function parse($content)
	{
		$index = self::decode($content);
		if ($index === false) {
			return false;
		}

		$plugins = array();
		foreach ($index['plugins'] as $plugin) {
			// A plugin with a price is sold by its author and Bludit has no way
			// to pay for it, the directory lists it for the website only
			if (isset($plugin['price_in_usd'])) {
				continue;
			}
			if (!isset($plugin['id'], $plugin['name'], $plugin['version'], $plugin['download'], $plugin['sha256'])) {
				continue;
			}
			if (!PluginInstaller::validId($plugin['id'])) {
				continue;
			}
			$plugins[$plugin['id']] = $plugin;
		}

		return $plugins;
	}

	/*
	| Decode the index and check its format, returns the whole index, FALSE when
	| the content is not a valid index
	|
	| @content		string	Content of the index, already verified
	|
	| @return		array|false
	*/
	private static function decode($content)
	{
		if (empty($content) || !is_string($content)) {
			return false;
		}

		$index = json_decode($content, true);
		if (!is_array($index) || !isset($index['plugins']) || !is_array($index['plugins'])) {
			return false;
		}
		if (!isset($index['generated']) || !is_string($index['generated'])) {
			return false;
		}

		// Refuse an index generated for a newer version of Bludit instead of
		// reading it wrong, this is what allows the format to change later
		if (!isset($index['schema']) || ($index['schema'] > PLUGINS_DIRECTORY_SCHEMA)) {
			Log::set('PluginsDirectory' . LOG_SEP . 'The plugins directory requires a newer version of Bludit.', LOG_TYPE_ERROR);
			return false;
		}

		return $index;
	}

	// Returns only the plugins compatible with this version of Bludit
	public static function getCompatible($force = false)
	{
		$plugins = self::getIndex($force);
		if ($plugins === false) {
			return false;
		}

		$compatible = array();
		foreach ($plugins as $id => $plugin) {
			if (self::isCompatible($plugin)) {
				$compatible[$id] = $plugin;
			}
		}
		return $compatible;
	}

	/*
	| The description of a plugin from the directory in the language of the
	| admin panel, falling back to English
	|
	| @plugin		array	Plugin from the directory
	|
	| @return		string
	*/
	public static function description($plugin)
	{
		global $L;

		if (!isset($plugin['description']) || !is_array($plugin['description'])) {
			return '';
		}

		// pt_BR before pt, so a regional translation wins over the generic one
		$candidates = array($L->currentLanguage(), $L->currentLanguageShortVersion(), 'en');
		foreach ($candidates as $language) {
			// The index is downloaded, a translation that is not a string is
			// discarded and the next candidate is used
			if (!empty($plugin['description'][$language]) && is_string($plugin['description'][$language])) {
				return $plugin['description'][$language];
			}
		}
		return '';
	}

	// Returns a plugin from the directory by its id, FALSE when it doesn't exist
	public static function getEntry($id)
	{
		$plugins = self::getIndex();
		if ($plugins === false) {
			return false;
		}
		return isset($plugins[$id]) ? $plugins[$id] : false;
	}

	/*
	| Check the field compatible of a plugin from the directory against this
	| version of Bludit, same grammar as Plugin::isCompatible()
	|
	| @plugin		array	Plugin from the directory
	|
	| @return		boolean
	*/
	public static function isCompatible($plugin)
	{
		// The index is downloaded, the field can be anything json_decode()
		// returns and explode() only takes a string
		if (empty($plugin['compatible']) || !is_string($plugin['compatible'])) {
			return false;
		}

		$bluditRoot = explode('.', BLUDIT_VERSION);
		foreach (explode(',', $plugin['compatible']) as $version) {
			$root = explode('.', trim($version));
			if (count($root) < 2) {
				continue;
			}
			if ($root[0] == $bluditRoot[0] && $root[1] == $bluditRoot[1]) {
				return true;
			}
		}
		return false;
	}
}
