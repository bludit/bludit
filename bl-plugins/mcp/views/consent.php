<?php defined('BLUDIT') or die('Bludit CMS.');

// Authorization page of the AI apps, the same look as the login of the admin panel
// Variables: $site, $L, and when the request is valid $client, $params, $username,
// $role, $redirectHost, $tokenCSRF and $error

$h = function ($text) {
	return Sanitize::html($text);
};
$invalidRequest = isset($invalidRequest) && $invalidRequest;
?>
<!DOCTYPE html>
<html lang="<?php echo $h(str_replace('_', '-', $L->currentLanguage())) ?>" dir="<?php echo $L->direction() ?>" data-bs-theme="<?php echo $site->adminColorMode() === 'dark' ? 'dark' : 'light' ?>">
<head>
	<title><?php echo $h($site->title()) ?> - <?php echo $h($L->get('allow-access')) ?></title>
	<meta charset="<?php echo CHARSET ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex,nofollow">
	<link rel="shortcut icon" type="image/x-icon" href="<?php echo HTML_PATH_CORE_IMG . 'favicon.png?version=' . BLUDIT_VERSION ?>">
	<?php
	echo Theme::css('bootstrap5.min.css', DOMAIN_CORE_CSS);
	echo Theme::css(array('bludit.css', 'bludit.bootstrap.css'), DOMAIN_ADMIN_THEME_CSS);
	?>
	<style>
		body {
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			background: var(--bg-login-page);
			padding: 20px;
		}
		.consent-card {
			width: 100%;
			max-width: 440px;
			background: var(--bg-card);
			border-radius: var(--radius-md, 8px);
			box-shadow: 0 20px 50px rgba(15, 23, 42, 0.35);
			padding: 32px;
		}
		.consent-logo {
			text-align: center;
			margin-bottom: 20px;
		}
		.consent-logo img {
			width: 44px;
			height: 44px;
		}
		.consent-card h1 {
			font-size: 1.25rem;
			text-align: center;
			margin-bottom: 20px;
		}
		.consent-card .permissions {
			background: var(--bg-main);
			border-radius: var(--radius-sm, 4px);
			padding: 12px 16px;
			margin: 12px 0 16px;
		}
		.consent-card .small {
			color: var(--text-muted);
		}
		.consent-buttons {
			display: flex;
			flex-direction: row-reverse;
			gap: 12px;
			margin-top: 20px;
		}
		.consent-buttons .btn {
			flex: 1;
		}
	</style>
</head>
<body>
	<div class="consent-card">
		<div class="consent-logo">
			<img src="<?php echo HTML_PATH_CORE_IMG . 'logo.svg' ?>" alt="">
		</div>

<?php if ($invalidRequest): ?>
		<h1><?php echo $h($L->get('authorization-error')) ?></h1>
		<p class="text-center"><?php echo $h($L->get('authorization-error-tip')) ?></p>
<?php else: ?>
		<h1><?php echo $h($L->get('allow-access')) ?></h1>

		<p><?php echo str_replace(array('{app}', '{site}'), array($h($client['name']), $h($site->title())), $L->get('wants-to-access')) ?></p>

		<p class="mb-0"><?php echo $h($L->get('it-will-be-able-to')) ?></p>
		<div class="permissions">
		<?php
		if ($username === '') {
			echo $h($L->get('log-in-to-continue'));
		} elseif (in_array($role, array('admin', 'editor', 'author'), true)) {
			echo $h($L->get('role-' . $role));
		} else {
			echo $h($L->g('You do not have sufficient permissions'));
		}
		?>
		</div>

		<p class="small"><?php echo str_replace('{host}', $h($redirectHost), $L->get('redirect-notice')) ?></p>

		<?php if ($error !== ''): ?>
		<div class="alert alert-danger" role="alert"><?php echo $h($error) ?></div>
		<?php endif; ?>

		<form method="post" action="<?php echo DOMAIN_BASE . 'oauth/authorize' ?>">
			<input type="hidden" name="tokenCSRF" value="<?php echo $h($tokenCSRF) ?>">
			<?php foreach ($params as $key => $value): ?>
			<input type="hidden" name="<?php echo $h($key) ?>" value="<?php echo $h($value) ?>">
			<?php endforeach; ?>

			<?php if ($username === ''): ?>
			<div class="mb-3">
				<label class="form-label" for="jsusername"><?php echo $h($L->g('Username')) ?></label>
				<input type="text" class="form-control" id="jsusername" name="username" autocomplete="username" autocapitalize="none" spellcheck="false" autofocus required>
			</div>
			<div class="mb-3">
				<label class="form-label" for="jspassword"><?php echo $h($L->g('Password')) ?></label>
				<input type="password" class="form-control" id="jspassword" name="password" autocomplete="current-password" required>
			</div>
			<?php else: ?>
			<p><?php echo str_replace('{user}', $h($username), $L->get('logged-in-as')) ?></p>
			<?php endif; ?>

			<div class="consent-buttons">
				<!-- Allow goes first, Enter on the password field submits the first button -->
				<button type="submit" name="allow" value="1" class="btn btn-primary"><?php echo $h($L->get('allow')) ?></button>
				<button type="submit" name="deny" value="1" class="btn btn-outline-secondary" formnovalidate><?php echo $h($L->get('deny')) ?></button>
			</div>
		</form>

		<p class="small mt-3 mb-0"><?php echo $h($L->get('revoke-anytime')) ?></p>
<?php endif; ?>
	</div>
</body>
</html>
