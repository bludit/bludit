<?php defined('BLUDIT') or die('Bludit CMS.'); ?>

<?php echo Bootstrap::formOpen(array('id'=>'jsform', 'class'=>'tab-content')); ?>

<div class="form-header">
	<div class="form-header-actions">
		<button type="button" class="btn btn-primary btn-sm jsbuttonSave" name="save"><?php $L->p('Save') ?></button>
		<a class="btn btn-secondary btn-sm" href="<?php echo HTML_PATH_ADMIN_ROOT.'plugins' ?>" role="button"><?php $L->p('Cancel') ?></a>
	</div>
	<?php echo Bootstrap::pageTitle(array('title'=>$L->g('Plugins position'), 'icon'=>'puzzle-piece')); ?>
</div>

<?php
	echo Bootstrap::link(array(
		'title' => $L->g('Plugins'),
		'href' => HTML_PATH_ADMIN_ROOT . 'plugins',
		'icon' => 'arrow-left'
	));
?>

<p class="text-muted mt-3"><?php $L->p('Drag and Drop to sort the plugins') ?></p>

<?php
	// Token CSRF
	echo Bootstrap::formInputHidden(array(
		'name'=>'tokenCSRF',
		'value'=>$security->getTokenCSRF()
	));

	echo Bootstrap::formInputHidden(array(
		'name'=>'plugin-list',
		'value'=>''
	));

	echo '<div class="table-card">';
	echo '<ul class="list-group list-group-flush list-group-sortable">';
	foreach ($plugins['siteSidebar'] as $Plugin) {
		echo '<li class="list-group-item" data-plugin="'.$Plugin->className().'"><span class="fa fa-arrows-v"></span> '.$Plugin->name().'</li>';
	}
	echo '</ul>';
	echo '</div>';
?>

<?php echo Bootstrap::formClose(); ?>

<script>
$(document).ready(function() {
	$('.list-group-sortable').sortable({
		placeholderClass: 'list-group-item'
	});

	$(".jsbuttonSave").on("click", function() {
		var tmp = [];
		$("li.list-group-item").each(function() {
			tmp.push( $(this).attr("data-plugin") );
		});
		$("#jsplugin-list").attr("value", tmp.join(",") );
		$("#jsform").submit();
	});
});
</script>