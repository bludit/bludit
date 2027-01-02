<?php

/*
 * Bludit
 * https://www.bludit.com
 * Author Diego Najar
 * Bludit is opensource software licensed under the MIT license.
*/

// Security constant
define('BLUDIT', true);

// Directory separator
define('DS', DIRECTORY_SEPARATOR);

// PHP paths
define('PATH_ROOT',		__DIR__ . DS);
define('PATH_CONTENT',		PATH_ROOT . 'bl-content' . DS);
define('PATH_KERNEL',		PATH_ROOT . 'bl-kernel' . DS);
define('PATH_LANGUAGES',	PATH_ROOT . 'bl-languages' . DS);
define('PATH_UPLOADS',		PATH_CONTENT . 'uploads' . DS);
define('PATH_TMP',		PATH_CONTENT . 'tmp' . DS);
define('PATH_PAGES',		PATH_CONTENT . 'pages' . DS);
define('PATH_WORKSPACES',	PATH_CONTENT . 'workspaces' . DS);
define('PATH_DATABASES',	PATH_CONTENT . 'databases' . DS);
define('PATH_PLUGINS_DATABASES', PATH_CONTENT . 'databases' . DS . 'plugins' . DS);
define('PATH_UPLOADS_PROFILES',	PATH_UPLOADS . 'profiles' . DS);
define('PATH_UPLOADS_THUMBNAILS', PATH_UPLOADS . 'thumbnails' . DS);
define('PATH_UPLOADS_PAGES',	PATH_UPLOADS . 'pages' . DS);
define('PATH_HELPERS',		PATH_KERNEL . 'helpers' . DS);
define('PATH_ABSTRACT',		PATH_KERNEL . 'abstract' . DS);

// Protecting against Symlink attacks
define('CHECK_SYMBOLIC_LINKS', TRUE);

// Filename for pages
define('FILENAME', 'index.txt');

// Domain and protocol
define('DOMAIN', $_SERVER['HTTP_HOST']);

if (!empty($_SERVER['HTTPS'])) {
	define('PROTOCOL', 'https://');
} else {
	define('PROTOCOL', 'http://');
}

// Base URL
// Change the base URL or leave it empty if you want to Bludit try to detect the base URL.
$base = '';

if (!empty($_SERVER['DOCUMENT_ROOT']) && !empty($_SERVER['SCRIPT_NAME']) && empty($base)) {
	$base = str_replace($_SERVER['DOCUMENT_ROOT'], '', $_SERVER['SCRIPT_NAME']);
	$base = dirname($base);
} elseif (empty($base)) {
	$base = empty($_SERVER['SCRIPT_NAME']) ? $_SERVER['PHP_SELF'] : $_SERVER['SCRIPT_NAME'];
	$base = dirname($base);
}

if (strpos($_SERVER['REQUEST_URI'], $base) !== 0) {
	$base = '/';
} elseif ($base != DS) {
	$base = trim($base, '/');
	$base = '/' . $base . '/';
} else {
	// Workaround for Windows Web Servers
	$base = '/';
}

define('HTML_PATH_ROOT', $base);

// Log separator
define('LOG_SEP', ' | ');

// JSON
if (!defined('JSON_PRETTY_PRINT')) {
	define('JSON_PRETTY_PRINT', 128);
}

// Database format date
define('DB_DATE_FORMAT', 'Y-m-d H:i:s');

// Charset, default UTF-8.
define('CHARSET', 'UTF-8');

// Same as the default site setting, used by Text::cleanUrl() to generate the tag keys
define('EXTREME_FRIENDLY_URL', true);

// Default language file
define('DEFAULT_LANGUAGE_FILE', 'en.json');

// Directory permissions
define('DIR_PERMISSIONS', 0755);

// Check the requirements, this goes before any code that needs the PHP modules.
// When a required check fails the installer stops here and shows the table of checks.
// When only a recommended one fails, the table is shown on the first page and the user can continue.
$checks = checkSystem();
$firstPage = $_SERVER['REQUEST_METHOD'] == 'GET' && !isset($_GET['language']) && !isset($_GET['demo']) && !isset($_GET['continue']);
$requiredFailed = false;
$recommendedFailed = false;
foreach ($checks as $check) {
	if (!$check['passed']) {
		if ($check['required']) {
			$requiredFailed = true;
		} else {
			$recommendedFailed = true;
		}
	}
}
if ($requiredFailed || ($recommendedFailed && $firstPage && !alreadyInstalled())) {
	showChecks($checks, !$requiredFailed);
	exit;
}

// Set internal character encoding
mb_internal_encoding(CHARSET);

// Set HTTP output character encoding
mb_http_output(CHARSET);

// --- PHP Classes ---
include(PATH_ABSTRACT . 'dbjson.class.php');
include(PATH_HELPERS . 'sanitize.class.php');
include(PATH_HELPERS . 'valid.class.php');
include(PATH_HELPERS . 'text.class.php');
include(PATH_HELPERS . 'log.class.php');
include(PATH_HELPERS . 'date.class.php');
include(PATH_KERNEL . 'language.class.php');

// --- LANGUAGE and LOCALE ---
// Try to detect the language from browser or headers
$languageFromHTTP = 'en';
$localeFromHTTP = 'en_US';

if (isset($_GET['language'])) {
	$languageFromHTTP = Sanitize::html($_GET['language']);
} elseif (!empty($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
	// Try to detect the language browser, clients like curl send no header
	$languageFromHTTP = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);

	// Try to detect the locale
	if (function_exists('locale_accept_from_http')) {
		$localeFromHTTP = locale_accept_from_http($_SERVER['HTTP_ACCEPT_LANGUAGE']);
	}
}

$finalLanguage = 'en';
$languageFiles = getLanguageList();
foreach ($languageFiles as $fname => $native) {
	if (($languageFromHTTP == $fname) || ($localeFromHTTP == $fname)) {
		$finalLanguage = $fname;
	}
}

$L = $language = new Language($finalLanguage);

// Set locale
setlocale(LC_ALL, $localeFromHTTP);

// --- TIMEZONE ---

// Check if timezone is defined in php.ini
$iniDate = ini_get('date.timezone');
if (empty($iniDate)) {
	// Timezone not defined in php.ini, then set UTC as default.
	date_default_timezone_set('UTC');
}

// ============================================================================
// FUNCTIONS
// ============================================================================

// Returns an array with all languages
function getLanguageList()
{
	$files = glob(PATH_LANGUAGES . '*.json');
	$tmp = array();
	foreach ($files as $file) {
		$t = new dbJSON($file, false);
		$native = $t->db['language-data']['native'];
		$locale = basename($file, '.json');
		$tmp[$locale] = $native;
	}

	return $tmp;
}

// Check if Bludit is installed
function alreadyInstalled()
{
	return file_exists(PATH_DATABASES . 'site.php');
}

// Check the requirements: PHP version, PHP modules, write permissions and rewrite rules.
// Returns all the checks, passed or not, the recommended ones do not block the installation. It runs before the classes are loaded and maybe
// with modules missing, use only basic PHP functions here and in showChecks().
function checkSystem()
{
	$checks = array();

	$checks[] = array(
		'name' => 'PHP 8.0 or higher',
		'required' => true,
		'passed' => version_compare(phpversion(), '8.0', '>='),
		'solution' => 'The server is running PHP ' . phpversion() . '. Upgrade PHP on the server or select a newer version in the control panel of your hosting.',
		'link' => 'https://docs.bludit.com/en/getting-started/requirements'
	);

	// Module => package that provides it on Debian and Ubuntu
	$modulesRequired = array(
		'mbstring' => 'php-mbstring',
		'json' => 'php-common',
		'gd' => 'php-gd',
		'dom' => 'php-xml',
		'session' => 'php-common',
		'fileinfo' => 'php-common'
	);
	foreach ($modulesRequired as $module => $package) {
		$checks[] = array(
			'name' => 'PHP module ' . $module,
			'required' => true,
			'passed' => extension_loaded($module),
			'solution' => 'Enable the module <code>' . $module . '</code> in the control panel of your hosting, or install it and restart the web server or PHP-FPM. On Debian and Ubuntu it is in the package <code>' . $package . '</code>.',
			'link' => 'https://docs.bludit.com/en/getting-started/requirements'
		);
	}

	// The next checks write files, they are only for a new installation
	if (!alreadyInstalled()) {
		// Try to create the directory content
		@mkdir(PATH_CONTENT, DIR_PERMISSIONS, true);

		$checks[] = array(
			'name' => 'Directory bl-content is writable',
			'required' => true,
			'passed' => is_writable(PATH_CONTENT),
			'solution' => 'Give write permissions on the directory <code>bl-content</code> to the user of the web server, for example <code>www-data</code>.',
			'link' => 'https://docs.bludit.com/en/how-to/installation-on-gnu-linux'
		);

		// Try to create .htaccess, only Apache and LiteSpeed use it
		$htaccessContent = 'AddDefaultCharset UTF-8

<IfModule mod_rewrite.c>

# Enable rewrite rules
RewriteEngine on

# Base directory
RewriteBase ' . HTML_PATH_ROOT . '

# Deny direct access to the next directories
RewriteRule ^bl-content/(databases|workspaces|pages|tmp|pro)/.*$ - [R=404,L]

# All URL process by index.php
# The Authorization header is forwarded, by default Apache does not pass it to PHP,
# the API and the MCP endpoint read the token from it
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*) index.php [PT,L,E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

</IfModule>';

		$htaccessCreated = @file_put_contents(PATH_ROOT . '.htaccess', $htaccessContent);
		$webserver = empty($_SERVER['SERVER_SOFTWARE']) ? '' : $_SERVER['SERVER_SOFTWARE'];
		if (stripos($webserver, 'apache') !== false || stripos($webserver, 'litespeed') !== false) {
			$checks[] = array(
				'name' => 'File .htaccess is writable',
				'required' => true,
				'passed' => (bool) $htaccessCreated,
				'solution' => 'Give write permissions on the file <code>.htaccess</code>, or on the directory of Bludit if the file does not exist, to the user of the web server.',
				'link' => 'https://docs.bludit.com/en/webservers/apache'
			);
		}

		// Only available when PHP runs as an Apache module
		if (function_exists('apache_get_modules')) {
			$checks[] = array(
				'name' => 'Apache module mod_rewrite',
				'required' => true,
				'passed' => in_array('mod_rewrite', apache_get_modules()),
				'solution' => 'Enable the module and restart Apache. On Debian and Ubuntu run <code>a2enmod rewrite</code>.',
				'link' => 'https://docs.bludit.com/en/webservers/apache'
			);
		}
	}

	// Recommended modules, Bludit works without them but some features do not
	$checks[] = array(
		'name' => 'PHP module curl',
		'required' => false,
		'passed' => extension_loaded('curl'),
		'solution' => 'Needed to download plugins and updates of Bludit. On Debian and Ubuntu it is in the package <code>php-curl</code>.',
		'link' => 'https://www.php.net/manual/en/book.curl.php'
	);
	$checks[] = array(
		'name' => 'PHP module zip',
		'required' => false,
		'passed' => extension_loaded('zip'),
		'solution' => 'Needed to install plugins and updates of Bludit. On Debian and Ubuntu it is in the package <code>php-zip</code>.',
		'link' => 'https://www.php.net/manual/en/book.zip.php'
	);
	$checks[] = array(
		'name' => 'PHP module sodium or openssl',
		'required' => false,
		'passed' => extension_loaded('sodium') || extension_loaded('openssl'),
		'solution' => 'Needed to verify the signature of plugins and updates of Bludit. One of the two is enough, enable it in the control panel of your hosting or in the PHP configuration.',
		'link' => 'https://www.php.net/manual/en/book.sodium.php'
	);
	$checks[] = array(
		'name' => 'PHP module tokenizer',
		'required' => false,
		'passed' => extension_loaded('tokenizer'),
		'solution' => 'Needed to check the plugins before installing them. On Debian and Ubuntu it is in the package <code>php-common</code>.',
		'link' => 'https://www.php.net/manual/en/book.tokenizer.php'
	);

	foreach ($checks as $check) {
		if (!$check['passed']) {
			error_log(($check['required'] ? '[ERROR]' : '[WARN]') . ' Installer check failed: '  . $check['name'], 0);
		}
	}

	return $checks;
}

// Page with the table of checks, in English because the languages are not loaded yet
function showChecks($checks, $canContinue)
{
	showHead('Bludit Installer', 'en', 'ltr');
?>
<body class="login">
	<div class="login-container login-container-wide">
		<div class="login-card">
			<div class="login-logo">
				<div class="logo-icon">
					<img src="bl-kernel/img/logo.svg" alt="">
				</div>
				<h1>Bludit Installer</h1>
				<p><?php echo $canContinue ? 'You can install Bludit, but some features will not work' : 'The server needs some changes before installing Bludit' ?></p>
			</div>

			<table class="checks">
				<thead>
					<tr>
						<th scope="col">Check</th>
						<th scope="col">Result</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($checks as $check) : ?>
						<tr>
							<td>
								<div class="check-name"><?php echo $check['name'] ?></div>
								<?php if (!$check['passed']) : ?>
									<div class="check-solution"><?php echo $check['solution'] ?> <a href="<?php echo $check['link'] ?>" target="_blank" rel="noopener">Read more</a></div>
								<?php endif ?>
							</td>
							<td>
								<?php if ($check['passed']) : ?>
									<span class="check-result check-passed">&#10003; Passed</span>
								<?php elseif (!$check['required']) : ?>
									<span class="check-result check-recommended">! Recommended</span>
								<?php else : ?>
									<span class="check-result check-failed">&#10007; Failed</span>
								<?php endif ?>
							</td>
						</tr>
					<?php endforeach ?>
				</tbody>
			</table>

			<a class="btn btn-login" href="">Check again</a>
			<?php if ($canContinue) : ?>
				<a class="btn btn-continue" href="?continue=true">Continue anyway</a>
			<?php endif ?>
		</div>
	</div>
</body>

</html>
<?php
}

// Head of the HTML and styles, shared by the installer and the table of checks
function showHead($title, $language, $direction)
{
?>
<!DOCTYPE html>
<html lang="<?php echo $language ?>" dir="<?php echo $direction ?>">

<head>
	<title><?php echo $title ?></title>
	<meta charset="<?php echo CHARSET ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="robots" content="noindex,nofollow">

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="bl-kernel/img/favicon.png?version=<?php echo time() ?>">

	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="bl-kernel/css/bootstrap5.min.css?version=<?php echo time() ?>">
	<link rel="stylesheet" type="text/css" href="bl-kernel/admin/themes/booty/css/bludit.css?version=<?php echo time() ?>">
	<link rel="stylesheet" type="text/css" href="bl-kernel/admin/themes/booty/css/bludit.bootstrap.css?version=<?php echo time() ?>">

	<!-- Javascript -->
	<script charset="utf-8" src="bl-kernel/js/jquery.min.js?version=<?php echo time() ?>"></script>
	<script charset="utf-8" src="bl-kernel/js/bootstrap5.bundle.min.js?version=<?php echo time() ?>"></script>
	<script charset="utf-8" src="bl-kernel/js/jstz.min.js?version=<?php echo time() ?>"></script>

	<style>
		/* Same look as the login form, see bl-kernel/admin/themes/booty/login.php */
		body.login {
			min-height: 100vh;
			min-height: 100dvh;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			background: linear-gradient(135deg, #1e88e5 0%, #1565c0 50%, #0d47a1 100%);
			padding: 20px;
		}

		.login-container {
			width: 100%;
			max-width: 420px;
		}

		.login-card {
			background: var(--bg-card);
			border-radius: var(--radius-md);
			box-shadow: 0 20px 50px rgba(15, 23, 42, 0.35);
			padding: 36px;
			animation: fadeInUp 0.4s ease-out;
		}

		@media (max-width: 400px) {
			body.login {
				padding: 16px;
			}

			.login-card {
				padding: 24px 20px;
			}
		}

		@keyframes fadeInUp {
			from {
				opacity: 0;
				transform: translateY(12px);
			}

			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		.login-logo {
			text-align: center;
			margin-bottom: 24px;
		}

		.login-logo .logo-icon {
			width: 52px;
			height: 52px;
			background: var(--bg-brand);
			border-radius: var(--radius-sm);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			margin-bottom: 12px;
		}

		.login-logo .logo-icon img {
			width: 26px;
			height: 26px;
			filter: brightness(0) invert(1);
		}

		.login-logo h1 {
			font-size: 1.25rem;
			font-weight: var(--font-weight-semibold);
			color: var(--text-primary);
			margin: 0;
		}

		.login-logo p {
			color: var(--text-secondary);
			font-size: 0.9rem;
			margin: 4px 0 0;
		}

		.login-card .form-group {
			margin-bottom: 16px;
		}

		.login-card .form-group label {
			font-weight: var(--font-weight-medium);
			color: var(--text-secondary);
			margin-bottom: 6px;
			font-size: 0.85rem;
		}

		.login-card .form-control,
		.login-card .form-select {
			border: 2px solid var(--border-color);
			border-radius: var(--radius-sm);
			padding-top: 10px;
			padding-bottom: 10px;
			/* 16px, not rem: iOS Safari zooms in on inputs under 16px */
			font-size: 16px;
			height: auto;
			transition: all 0.2s ease;
			background-color: var(--bg-main);
			color: var(--text-primary);
		}

		.login-card .form-control:focus,
		.login-card .form-select:focus {
			border-color: #0078D4 !important;
			box-shadow: none !important;
			background-color: var(--bg-card);
		}

		.login-card .form-control:disabled {
			color: var(--text-secondary);
			background-color: var(--bg-sidebar);
		}

		.login-card .btn-login {
			background: #0078D4;
			border: none;
			border-radius: var(--radius-sm);
			padding: 11px 16px;
			margin-top: 8px;
			font-size: 0.95rem;
			font-weight: var(--font-weight-semibold);
			color: white;
			width: 100%;
			transition: all 0.2s ease;
		}

		.login-card .btn-login:hover {
			background: #005A9E;
		}

		.login-card .btn-login svg {
			margin-inline-start: 8px;
			vertical-align: middle;
		}

		[dir="rtl"] .login-card .btn-login svg {
			transform: scaleX(-1);
		}

		.login-alert {
			border: none;
			border-radius: var(--radius-sm);
			padding: 12px 16px;
			margin-bottom: 20px;
			font-weight: var(--font-weight-medium);
			font-size: 0.9rem;
			background: var(--color-danger);
			color: white;
			box-shadow: var(--shadow-md);
		}

		/* Table of checks */
		.login-container-wide {
			max-width: 600px;
		}

		.checks {
			width: 100%;
			margin-bottom: 16px;
			font-size: 0.9rem;
		}

		.checks th {
			padding: 0 0 8px;
			color: var(--text-secondary);
			font-size: 0.85rem;
			font-weight: var(--font-weight-medium);
		}

		.checks td {
			padding: 10px 0;
			border-top: 1px solid var(--border-color);
			vertical-align: top;
		}

		.checks th:last-child,
		.checks td:last-child {
			padding-inline-start: 16px;
			text-align: end;
			white-space: nowrap;
		}

		.check-name {
			color: var(--text-primary);
			font-weight: var(--font-weight-medium);
		}

		.check-solution {
			margin-top: 4px;
			color: var(--text-secondary);
			font-size: 0.85rem;
		}

		.check-result {
			font-weight: var(--font-weight-semibold);
		}

		.check-passed {
			color: var(--color-success-dark);
		}

		.check-recommended {
			color: var(--color-warning);
		}

		.btn-continue {
			display: block;
			margin-top: 8px;
			color: var(--text-secondary);
			font-size: 0.9rem;
		}

		.btn-continue:hover {
			color: var(--text-primary);
			text-decoration: underline;
		}

		.check-failed {
			color: var(--color-danger);
		}

		/* Label of the password with the button to generate one */
		.label-row {
			display: flex;
			align-items: baseline;
			justify-content: space-between;
		}

		.btn-generate {
			padding: 0;
			border: 0;
			background: transparent;
			color: #0078D4;
			font-size: 0.85rem;
			font-weight: var(--font-weight-medium);
		}

		.btn-generate:hover {
			color: #005A9E;
			text-decoration: underline;
		}

		/* Input icons, physical padding from the page direction */
		.input-icon-wrapper {
			position: relative;
		}

		.input-icon-wrapper .form-control {
			padding-left: 38px;
			padding-right: 14px;
		}

		[dir="rtl"] .input-icon-wrapper .form-control {
			padding-left: 14px;
			padding-right: 38px;
		}

		.input-icon-wrapper .form-control.has-password-toggle {
			padding-right: 44px;
		}

		[dir="rtl"] .input-icon-wrapper .form-control.has-password-toggle {
			padding-left: 44px;
		}

		.input-icon-wrapper .form-control::-ms-reveal {
			display: none;
		}

		.input-icon-wrapper .input-icon {
			position: absolute;
			inset-inline-start: 14px;
			top: 50%;
			transform: translateY(-50%);
			color: var(--text-muted);
			pointer-events: none;
		}

		.input-icon-wrapper .form-control:focus + .input-icon,
		.input-icon-wrapper .form-control:not(:disabled):not(:placeholder-shown) + .input-icon {
			color: #0078D4;
		}

		.input-icon-wrapper .password-toggle {
			position: absolute;
			top: 0;
			inset-inline-end: 0;
			bottom: 0;
			width: 44px;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 0;
			border: 0;
			background: transparent;
			color: var(--text-muted);
			cursor: pointer;
		}

		.input-icon-wrapper .password-toggle:hover,
		.input-icon-wrapper .password-toggle:focus-visible {
			color: var(--text-primary);
		}

		.input-icon-wrapper .password-toggle:focus-visible,
		.btn-generate:focus-visible {
			outline: 2px solid var(--color-secondary);
			outline-offset: -4px;
			border-radius: var(--radius-sm);
		}

		.btn-generate:focus-visible {
			outline-offset: 2px;
		}

		@media (prefers-reduced-motion: reduce) {
			.login-card {
				animation: none;
			}

			.login-card .form-control,
			.login-card .form-select,
			.login-card .btn-login {
				transition: none;
			}
		}
	</style>
</head>

<?php
}

// Install Bludit
function install($adminPassword, $timezone)
{
	global $L;

	if (!date_default_timezone_set($timezone)) {
		date_default_timezone_set('UTC');
	}

	$currentDate = Date::current(DB_DATE_FORMAT);

	// ============================================================================
	// Create directories
	// ============================================================================

	// Directories for initial pages
	$pagesToInstall = array('example-page-1-slug', 'example-page-2-slug', 'example-page-3-slug', 'example-page-4-slug');
	foreach ($pagesToInstall as $page) {
		if (!mkdir(PATH_PAGES . $L->get($page), DIR_PERMISSIONS, true)) {
			$errorText = 'Error when trying to created the directory=>' . PATH_PAGES . $L->get($page);
			error_log('[ERROR] ' . $errorText, 0);
		}
	}

	// Directories for initial plugins
	$pluginsToInstall = array(
		'tinymce',
		'about',
		'visits-stats',
		'categories',
		'tags',
		'robots',
		'canonical',
		'opengraph',
		'json-ld',
		'twitter-cards',
		'sitemap',
		'rss',
		'search',
		'version',
		'mcp'
	);
	foreach ($pluginsToInstall as $plugin) {
		if (!mkdir(PATH_PLUGINS_DATABASES . $plugin, DIR_PERMISSIONS, true)) {
			$errorText = 'Error when trying to created the directory=>' . PATH_PLUGINS_DATABASES . $plugin;
			error_log('[ERROR] ' . $errorText, 0);
		}
	}

	// Directories for upload files
	if (!mkdir(PATH_UPLOADS_PROFILES, DIR_PERMISSIONS, true)) {
		$errorText = 'Error when trying to created the directory=>' . PATH_UPLOADS_PROFILES;
		error_log('[ERROR] ' . $errorText, 0);
	}

	if (!mkdir(PATH_UPLOADS_THUMBNAILS, DIR_PERMISSIONS, true)) {
		$errorText = 'Error when trying to created the directory=>' . PATH_UPLOADS_THUMBNAILS;
		error_log('[ERROR] ' . $errorText, 0);
	}

	if (!mkdir(PATH_TMP, DIR_PERMISSIONS, true)) {
		$errorText = 'Error when trying to created the directory=>' . PATH_TMP;
		error_log('[ERROR] ' . $errorText, 0);
	}

	if (!mkdir(PATH_WORKSPACES, DIR_PERMISSIONS, true)) {
		$errorText = 'Error when trying to created the directory=>' . PATH_WORKSPACES;
		error_log('[ERROR] ' . $errorText, 0);
	}

	if (!mkdir(PATH_UPLOADS_PAGES, DIR_PERMISSIONS, true)) {
		$errorText = 'Error when trying to created the directory=>' . PATH_UPLOADS_PAGES;
		error_log('[ERROR] ' . $errorText, 0);
	}

	// ============================================================================
	// Create files
	// ============================================================================

	$dataHead = "<?php defined('BLUDIT') or die('Bludit CMS.'); ?>" . PHP_EOL;

	// Default categories and tags of the example content. The category names
	// are translated but the keys are kept in English so the URLs are the same
	// in every language. The tag keys are generated from the translated names,
	// the same as Pages::generateTags(), because the edit form sends the tag
	// names and the keys are generated again when a page is saved.
	$defaultCategories = array(
		'general' => $L->get('general'),
		'news' => $L->get('news'),
		'tutorials' => $L->get('tutorials')
	);
	$defaultTags = array();
	foreach (array('bludit' => 'Bludit', 'tips' => $L->get('tips'), 'welcome' => $L->get('welcome')) as $id => $name) {
		// Non-latin names, eg Japanese, generate an empty key, use the English one
		$key = Text::cleanUrl($name);
		$defaultTags[$id] = array('key' => (empty($key) ? $id : $key), 'name' => Sanitize::html($name));
	}

	// Category and tags of each example page
	$pageCategories = array(
		'example-page-1-slug' => 'tutorials',
		'example-page-2-slug' => 'tutorials',
		'example-page-3-slug' => 'news',
		'example-page-4-slug' => 'general'
	);
	$pageTags = array(
		'example-page-1-slug' => array('welcome'),
		'example-page-2-slug' => array('welcome', 'tips'),
		'example-page-3-slug' => array('bludit'),
		'example-page-4-slug' => array()
	);

	// Index of categories and tags, the lists are filled with the page keys
	$categoriesData = array();
	foreach ($defaultCategories as $key => $name) {
		$categoriesData[$key] = array('name' => $name, 'description' => '', 'template' => '', 'list' => array());
	}
	$tagsData = array();
	foreach ($defaultTags as $tag) {
		$tagsData[$tag['key']] = array('name' => $tag['name'], 'list' => array());
	}

	$data = array();
	$nextDate = $currentDate;
	foreach ($pagesToInstall as $page) {

		$slug = $page;
		$title = Text::replace('slug', 'title', $slug);
		$content = Text::replace('slug', 'content', $slug);
		$nextDate = Date::offset($nextDate, DB_DATE_FORMAT, '-1 minute');
		$pageKey = $L->get($slug);

		$tags = array();
		foreach ($pageTags[$slug] as $id) {
			$tags[$defaultTags[$id]['key']] = $defaultTags[$id]['name'];
		}

		$data[$pageKey] = array(
			'title' => $L->get($title),
			'description' => '',
			'username' => 'admin',
			'tags' => $tags,
			'type' => (($slug == 'example-page-4-slug') ? 'static' : 'published'),
			'date' => $nextDate,
			'dateModified' => '',
			'allowComments' => true,
			'position' => 1,
			'coverImage' => '',
			'md5file' => '',
			'category' => $pageCategories[$slug],
			'uuid' => md5(uniqid()),
			'parent' => '',
			'template' => '',
			'noindex' => false,
			'nofollow' => false,
			'noarchive' => false,
			'custom' => array()
		);

		// Add the page to the index of its category and tags
		$categoriesData[$pageCategories[$slug]]['list'][] = $pageKey;
		foreach ($tags as $tagKey => $tagName) {
			$tagsData[$tagKey]['list'][] = $pageKey;
		}

		file_put_contents(PATH_PAGES . $pageKey . DS . FILENAME, Text::replace('./admin', HTML_PATH_ROOT . 'admin', $L->get($content)), LOCK_EX);
	}
	file_put_contents(PATH_DATABASES . 'pages.php', $dataHead . json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);

	// File site.php

	// If Bludit is not installed inside a folder, the URL doesn't need finish with /
	// Example (root): https://domain.com
	// Example (inside a folder): https://domain.com/folder/
	if (HTML_PATH_ROOT == '/') {
		$siteUrl = PROTOCOL . DOMAIN;
	} else {
		$siteUrl = PROTOCOL . DOMAIN . HTML_PATH_ROOT;
	}
	// The sender email needs to be a valid address, the domain can include the port
	$emailDomain = preg_replace('/:\d+$/', '', DOMAIN);

	$data = array(
		'title' => 'BLUDIT',
		'slogan' => $L->get('welcome-to-bludit'),
		'description' => $L->get('congratulations-you-have-successfully-installed-your-bludit'),
		'footer' => 'Copyright © ' . Date::current('Y'),
		'itemsPerPage' => 6,
		'language' => $L->currentLanguage(),
		'locale' => $L->locale(),
		'timezone' => $timezone,
		'theme' => 'flavor',
		'adminTheme' => 'booty',
		'adminColorMode' => 'system',
		'homepage' => '',
		'pageNotFound' => '',
		'uriPage' => '/',
		'uriTag' => '/tag/',
		'uriCategory' => '/category/',
		'uriBlog' => '',
		'url' => $siteUrl,
		'emailFrom' => 'no-reply@' . $emailDomain,
		'dateFormat' => 'F j, Y',
		'timeFormat' => 'g:i a',
		'twitter' => 'https://twitter.com/bludit',
		'facebook' => 'https://www.facebook.com/bluditcms',
		'codepen' => '',
		'instagram' => '',
		'github' => 'https://github.com/bludit',
		'gitlab' => '',
		'linkedin' => '',
		'xing' => '',
		'telegram' => '',
		'mastodon' => '',
		'dribbble' => '',
		'vk' => '',
		'youtube' => '',
		'bluesky' => '',
		'orderBy' => 'date',
		'defaultContentStatus' => 'published',
		'extremeFriendly' => true,
		'autosaveInterval' => 2,
		'titleFormatHomepage' => '{{site-slogan}} | {{site-title}}',
		'titleFormatPages' => '{{page-title}} | {{site-title}}',
		'titleFormatCategory' => '{{category-name}} | {{site-title}}',
		'titleFormatTag' => '{{tag-name}} | {{site-title}}',
		'imageRestrict' => true,
		'imageRelativeToAbsolute' => false,
		'previewKey' => Text::generateToken(),
		'thumbnailEnable' => true,
		'thumbnailWidth' => 400,
		'thumbnailHeight' => 400,
		'thumbnailQuality' => 100,
		'logo' => '',
		'markdownParser' => true,
		'customFields' => '{}'
	);
	file_put_contents(PATH_DATABASES . 'site.php', $dataHead . json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);

	// File users.php
	$salt = uniqid();
	$passwordHash = sha1($adminPassword . $salt);
	$tokenAuth = md5(uniqid() . time() . DOMAIN);

	$data = array(
		'admin' => array(
			'nickname' => 'Admin',
			'firstName' => $L->get('Administrator'),
			'lastName' => '',
			'description' => '',
			'role' => 'admin',
			'password' => $passwordHash,
			'salt' => $salt,
			'email' => '',
			'registered' => $currentDate,
			'tokenRemember' => '',
			'tokenAuth' => $tokenAuth,
			'tokenAuthTTL' => '2009-03-15 14:00',
			'twitter' => '',
			'facebook' => '',
			'instagram' => '',
			'codepen' => '',
			'linkedin' => '',
			'xing' => '',
			'telegram' => '',
			'github' => '',
			'gitlab' => '',
			'mastodon' => '',
			'vk' => '',
			'youtube' => '',
			'bluesky' => ''
		)
	);
	file_put_contents(PATH_DATABASES . 'users.php', $dataHead . json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);

	// File syslog.php
	$data = array(
		array(
			'date' => $currentDate,
			'dictionaryKey' => 'welcome-to-bludit',
			'notes' => '',
			'idExecution' => uniqid(),
			'method' => 'POST',
			'username' => 'admin'
		)
	);
	file_put_contents(PATH_DATABASES . 'syslog.php', $dataHead . json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);

	// File security.php
	$data = array(
		'minutesBlocked' => 5,
		'numberFailuresAllowed' => 10,
		'blackList' => array()
	);
	file_put_contents(PATH_DATABASES . 'security.php', $dataHead . json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);

	// File categories.php
	ksort($categoriesData);
	file_put_contents(PATH_DATABASES . 'categories.php', $dataHead . json_encode($categoriesData, JSON_PRETTY_PRINT), LOCK_EX);

	// File tags.php
	ksort($tagsData);
	file_put_contents(PATH_DATABASES . 'tags.php', $dataHead . json_encode($tagsData, JSON_PRETTY_PRINT), LOCK_EX);

	// File plugins/about/db.php
	file_put_contents(
		PATH_PLUGINS_DATABASES . 'about' . DS . 'db.php',
		$dataHead . json_encode(
			array(
				'position' => 1,
				'label' => $L->get('About'),
				'text' => $L->get('this-is-a-brief-description-of-yourself-our-your-site')
			),
			JSON_PRETTY_PRINT
		),
		LOCK_EX
	);

	// File plugins/visits-stats/db.php
	file_put_contents(
		PATH_PLUGINS_DATABASES . 'visits-stats' . DS . 'db.php',
		$dataHead . json_encode(
			array(
				'numberOfDays' => 7,
				'label' => $L->get('Visits'),
				'excludeAdmins' => false,
				'position' => 1
			),
			JSON_PRETTY_PRINT
		),
		LOCK_EX
	);
	mkdir(PATH_WORKSPACES . 'visits-stats', DIR_PERMISSIONS, true);

	// File plugins/categories/db.php
	file_put_contents(
		PATH_PLUGINS_DATABASES . 'categories' . DS . 'db.php',
		$dataHead . json_encode(
			array(
				'position' => 2,
				'label' => $L->get('categories'),
				'hideCero' => true
			),
			JSON_PRETTY_PRINT
		),
		LOCK_EX
	);

	// File plugins/tags/db.php
	file_put_contents(
		PATH_PLUGINS_DATABASES . 'tags' . DS . 'db.php',
		$dataHead . json_encode(
			array(
				'position' => 3,
				'label' => $L->get('tags'),
				'tagCloud' => true
			),
			JSON_PRETTY_PRINT
		),
		LOCK_EX
	);

	// File plugins/tinymce/db.php
	file_put_contents(
		PATH_PLUGINS_DATABASES . 'tinymce' . DS . 'db.php',
		$dataHead . json_encode(
			array(
				'position' => 1,
				'toolbar1' => 'blocks bold italic forecolor backcolor removeformat | bullist numlist table | blockquote alignleft aligncenter alignright | link pagebreak image media codesample code | fullscreen wordcount',
				'toolbar2' => '',
				'contextmenu' => 'link image table',
				'plugins' => 'code autolink image link pagebreak advlist lists table fullscreen media searchreplace wordcount emoticons charmap codesample',
				'codesampleLanguages' => 'HTML/XML markup|JavaScript javascript|CSS css|PHP php|Ruby ruby|Python python|Java java|C c|C# csharp|C++ cpp'
			),
			JSON_PRETTY_PRINT
		),
		LOCK_EX
	);

	// File plugins/canonical/db.php
	file_put_contents(
		PATH_PLUGINS_DATABASES . 'canonical' . DS . 'db.php',
		$dataHead . json_encode(
			array(
				'position' => 1
			),
			JSON_PRETTY_PRINT
		),
		LOCK_EX
	);

	// File plugins/robots/db.php
	file_put_contents(
		PATH_PLUGINS_DATABASES . 'robots' . DS . 'db.php',
		$dataHead . json_encode(
			array(
				'position' => 1,
				'robotstxt' => 'User-agent: *' . PHP_EOL . 'Allow: /',
				'blockAITraining' => false,
				'blockAISearch' => false,
				'llmstxt' => false
			),
			JSON_PRETTY_PRINT
		),
		LOCK_EX
	);

	// Plugins that work with their default values, the databases are created
	// with the defaults of the plugin so a fresh install doesn't depend on the
	// fallback values of the code
	$pluginsWithDefaults = array(
		'opengraph' => array(
			'defaultImage' => '',
			'fbAppId' => ''
		),
		'json-ld' => array(),
		'twitter-cards' => array(
			'defaultImage' => '',
			'twitterSite' => '',
			'cardType' => 'summary_large_image'
		),
		'sitemap' => array(),
		'mcp' => array(),
		'rss' => array(
			'numberOfItems' => 5
		),
		'search' => array(
			'label' => $L->get('Search'),
			'minChars' => 3,
			'wordsToCachePerPage' => 800,
			'showButtonSearch' => false,
			'highlightResults' => true,
			'showResultCount' => true,
			'searchInTags' => true,
			'searchInCategories' => true
		)
	);
	foreach ($pluginsWithDefaults as $plugin => $defaults) {
		$data = array_merge(array('position' => 1), $defaults);
		file_put_contents(
			PATH_PLUGINS_DATABASES . $plugin . DS . 'db.php',
			$dataHead . json_encode($data, JSON_PRETTY_PRINT),
			LOCK_EX
		);
		mkdir(PATH_WORKSPACES . $plugin, DIR_PERMISSIONS, true);
	}

	// File plugins/version/db.php
	file_put_contents(
		PATH_PLUGINS_DATABASES . 'version' . DS . 'db.php',
		$dataHead . json_encode(
			array(
				'showCurrentVersion' => true,
				'newVersionAlert' => true
			),
			JSON_PRETTY_PRINT
		),
		LOCK_EX
	);

	return true;
}

function redirect($url)
{
	if (!headers_sent()) {
		header("Location:" . $url, TRUE, 302);
		exit;
	}

	exit('<meta http-equiv="refresh" content="0; url=' . $url . '">');
}

// ============================================================================
// MAIN
// ============================================================================

// When Bludit is already installed only a message is shown, nothing is installed or checked
$alreadyInstalled = alreadyInstalled();

if ($alreadyInstalled) {
	error_log('[ERROR] Bludit is already installed ;)', 0);
}
// Install a demo, just call the install.php?demo=true
elseif (isset($_GET['demo'])) {
	install('demo123', 'UTC');
	redirect(HTML_PATH_ROOT);
}
// Install by POST method
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
	if (Text::length($_POST['password']) < 6) {
		$errorText = $L->g('password-must-be-at-least-6-characters-long');
		error_log('[ERROR] ' . $errorText, 0);
	} else {
		install($_POST['password'], $_POST['timezone']);
		redirect(HTML_PATH_ROOT);
	}
}

showHead($L->get('Bludit Installer'), $L->currentLanguageShortVersion(), $L->direction());
?>
<body class="login">
	<div class="login-container">
		<div class="login-card">
			<div class="login-logo">
				<div class="logo-icon">
					<img src="bl-kernel/img/logo.svg" alt="">
				</div>
				<h1><?php echo $L->get('Bludit Installer') ?></h1>
				<?php if ($alreadyInstalled) : ?>
					<p><?php echo $L->get('Bludit is already installed') ?> ;)</p>
				<?php elseif (isset($_GET['language'])) : ?>
					<p><?php echo $L->get('choose-a-password-for-the-user-admin') ?></p>
				<?php endif ?>
			</div>

			<?php
			if ($alreadyInstalled) {
			?>
				<a class="btn btn-login" href="<?php echo HTML_PATH_ROOT ?>admin/">
					<span><?php $L->p('Go to the admin panel') ?></span>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M5 12h14"></path>
						<path d="M12 5l7 7-7 7"></path>
					</svg>
				</a>
			<?php
			} elseif (isset($_GET['language'])) {
			?>
				<?php if (!empty($errorText)) : ?>
					<div class="login-alert" role="alert"><?php echo $errorText ?></div>
				<?php endif ?>

				<form id="jsformInstaller" method="post" action="" autocomplete="off">
					<input type="hidden" name="timezone" id="jstimezone" value="UTC">

					<div class="form-group">
						<label for="jsusername"><?php $L->p('Username') ?></label>
						<div class="input-icon-wrapper">
							<input type="text" dir="auto" value="admin" class="form-control" id="jsusername" name="username" disabled>
							<span class="input-icon">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
									<circle cx="12" cy="7" r="4"></circle>
								</svg>
							</span>
						</div>
					</div>

					<div class="form-group">
						<div class="label-row">
							<label for="jspassword"><?php $L->p('Password') ?></label>
							<button type="button" class="btn-generate" id="jsgeneratePassword" title="Generate secure password">Generate</button>
						</div>
						<div class="input-icon-wrapper">
							<input type="password" class="form-control has-password-toggle" id="jspassword" name="password" placeholder=" " autocomplete="new-password" autofocus required>
							<span class="input-icon">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
									<path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
								</svg>
							</span>
							<button type="button" class="password-toggle" id="jspasswordToggle" aria-controls="jspassword" aria-pressed="false" aria-label="<?php $L->p('Show password') ?>" title="<?php $L->p('Show password') ?>">
								<svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
									<circle cx="12" cy="12" r="3"></circle>
								</svg>
								<svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
									<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
									<path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
									<path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
									<line x1="2" y1="2" x2="22" y2="22"></line>
								</svg>
							</button>
						</div>
					</div>

					<button type="submit" class="btn btn-login" name="install">
						<span><?php $L->p('Install') ?></span>
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M5 12h14"></path>
							<path d="M12 5l7 7-7 7"></path>
						</svg>
					</button>
				</form>
			<?php
			} else {
			?>
				<form id="jsformLanguage" method="get" action="" autocomplete="off">
					<div class="form-group">
						<label for="jslanguage"><?php echo $L->get('Choose your language') ?></label>
						<select id="jslanguage" name="language" class="form-select">
							<?php
							$htmlOptions = getLanguageList();
							foreach ($htmlOptions as $fname => $native) {
								echo '<option value="' . $fname . '"' . (($finalLanguage === $fname) ? ' selected="selected"' : '') . '>' . $native . '</option>';
							}
							?>
						</select>
					</div>

					<button type="submit" class="btn btn-login">
						<span><?php $L->p('Next') ?></span>
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M5 12h14"></path>
							<path d="M12 5l7 7-7 7"></path>
						</svg>
					</button>
				</form>
			<?php
			}
			?>
		</div>
	</div>

	<script>
		$(document).ready(function() {
			// Timezone
			var timezone = jstz.determine();
			$("#jstimezone").val(timezone.name());

			// Show/hide password
			var labels = {
				show: <?php echo json_encode($L->g('Show password')) ?>,
				hide: <?php echo json_encode($L->g('Hide password')) ?>
			};

			function showPassword(show) {
				var label = show ? labels.hide : labels.show;
				$("#jspassword").attr("type", show ? "text" : "password");
				$("#jspasswordToggle").attr({
					"aria-pressed": show ? "true" : "false",
					"aria-label": label,
					"title": label
				});
				// SVG elements have no "hidden" property, toggle the attribute
				$("#jspasswordToggle .icon-eye").attr("hidden", show ? "" : null);
				$("#jspasswordToggle .icon-eye-off").attr("hidden", show ? null : "");
			}

			// Keep the focus (and the phone keyboard) on the password field
			$("#jspasswordToggle").on("mousedown", function(event) {
				event.preventDefault();
			});

			$("#jspasswordToggle").on("click", function() {
				showPassword($("#jspassword").attr("type") === "password");
			});

			// Generate password
			$("#jsgeneratePassword").on("click", function() {
				var length = 16;
				var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=";
				var password = "";
				var crypto = window.crypto || window.msCrypto;

				if (crypto && crypto.getRandomValues) {
					var values = new Uint32Array(length);
					crypto.getRandomValues(values);
					for (var i = 0; i < length; i++) {
						password += charset[values[i] % charset.length];
					}
				} else {
					// Fallback for older browsers
					for (var i = 0; i < length; i++) {
						password += charset.charAt(Math.floor(Math.random() * charset.length));
					}
				}

				$("#jspassword").val(password);
				showPassword(true);
			});
		});
	</script>

</body>

</html>
