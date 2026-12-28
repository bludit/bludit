<script charset="utf-8">
	function showAlert(text) {
		console.log("[INFO] Function showAlert() called.");
		$("#alert").html(text);
		$("#alert").slideDown().delay(<?php echo ALERT_DISAPPEAR_IN*1000 ?>).slideUp();
	}

	<?php if (Alert::defined()): ?>
	setTimeout(function(){ showAlert(<?php echo json_encode(Alert::get(), JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?>) }, 500);
	<?php endif; ?>

	$(window).click(function() {
		$("#alert").hide();
	});
</script>

<div id="alert" class="alert <?php echo (Alert::status()==ALERT_STATUS_FAIL)?'alert-danger':'alert-success' ?>"></div>
