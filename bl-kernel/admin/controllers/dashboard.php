<?php defined('BLUDIT') or die('Bludit CMS.');

// ============================================================================
// Functions
// ============================================================================
// Upgrades the data of the site after a new version of Bludit is installed.
// The site stores the version it was last upgraded to, a new installation or
// a site from Bludit v3 has none and runs it once.
// The upgrade runs on the first visit to the dashboard by any user, only an
// administrator can run it again with ?update.
function updateBludit() {
	global $site;
	global $syslog;

	$forced = isset($_GET['update']) && checkRole(array('admin'), false);
	if (version_compare($site->currentVersion(), BLUDIT_VERSION, '<') || $forced) {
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

// Try update Bludit
updateBludit();

// Title of the page
$layout['title'] .= ' - '.$L->g('Dashboard');