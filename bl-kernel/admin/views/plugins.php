<?php

echo Bootstrap::pageTitle(array('title' => $L->g('Plugins'), 'icon' => 'puzzle-piece'));

echo Bootstrap::link(array(
	'title' => $L->g('Add a plugin'),
	'href' => HTML_PATH_ADMIN_ROOT . 'add-plugin',
	'icon' => 'plus'
));

echo Bootstrap::link(array(
	'title' => $L->g('Change the position of the plugins'),
	'href' => HTML_PATH_ADMIN_ROOT . 'plugins-position',
	'icon' => 'arrows',
	'class' => 'ms-3'
));

// There is a license of Bludit PRO but for another version
if (defined('BLUDIT_PRO_LICENSE_INVALID')) {
	echo '<div class="alert alert-warning mt-3">' . sprintf($L->g('The Bludit PRO license is not valid for this version'), Sanitize::html(BLUDIT_PRO_LICENSE_INVALID), Sanitize::html(BLUDIT_VERSION)) . '</div>';
}

// Cached list of plugins from the directory, it's used to know if there is a
// new version of a plugin installed, the directory is never downloaded here,
// not even when the cache is expired, only add-plugin downloads it
$pluginsAvailable = PluginsDirectory::getCachedIndex();
if ($pluginsAvailable === false) {
	$pluginsAvailable = array();
}

// Returns the row of the plugin in the directory when there is a new version
function pluginUpdateAvailable($plugin, $pluginsAvailable) {
	$id = $plugin->directoryName();
	if (!isset($pluginsAvailable[$id])) {
		return false;
	}
	if (version_compare($pluginsAvailable[$id]['version'], $plugin->version(), '>')) {
		return $pluginsAvailable[$id];
	}
	return false;
}

// Badge next to the name of the plugins that are part of Bludit PRO
function proBadge($plugin) {
	return $plugin->pro() ? '<span class="status-badge status-badge-inline status-pro ms-2">PRO</span>' : '';
}

// Buttons to update and delete a plugin, plain forms so the action is a POST
// protected by the tokenCSRF, the links to activate and deactivate are GET
function postLink($url, $text) {
	global $security;

	$html  = '<form method="post" class="d-inline" action="' . $url . '">';
	$html .= '<input type="hidden" name="tokenCSRF" value="' . $security->getTokenCSRF() . '">';
	$html .= '<button type="submit" class="btn btn-link p-0 border-0 align-baseline">' . $text . '</button>';
	$html .= '</form>';
	return $html;
}

function pluginActions($plugin, $pluginsAvailable) {
	global $L;
	global $security;

	$id = $plugin->directoryName();
	$html = '';

	if (pluginUpdateAvailable($plugin, $pluginsAvailable) !== false) {
		$html .= '<form method="post" class="d-inline" action="' . HTML_PATH_ADMIN_ROOT . 'update-plugin">';
		$html .= '<input type="hidden" name="tokenCSRF" value="' . $security->getTokenCSRF() . '">';
		$html .= '<input type="hidden" name="pluginId" value="' . $id . '">';
		$html .= '<button type="submit" class="btn btn-link p-0 border-0 align-baseline">' . $L->g('Update') . '</button>';
		$html .= '</form>';
	}

	// The text goes inside a javascript string inside an html attribute, a
	// translation with an apostrophe breaks the handler and the plugin is
	// deleted without asking, addslashes escapes it for javascript and
	// Sanitize::html for the attribute
	$confirmation = Sanitize::html(addslashes($L->g('Are you sure you want to delete this plugin?')));
	$html .= '<form method="post" class="d-inline" action="' . HTML_PATH_ADMIN_ROOT . 'delete-plugin' . '" onsubmit="return confirm(\'' . $confirmation . '\')">';
	$html .= '<input type="hidden" name="tokenCSRF" value="' . $security->getTokenCSRF() . '">';
	$html .= '<input type="hidden" name="pluginId" value="' . $id . '">';
	$html .= '<button type="submit" class="btn btn-link p-0 border-0 align-baseline text-danger">' . $L->g('Delete') . '</button>';
	$html .= '</form>';

	return $html;
}

?>

<label class="list-search mt-3 mb-3">
	<span class="fa fa-search"></span>
	<input type="text" dir="auto" id="search" placeholder="<?php $L->p('Search plugins') ?>" autocomplete="off">
</label>
<script>
	$(document).ready(function() {
		$("#search").on("keyup", function() {
			var textToSearch = $(this).val().toLowerCase();
			$(".searchItem").each(function() {
				var item = $(this);
				item.hide();
				item.find(".searchText").each(function() {
					var element = $(this).text().toLowerCase();
					if (element.indexOf(textToSearch) != -1) {
						item.show();
					}
				});
			});
		});
	});
</script>

<?php

echo Bootstrap::formTitle(array('title' => $L->g('Enabled plugins')));

echo '
<div class="table-card">
<table class="table">
	<tbody>
';

// Show installed plugins
foreach ($pluginsInstalled as $plugin) {

	if ($plugin->type() == 'theme') {
		// Do not display theme's plugins
		continue;
	}

	echo '<tr id="' . $plugin->className() . '" class="searchItem">';

	echo '<td class="align-middle w-25">
		<div class="searchText row-title">' . $plugin->name() . proBadge($plugin) . '</div>
		<div class="row-links">';
	if (method_exists($plugin, 'form')) {
		echo '<a href="' . HTML_PATH_ADMIN_ROOT . 'configure-plugin/' . $plugin->className() . '">' . $L->g('Settings') . '</a>';
	}
	echo postLink(HTML_PATH_ADMIN_ROOT . 'uninstall-plugin/' . $plugin->className(), $L->g('Deactivate'));
	echo pluginActions($plugin, $pluginsAvailable);
	echo '</div>';
	echo '</td>';

	echo '<td class="searchText align-middle d-none d-sm-table-cell row-text">';
	echo $plugin->description();
	echo '</td>';

	echo '<td class="text-center align-middle d-none d-lg-table-cell">';
	echo '<span class="row-muted">' . $plugin->version() . '</span>';
	$newVersion = pluginUpdateAvailable($plugin, $pluginsAvailable);
	if ($newVersion !== false) {
		echo ' <span class="status-badge status-badge-inline status-published" title="' . $L->g('There is a new version available') . '">' . Sanitize::html($newVersion['version']) . '</span>';
	} elseif (!$plugin->isCompatible()) {
		echo ' <span class="status-badge status-badge-inline status-draft" title="' . $L->g('This plugin may not be supported by this version of Bludit') . '">' . $L->g('Update') . '</span>';
	}
	echo '</td>';

	echo '<td class="text-center align-middle d-none d-lg-table-cell">
		<a class="row-muted" target="_blank" href="' . $plugin->website() . '">' . $plugin->author() . '</a>
	</td>';

	echo '</tr>';
}

echo '
	</tbody>
</table>
</div>
';

echo Bootstrap::formTitle(array('title' => $L->g('Disabled plugins')));

echo '
<div class="table-card">
<table class="table">
	<tbody>
';

// Plugins not installed
$pluginsNotInstalled = array_diff_key($plugins['all'], $pluginsInstalled);
foreach ($pluginsNotInstalled as $plugin) {

	if ($plugin->type() == 'theme') {
		// Do not display theme's plugins
		continue;
	}
	echo '<tr id="' . $plugin->className() . '" class="searchItem">';

	// A locked plugin is part of Bludit PRO and there is no valid license
	if ($plugin->locked()) {
		$activate = '<a target="_blank" href="https://pro.bludit.com"><span class="fa fa-lock"></span> ' . $L->g('Requires Bludit PRO') . '</a>';
	} else {
		$activate = postLink(HTML_PATH_ADMIN_ROOT . 'install-plugin/' . $plugin->className(), $L->g('Activate'));
	}

	echo '<td class="align-middle w-25">
		<div class="searchText row-title">' . $plugin->name() . proBadge($plugin) . '</div>
		<div class="row-links">
			' . $activate . '
			' . pluginActions($plugin, $pluginsAvailable) . '
		</div>
	</td>';

	echo '<td class="searchText align-middle d-none d-sm-table-cell row-text">';
	echo $plugin->description();
	echo '</td>';

	echo '<td class="text-center align-middle d-none d-lg-table-cell">';
	echo '<span class="row-muted">' . $plugin->version() . '</span>';
	echo '</td>';

	echo '<td class="text-center align-middle d-none d-lg-table-cell">
		<a class="row-muted" target="_blank" href="' . $plugin->website() . '">' . $plugin->author() . '</a>
	</td>';

	echo '</tr>';
}

echo '
	</tbody>
</table>
</div>
';
