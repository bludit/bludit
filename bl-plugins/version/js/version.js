// Shows the New badge of the sidebar when a new version of Bludit is available.
// The Version page checks it on the server with the signed core.json, so the
// page is requested in the background, once per session of the browser.
(function() {
	var badges = document.querySelectorAll(".jsnewVersionBadge");
	if (badges.length === 0) {
		return;
	}

	function show() {
		badges.forEach(function(badge) {
			badge.style.display = "";
		});
	}

	var available = sessionStorage.getItem("bluditNewVersion");
	if (available !== null) {
		if (available === "1") {
			show();
		}
		return;
	}

	fetch(HTML_PATH_ADMIN_ROOT + "version", { credentials: "same-origin" })
		.then(function(response) {
			return response.text();
		})
		.then(function(html) {
			var isAvailable = html.indexOf('id="jsnewVersionAvailable"') !== -1;
			sessionStorage.setItem("bluditNewVersion", isAvailable ? "1" : "0");
			if (isAvailable) {
				show();
			}
		});
})();
