<?php defined('BLUDIT') or die('Bludit CMS.');

// ============================================================================
// Check role
// ============================================================================

checkRole(array('admin'));

// ============================================================================
// Functions
// ============================================================================

// ============================================================================
// Main before POST
// ============================================================================

// ============================================================================
// POST Method
// ============================================================================

// Only by POST, the token is checked for every POST request, a GET link from
// another site can't activate a plugin
$pluginClassName = $layout['parameters'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	if (!activatePlugin($pluginClassName)) {
		Log::set('Fail when try to activate the plugin.', LOG_TYPE_ERROR);
	}
}

// ============================================================================
// Main after POST
// ============================================================================

// Go back to the plugins page, the alert with the result is set by activatePlugin()
Redirect::page('plugins#'.$pluginClassName);
