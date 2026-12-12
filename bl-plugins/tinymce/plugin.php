<?php

class pluginTinymce extends Plugin
{

	private $loadOnController = array(
		'new-content',
		'edit-content'
	);

	// Bludit languages whose TinyMCE language file has a different name
	private $languageMap = array(
		'ar_MA' => 'ar',
		'gr' => 'el'
	);

	public function init()
	{
		$this->dbFields = array(
			'toolbar1' => 'blocks bold italic forecolor backcolor removeformat | bullist numlist table | blockquote alignleft aligncenter alignright | link pagebreak image media codesample code | fullscreen wordcount',
			'toolbar2' => '',
			'contextmenu' => 'link image table',
			'plugins' => 'code autolink image link pagebreak advlist lists table fullscreen media searchreplace wordcount charmap codesample',
			'codesampleLanguages' => 'HTML/XML markup|JavaScript javascript|CSS css|PHP php|Ruby ruby|Python python|Java java|C c|C# csharp|C++ cpp',
			'quickbars' => true
		);
	}

	public function form()
	{
		global $L;

		$html  = '<div class="alert alert-primary" role="alert">';
		$html .= $this->description();
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('toolbar-top') . '</label>';
		$html .= '<input name="toolbar1" id="jstoolbar1" type="text" dir="auto" value="' . $this->getValue('toolbar1') . '">';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('toolbar-bottom') . '</label>';
		$html .= '<input name="toolbar2" id="jstoolbar2" type="text" dir="auto" value="' . $this->getValue('toolbar2') . '">';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('floating-toolbar') . '</label>';
		$html .= '<select name="quickbars" id="jsquickbars">';
		$html .= '<option value="true" ' . ($this->getValue('quickbars') === true ? 'selected' : '') . '>' . $L->get('Enabled') . '</option>';
		$html .= '<option value="false" ' . ($this->getValue('quickbars') === false ? 'selected' : '') . '>' . $L->get('Disabled') . '</option>';
		$html .= '</select>';
		$html .= '<span class="tip">' . $L->get('floating-toolbar-tip') . '</span>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('context-menu') . '</label>';
		$html .= '<input name="contextmenu" id="jscontextmenu" type="text" dir="auto" value="' . $this->getValue('contextmenu') . '">';
		$html .= '<span class="tip">' . $L->get('context-menu-tip') . '</span>';
		$html .= '</div>';

		$html .= '<div>';
		$html .= '<label>' . $L->get('Plugins') . '</label>';
		$html .= '<input name="plugins" id="jsplugins" type="text" dir="auto" value="' . $this->getValue('plugins') . '">';
		$html .= '<span class="tip">' . $L->get('plugins-tip') . ' ' . implode(', ', $this->availablePlugins()) . '</span>';
		$html .= '</div>';

		if (strpos($this->getValue('plugins'), 'codesample') !== false) {
			$html .= '<div>';
			$html .= '<label>' . $L->get('codesample-languages') . '</label>';
			$html .= '<input name="codesampleLanguages" id="jsCodesampleLanguages" type="text" dir="auto" value="' . $this->getValue('codesampleLanguages') . '">';
			$html .= '<span class="tip">' . $L->get('codesample-supported-laguages') . '</span>';
			$html .= '</div>';
		}

		return $html;
	}

	// TinyMCE plugins shipped with Bludit
	private function availablePlugins()
	{
		$plugins = array();
		foreach (glob($this->phpPath() . 'tinymce' . DS . 'plugins' . DS . '*', GLOB_ONLYDIR) as $directory) {
			$plugins[] = basename($directory);
		}
		return $plugins;
	}

	// TinyMCE language for the admin language, false when there is no translation
	private function language()
	{
		global $L;

		$candidates = array($L->currentLanguage(), $L->currentLanguageShortVersion());
		foreach ($candidates as $language) {
			if (isset($this->languageMap[$language])) {
				$language = $this->languageMap[$language];
			}
			$language = str_replace('_', '-', $language);
			if (file_exists($this->phpPath() . 'tinymce' . DS . 'langs' . DS . $language . '.js')) {
				return $language;
			}
		}
		return false;
	}

	public function adminHead()
	{
		// Load the plugin only in the controllers setted in $this->loadOnController
		if (!in_array($GLOBALS['ADMIN_CONTROLLER'], $this->loadOnController)) {
			return false;
		}

		return '<link rel="stylesheet" type="text/css" href="' . $this->htmlPath() . 'css/tinymce_toolbar.css?version=' . $this->version() . '">' . PHP_EOL;
	}

	public function adminBodyEnd()
	{
		global $L;
		global $site;

		// Load the plugin only in the controllers setted in $this->loadOnController
		if (!in_array($GLOBALS['ADMIN_CONTROLLER'], $this->loadOnController)) {
			return false;
		}

		$version = $this->version();

		// Plugins listed in the settings that are not shipped are skipped,
		// TinyMCE stops loading the editor when a plugin is missing
		$plugins = array_values(array_intersect(
			array_filter(explode(' ', $this->getValue('plugins'))),
			$this->availablePlugins()
		));

		// The floating toolbar is enabled from its own setting
		$plugins = array_values(array_diff($plugins, array('quickbars')));
		if ($this->getValue('quickbars')) {
			$plugins[] = 'quickbars';
		}

		$codesampleLanguages = array();
		if (in_array('codesample', $plugins)) {
			foreach (explode('|', $this->getValue('codesampleLanguages')) as $codesampleLang) {
				$values = explode(' ', trim($codesampleLang));
				if (count($values) >= 2) {
					$value = array_pop($values);
					$codesampleLanguages[] = array('text' => implode(' ', $values), 'value' => $value);
				}
			}
		}

		$config = array(
			'selector' => '#jseditor',
			'element_format' => 'html',
			'entity_encoding' => 'raw',
			'schema' => 'html5',
			'statusbar' => false,
			'menubar' => false,
			'branding' => false,
			'promotion' => false,
			'license_key' => 'gpl',
			'highlight_on_focus' => false,
			'browser_spellcheck' => true,
			'content_language' => $site->language(),
			'pagebreak_separator' => PAGE_BREAK,
			'pagebreak_split_block' => true,
			'paste_as_text' => true,
			'remove_script_host' => false,
			'convert_urls' => true,
			'relative_urls' => false,
			'valid_elements' => '*[*]',
			'sandbox_iframes' => false,
			'cache_suffix' => '?version=' . $version,
			'plugins' => $plugins,
			'toolbar' => trim($this->getValue('toolbar1') . ' ' . $this->getValue('toolbar2')),
			'contextmenu' => $this->getValue('contextmenu'),
			'content_css' => $this->htmlPath() . 'css/tinymce_content.css?version=' . $version,
			'codesample_languages' => $codesampleLanguages,
			'image_description' => true,
			'image_advtab' => true,
			'image_caption' => true,
			'image_uploadtab' => true,
			'images_file_types' => implode(',', $GLOBALS['ALLOWED_IMG_EXTENSION']),
			'link_default_protocol' => 'https',
			'link_context_toolbar' => true,
			'media_live_embeds' => true,
			// quickbars: floating toolbar when text is selected, nothing on empty lines
			'quickbars_selection_toolbar' => 'bold italic | quicklink h2 h3 blockquote',
			'quickbars_insert_toolbar' => false
		);

		$language = $this->language();
		if ($language) {
			$config['language'] = $language;
		}

		if (IMAGE_RELATIVE_TO_ABSOLUTE) {
			$config['document_base_url'] = DOMAIN_UPLOADS;
		}

		$configJSON = json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
		$imageAltText = json_encode($L->g('Image description'));
		$pageImagesKey = json_encode(defined('PAGE_IMAGES_KEY') ? PAGE_IMAGES_KEY : '');

		$html = '<script src="' . $this->htmlPath() . 'tinymce/tinymce.min.js?version=' . $version . '"></script>' . PHP_EOL;
		$html .= <<<EOF
<script>

	// Insert an image in the editor at the cursor position
	// Function required for Bludit
	function editorInsertMedia(filename, alt) {
		var imageAlt = (typeof alt != 'undefined' && alt !== null) ? alt : $imageAltText;
		tinymce.activeEditor.insertContent("<img src=\""+sanitizeHTML(filename)+"\" alt=\""+sanitizeHTML(String(imageAlt))+"\">");
	}

	// Insert a linked image in the editor at the cursor position
	// Function required for Bludit
	function editorInsertLinkedMedia(filename, link, alt) {
		var imageAlt = (typeof alt != 'undefined' && alt !== null) ? alt : $imageAltText;
		tinymce.activeEditor.insertContent("<a href=\""+sanitizeHTML(link)+"\"><img src=\""+sanitizeHTML(filename)+"\" alt=\""+sanitizeHTML(String(imageAlt))+"\"></a>");
	}

	// Returns the content of the editor
	// Function required for Bludit
	function editorGetContent() {
		var editor = tinymce.get('jseditor');
		return editor ? editor.getContent() : document.getElementById('jseditor').value;
	}

	(function() {
		var config = $configJSON;
		var firstInit = true;

		// Images pasted, dropped or uploaded from the image dialog are stored
		// in the page images, the same as the media manager
		config.images_upload_handler = function(blobInfo, progress) {
			return new Promise(function(resolve, reject) {
				// Pasted images are named by TinyMCE as "blobid0.png"
				var filename = blobInfo.filename();
				if (filename.indexOf("blobid") === 0) {
					filename = "image-" + Date.now() + filename.substring(filename.lastIndexOf("."));
				}

				var formData = new FormData();
				formData.append("images[]", blobInfo.blob(), filename);
				formData.append("uuid", $pageImagesKey);
				formData.append("tokenCSRF", tokenCSRF);

				var xhr = new XMLHttpRequest();
				xhr.open("POST", HTML_PATH_ADMIN_ROOT + "ajax/upload-images");
				xhr.upload.onprogress = function(e) {
					if (e.lengthComputable) {
						progress(e.loaded / e.total * 100);
					}
				};
				xhr.onload = function() {
					var data = null;
					try {
						data = JSON.parse(xhr.responseText);
					} catch (error) {}
					if (!data || data.status != 0 || !data.images || !data.images.length) {
						reject({ message: (data && data.message) ? data.message : "HTTP " + xhr.status, remove: true });
						return;
					}
					// Refresh the media manager so it lists the new image
					if (typeof getFiles == "function") {
						getFiles(1);
					}
					resolve(typeof mediaImageUrl == "function" ? mediaImageUrl(data.images[0]) : data.images[0]);
				};
				xhr.onerror = function() {
					reject({ message: "HTTP " + xhr.status, remove: true });
				};
				xhr.send(formData);
			});
		};

		config.init_instance_callback = function(editor) {
			if (typeof window.bluditUpdateWordCount == "function") {
				window.bluditUpdateWordCount();
			}
			// Let the content form take its initial snapshot now that the
			// editor is ready and the content has its final formatting.
			// Only the first time, the editor is created again when the
			// color mode changes and the content can have unsaved changes.
			if (firstInit) {
				firstInit = false;
				if (typeof window.bluditTakeFormSnapshot == "function") {
					window.bluditTakeFormSnapshot();
				}
			}
		};

		function isDark() {
			return document.documentElement.getAttribute("data-bs-theme") === "dark";
		}

		// Same color mode as the admin panel
		function initEditor() {
			var dark = isDark();
			config.skin = dark ? "oxide-dark" : "oxide";
			config.body_class = dark ? "bludit-dark" : "bludit-light";
			config.auto_focus = firstInit ? "jseditor" : false;
			tinymce.init(config);
		}

		initEditor();

		// With the "system" color mode the admin panel follows the operating
		// system, TinyMCE can't change the skin of a running editor so it is
		// created again, remove() keeps the content in the textarea.
		var currentDark = isDark();
		new MutationObserver(function() {
			if (isDark() === currentDark) {
				return;
			}
			currentDark = isDark();
			var editor = tinymce.get("jseditor");
			if (editor) {
				editor.remove();
				initEditor();
			}
		}).observe(document.documentElement, { attributes: true, attributeFilter: ["data-bs-theme"] });
	})();

</script>
EOF;
		return $html;
	}
}
