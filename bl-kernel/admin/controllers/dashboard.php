<?php defined('BLUDIT') or die('Bludit CMS.');

// ============================================================================
// Functions
// ============================================================================
// Upgrades the data of the site after a new version of Bludit is installed.
// The site stores the version it was last upgraded to, a new installation or
// a site from Bludit v3 has none and runs it once.
// It runs on the first visit to the dashboard, by any user.
function upgradeSiteData() {
	global $site;
	global $syslog;

	if (version_compare($site->currentVersion(), BLUDIT_VERSION, '<')) {
		Log::set('UPDATE SYSTEM - Starting.');

		// Generate a per-installation preview key if missing
		if (empty($site->getField('previewKey'))) {
			$site->set(array('previewKey'=>Text::generateToken()));
		}

		$site->set(array('currentVersion'=>BLUDIT_VERSION));
		Log::set('UPDATE SYSTEM - Finished.');

		// Add to syslog
		$syslog->add(array(
			'dictionaryKey'=>'system-updated',
			'notes'=>'Bludit v'.BLUDIT_VERSION
		));
	}
}

// ============================================================================
// Main before POST
// ============================================================================

// ============================================================================
// POST Method
// ============================================================================

// ============================================================================
// Main after POST
// ============================================================================

// Upgrade the data of the site if there is a new version
upgradeSiteData();

// Title of the page
$layout['title'] .= ' - '.$L->g('Dashboard');