// Shows the New badge of the sidebar when a new version of Bludit is available.
// The Version page checks it on the server with the signed core.json, so the
// page is requested in the background, once per session of the browser and
// version of Bludit installed.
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

	var cacheKey = "bluditNewVersion-" + BLUDIT_VERSION;
	var available = sessionStorage.getItem(cacheKey);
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
			// Without the updates section it's not the Version page, for example
			// the login when the session expired, it's checked again on the next page
			var page = new DOMParser().parseFromString(html, "text/html");
			var updates = page.getElementById("jsbluditUpdates");
			if (updates === null) {
				return;
			}
			sessionStorage.setItem(cacheKey, updates.dataset.available);
			if (updates.dataset.available === "1") {
				show();
			}
		})
		.catch(function() {});
})();
