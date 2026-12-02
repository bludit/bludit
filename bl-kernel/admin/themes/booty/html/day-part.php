<?php
// Part of the day from the browser clock, the server timezone can be different from the user.
// Runs in <head> so the background is chosen before the first paint.
// Sets on <html>:
//   data-day-part="morning|afternoon|evening|night"
//   --day-part-image  the photo
//   --day-part-color  the average color of the photo, shown while the photo loads
//   class "day-part-loaded" when the photo is ready, the CSS fades the photo in
?>
<script>
(function () {
	var colors = {
		morning: '#BC9A83',
		afternoon: '#507089',
		evening: '#C1711A',
		night: '#4B4846'
	};
	var hours = new Date().getHours();
	var part = 'night';
	if (hours >= 6 && hours < 12) {
		part = 'morning';
	} else if (hours >= 12 && hours < 18) {
		part = 'afternoon';
	} else if (hours >= 18 && hours < 22) {
		part = 'evening';
	}
	var url = '<?php echo HTML_PATH_CORE_IMG . 'backgrounds/' ?>' + part + '.webp?version=<?php echo BLUDIT_VERSION ?>';
	var root = document.documentElement;
	root.setAttribute('data-day-part', part);
	root.style.setProperty('--day-part-image', 'url("' + url + '")');
	root.style.setProperty('--day-part-color', colors[part]);

	// Start the download now, before the CSS and the body
	var image = new Image();
	image.fetchPriority = 'high';
	image.onload = function () {
		root.classList.add('day-part-loaded');
	};
	image.src = url;
	// From the cache the photo is ready at once, show it without the fade
	if (image.complete) {
		root.classList.add('day-part-loaded', 'day-part-cached');
	}
})();
</script>
