<!DOCTYPE html>
<html lang="<?php echo Theme::lang() ?>" dir="<?php echo Theme::direction() ?>">
<head>
<?php include(THEME_DIR_PHP.'head.php'); ?>
</head>
<body class="bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 antialiased">

	<?php
		// The search header goes inside the layout
		$searchHeader = pluginActivated('pluginSearch') ? getPlugin('pluginSearch')->takeHeader() : '';
		Theme::plugins('siteBodyBegin');
	?>

	<?php include(THEME_DIR_PHP.'navbar.php'); ?>

	<main class="max-w-2xl mx-auto px-4 py-8">
		<?php
			echo $searchHeader;

			if ($url->notFound()) {
				include(THEME_DIR_PHP.'404.php');
			} elseif ($WHERE_AM_I === 'page') {
				include(THEME_DIR_PHP.'page.php');
			} else {
				include(THEME_DIR_PHP.'home.php');
			}
		?>
	</main>

	<?php include(THEME_DIR_PHP.'footer.php'); ?>

	<?php Theme::plugins('siteBodyEnd'); ?>

</body>
</html>
