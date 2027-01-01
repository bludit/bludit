<?php

class Theme
{

	public static function socialNetworks()
	{
		global $site;
		$socialNetworks = array(
			'github' => 'Github',
			'gitlab' => 'GitLab',
			'twitter' => 'Twitter',
			'facebook' => 'Facebook',
			'instagram' => 'Instagram',
			'codepen' => 'Codepen',
			'linkedin' => 'Linkedin',
			'xing' => 'Xing',
			'telegram' => 'Telegram',
			'mastodon' => 'Mastodon',
			'vk' => 'VK',
			'dribbble' => 'Dribbble',
			'youtube' => 'Youtube',
			'bluesky' => 'Bluesky'
		);

		foreach ($socialNetworks as $key => $label) {
			if (!$site->{$key}()) {
				unset($socialNetworks[$key]);
			}
		}
		return $socialNetworks;
	}

	public static function title()
	{
		global $site;
		return $site->title();
	}

	public static function description()
	{
		global $site;
		return $site->description();
	}

	public static function slogan()
	{
		global $site;
		return $site->slogan();
	}

	public static function footer()
	{
		global $site;
		return $site->footer();
	}

	public static function lang()
	{
		global $language;
		return $language->currentLanguageShortVersion();
	}

	public static function direction()
	{
		global $language;
		return $language->direction();
	}

	public static function rssUrl()
	{
		if (pluginActivated('pluginRSS')) {
			return DOMAIN_BASE . 'rss.xml';
		}
		return false;
	}

	public static function sitemapUrl()
	{
		if (pluginActivated('pluginSitemap')) {
			return DOMAIN_BASE . 'sitemap.xml';
		}
		return false;
	}

	// Returns the absolute URL of the site
	// Ex. https://example.com the method returns https://example.com/
	// Ex. https://example.com/bludit/ the method returns https://example.com/bludit/
	public static function siteUrl()
	{
		return DOMAIN_BASE;
	}

	// Returns the absolute URL of admin panel
	// Ex. https://example.com/admin/ the method returns https://example.com/admin/
	// Ex. https://example.com/bludit/admin/ the method returns https://example.com/bludit/admin/
	public static function adminUrl()
	{
		return DOMAIN_ADMIN;
	}

	public static function metaTags($tag)
	{
		if ($tag == 'title') {
			return self::metaTagTitle();
		} elseif ($tag == 'description') {
			return self::metaTagDescription();
		}
	}

	public static function metaTagTitle()
	{
		global $L;
		global $url;
		global $site;
		global $tags;
		global $categories;
		global $WHERE_AM_I;
		global $page;

		$format = '';
		if ($WHERE_AM_I == 'page') {
			$format = $site->titleFormatPages();
			$format = Text::replace('{{page-title}}', $page->title(), $format);
			$format = Text::replace('{{page-description}}', $page->description(), $format);
		} elseif ($WHERE_AM_I == 'tag') {
			try {
				$tagKey = $url->slug();
				$tag = new Tag($tagKey);
				$format = $site->titleFormatTag();
				$format = Text::replace('{{tag-name}}', $tag->name(), $format);
			} catch (Exception $e) {
				// Tag doesn't exist
			}
		} elseif ($WHERE_AM_I == 'category') {
			try {
				$categoryKey = $url->slug();
				$category = new Category($categoryKey);
				$format = $site->titleFormatCategory();
				$format = Text::replace('{{category-name}}', $category->name(), $format);
			} catch (Exception $e) {
				// Category doesn't exist
			}
		} else {
			$format = $site->titleFormatHomepage();
		}

		$format = Text::replace('{{site-title}}', $site->title(), $format);
		$format = Text::replace('{{site-slogan}}', $site->slogan(), $format);
		$format = Text::replace('{{site-description}}', $site->description(), $format);

		// Each page of a listing gets its own title
		$pageNumber = $url->pageNumber();
		if ($WHERE_AM_I !== 'page' && $pageNumber > 1) {
			$format .= ' - ' . $L->get('Page') . ' ' . $pageNumber;
		}

		return '<title>' . $format . '</title>' . PHP_EOL;
	}

	public static function metaTagDescription()
	{
		global $site;
		global $WHERE_AM_I;
		global $page;
		global $url;

		$description = $site->description();

		if ($WHERE_AM_I == 'page') {
			$description = $page->description();
		} elseif ($WHERE_AM_I == 'category') {
			try {
				$categoryKey = $url->slug();
				$category = new Category($categoryKey);
				$description = $category->description();
			} catch (Exception $e) {
				// description from the site
			}
		}

		if (empty($description)) {
			return '';
		}

		return '<meta name="description" content="' . $description . '">' . PHP_EOL;
	}

	// DEPRECATED v3.0.0
	// Return the metatag <title> with a predefine structure
	public static function headTitle()
	{
		return self::metaTagTitle();
	}

	// DEPRECATED v3.0.0
	// Return the metatag <decription> with a predefine structure
	public static function headDescription()
	{
		return self::metaTagDescription();
	}

	public static function charset($charset)
	{
		return '<meta charset="' . $charset . '">' . PHP_EOL;
	}

	public static function viewport($content)
	{
		return '<meta name="viewport" content="' . $content . '">' . PHP_EOL;
	}

	public static function src($file, $base = DOMAIN_THEME)
	{
		return $base . $file;
	}

	public static function css($files, $base = DOMAIN_THEME)
	{
		if (!is_array($files)) {
			$files = array($files);
		}

		$links = '';
		foreach ($files as $file) {
			$links .= '<link rel="stylesheet" href="' . $base . $file . '?version=' . BLUDIT_VERSION . '">' . PHP_EOL;
		}

		return $links;
	}

	public static function javascript($files, $base = DOMAIN_THEME, $attributes = '')
	{
		if (!is_array($files)) {
			$files = array($files);
		}

		$scripts = '';
		foreach ($files as $file) {
			$scripts .= '<script ' . $attributes . ' src="' . $base . $file . '?version=' . BLUDIT_VERSION . '"></script>' . PHP_EOL;
		}

		return $scripts;
	}

	public static function js($files, $base = DOMAIN_THEME, $attributes = '')
	{
		return self::javascript($files, $base, $attributes);
	}

	public static function plugins($type, $args = array())
	{
		global $plugins;
		foreach ($plugins[$type] as $plugin) {
			echo call_user_func_array(array($plugin, $type), $args);
		}
	}

	// Reason of the last operation cancelled by a plugin, FALSE when the last operation was allowed
	private static $lastVetoReason = false;

	// Executes the plugins hooked on $type and allows them to cancel the operation.
	// Unlike Theme::plugins() the returned value of the plugin is not printed, it defines what happens next:
	// - FALSE, the operation is cancelled and a generic reason is returned
	// - a non empty string, the operation is cancelled and the string is returned as the reason
	// - anything else, the operation continues with the next plugin
	// Returns TRUE when every plugin allows the operation, otherwise the reason (string).
	// The first plugin cancelling the operation stops the chain, the remaining plugins are not executed.
	// When a plugin throws the error is logged and the operation is cancelled, a hook which decides
	// if the content can be written is not allowed to fail open.
	// The reason is plain text, the tags and the line breaks are removed, but it is not escaped,
	// escape it according to the context where it is printed.
	public static function pluginsVeto($type, $args = array())
	{
		global $plugins;
		global $L;

		self::$lastVetoReason = false;

		if (empty($plugins[$type])) {
			return true;
		}

		foreach ($plugins[$type] as $plugin) {
			try {
				$returnValue = call_user_func_array(array($plugin, $type), $args);
			} catch (Throwable $e) {
				Log::set('Hook ' . $type . LOG_SEP . 'The plugin ' . $plugin->className() . ' failed: ' . $e->getMessage(), LOG_TYPE_ERROR);
				return self::setVetoReason($L->g('The operation was cancelled by a plugin'));
			}

			if ($returnValue === false) {
				return self::setVetoReason($L->g('The operation was cancelled by a plugin'));
			}

			if (is_string($returnValue) && Text::isNotEmpty(trim($returnValue))) {
				return self::setVetoReason($returnValue);
			}
		}

		return true;
	}

	// Returns the reason of the last operation cancelled by a plugin, FALSE when the last
	// operation was allowed. The reason is plain text and it is not escaped.
	public static function lastVetoReason()
	{
		return self::$lastVetoReason;
	}

	// Cleans the reason returned by a plugin and stores it, returns the reason
	private static function setVetoReason($reason)
	{
		$reason = trim(preg_replace('/\s+/', ' ', Sanitize::removeTags($reason)));
		self::$lastVetoReason = $reason;
		return $reason;
	}

	public static function favicon($file = 'favicon.png', $typeIcon = 'image/png')
	{
		return '<link rel="icon" href="' . DOMAIN_THEME . $file . '" type="' . $typeIcon . '">' . PHP_EOL;
	}

	public static function keywords($keywords)
	{
		if (is_array($keywords)) {
			$keywords = implode(',', $keywords);
		}
		return '<meta name="keywords" content="' . $keywords . '">' . PHP_EOL;
	}

	public static function jquery()
	{
		return '<script src="' . DOMAIN_CORE_JS . 'jquery.min.js?version=' . BLUDIT_VERSION . '"></script>' . PHP_EOL;
	}

	public static function jsBootstrap($attributes = '')
	{
		return '<script ' . $attributes . ' src="' . DOMAIN_CORE_JS . 'bootstrap5.bundle.min.js?version=' . BLUDIT_VERSION . '"></script>' . PHP_EOL;
	}

	// Right-to-left languages get the RTL build of Bootstrap
	public static function cssBootstrap()
	{
		$file = (self::direction() === 'rtl') ? 'bootstrap5.rtl.min.css' : 'bootstrap5.min.css';
		return '<link rel="stylesheet" href="' . DOMAIN_CORE_CSS . $file . '?version=' . BLUDIT_VERSION . '">' . PHP_EOL;
	}

	public static function cssBootstrapIcons()
	{
		// https://icons.getbootstrap.com/
		return '<link rel="stylesheet" href="' . DOMAIN_CORE_CSS . 'bootstrap-icons/bootstrap-icons.css?version=' . BLUDIT_VERSION . '">' . PHP_EOL;
	}

	public static function cssLineAwesome()
	{
		return '<link rel="stylesheet" href="' . DOMAIN_CORE_CSS . 'line-awesome/css/line-awesome-font-awesome.min.css?version=' . BLUDIT_VERSION . '">' . PHP_EOL;
	}

	public static function jsSortable($attributes = '')
	{
		// https://github.com/psfpro/bootstrap-html5sortable
		return '<script ' . $attributes . ' src="' . DOMAIN_CORE_JS . 'jquery.sortable.min.js?version=' . BLUDIT_VERSION . '"></script>' . PHP_EOL;
	}
}
