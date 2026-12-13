<?php defined('BLUDIT') or die('Bludit CMS.');

// ============================================================================
// Variables
// ============================================================================
$themePlugin = getPlugin($site->theme()); // Returns plugin object or False

// ============================================================================
// Functions
// ============================================================================

function buildThemes()
{
	global $L;

	$themes = array();
	$themesPaths = Filesystem::listDirectories(PATH_THEMES);

	foreach ($themesPaths as $themePath) {
		list($database) = $L->readExtension($themePath . DS);
		if (empty($database)) {
			Log::set('99.themes.php' . LOG_SEP . 'Language file error on theme ' . $themePath);
			continue;
		}

		$database['dirname'] = basename($themePath);

		// --- Metadata ---
		$filenameMetadata = $themePath . DS . 'metadata.json';

		if (Sanitize::pathFile($filenameMetadata)) {
			$metadataString = file_get_contents($filenameMetadata);
			$metadata = json_decode($metadataString, true);

			$database['compatible'] = false;
			if (!empty($metadata['compatible'])) {
				$bluditRoot = explode('.', BLUDIT_VERSION);
				$compatible = explode(',', $metadata['compatible']);
				foreach ($compatible as $version) {
					$root = explode('.', $version);
					if ($root[0] == $bluditRoot[0] && $root[1] == $bluditRoot[1]) {
						$database['compatible'] = true;
					}
				}
			}

			$database = $database + $metadata;
			// A locked theme is part of Bludit PRO and there is no valid license
			$database['locked'] = isset($metadata['pro']) && $metadata['pro'] === true && !defined('BLUDIT_PRO');
			array_push($themes, $database);
		}
	}

	return $themes;
}

// ============================================================================
// Main
// ============================================================================

list(, $words) = $L->readExtension(THEME_DIR);
$L->add($words);
