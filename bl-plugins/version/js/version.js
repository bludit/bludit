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
			// Redirected to the login when the session expired, try on the next page
			if (!response.ok || !response.url.endsWith("/version")) {
				throw new Error("The Version page is not available");
			}
			return response.text();
		})
		.then(function(html) {
			// Parsed, the scripts of the page don't run and are not searched
			var page = new DOMParser().parseFromString(html, "text/html");
			var isAvailable = page.getElementById("jsnewVersionAvailable") !== null;
			sessionStorage.setItem(cacheKey, isAvailable ? "1" : "0");
			if (isAvailable) {
				show();
			}
		})
		.catch(function() {});
})();
