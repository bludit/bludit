<?php defined('BLUDIT') or die('Bludit CMS.'); ?>

<script>
	// Writing tools shared by the new and edit content pages: focus mode,
	// word count, reading time and the autosave status under the editor
	$(document).ready(function() {

		// Settings panel: on large screens the writing column makes room for it
		var settingsPanel = document.getElementById("jssettingsPanel");
		if (settingsPanel) {
			settingsPanel.addEventListener("show.bs.offcanvas", function() {
				document.documentElement.classList.add("settings-open");
				$("#jssettingsToggle").attr("aria-expanded", "true");
			});
			settingsPanel.addEventListener("hide.bs.offcanvas", function() {
				document.documentElement.classList.remove("settings-open");
				$("#jssettingsToggle").attr("aria-expanded", "false");
			});

			// Links to a section, like the URL in the top bar, open the panel on that section
			$("[data-settings-section]").on("click", function(e) {
				e.preventDefault();
				var section = document.getElementById($(this).data("settings-section"));
				var opener = this;
				// Opened by code, Bootstrap doesn't return the focus to the link on close
				settingsPanel.addEventListener("hidden.bs.offcanvas", function() { opener.focus(); }, { once: true });
				bootstrap.Offcanvas.getOrCreateInstance(settingsPanel).show();
				settingsPanel.querySelector(".offcanvas-body").scrollTop = section.offsetTop - 8;
			});
		}

		// Focus mode: hides the sidebar and the options, the preference is kept in the browser
		function setFocusMode(enabled) {
			document.documentElement.classList.toggle("writing-focus", enabled);
			if (enabled && settingsPanel) {
				bootstrap.Offcanvas.getOrCreateInstance(settingsPanel).hide();
			}
			$("#jsfocusMode").attr("aria-pressed", enabled ? "true" : "false")
				.find(".fa").toggleClass("fa-compress", enabled).toggleClass("fa-expand", !enabled);
			try {
				localStorage.setItem("bluditWritingFocus", enabled ? "1" : "0");
			} catch (error) {}
		}

		function toggleFocusMode() {
			setFocusMode(!document.documentElement.classList.contains("writing-focus"));
		}

		setFocusMode(document.documentElement.classList.contains("writing-focus"));
		$("#jsfocusMode").on("click", toggleFocusMode);

		// Ctrl+Shift+Alt+F or Cmd+Shift+Option+F, like WordPress. Ctrl+Shift+F is the TinyMCE fullscreen
		$(document).on("keydown", function(e) {
			if (!e.repeat && e.shiftKey && (e.ctrlKey || e.metaKey) && e.altKey && e.code == "KeyF") {
				e.preventDefault();
				toggleFocusMode();
			}
		});

		// TinyMCE writes inside an iframe, the keys do not reach the page
		if (window.tinymce) {
			var addFocusShortcut = function(editor) {
				editor.addShortcut("meta+shift+alt+f", "Focus mode", toggleFocusMode);
			};
			tinymce.get().forEach(addFocusShortcut);
			tinymce.on("AddEditor", function(e) {
				addFocusShortcut(e.editor);
			});
		}

		// Words and reading time, about 200 words per minute
		var textWord = <?php echo json_encode($L->g('word')) ?>;
		var textWords = <?php echo json_encode($L->g('words')) ?>;
		var textMinRead = <?php echo json_encode($L->g('min read')) ?>;
		var lastContent = null;

		function updateWordCount() {
			var content;
			try {
				content = editorGetContent();
			} catch (error) {
				return;
			}
			if (content === lastContent) {
				return;
			}
			lastContent = content;

			var text = content.replace(/<[^<>]*>/g, " ").replace(/&nbsp;/g, " ");
			var words = (text.match(/\S+/g) || []).length;
			var minutes = Math.max(1, Math.round(words / 200));
			$("#jswordCount").text(words == 0 ? "" : words + " " + (words == 1 ? textWord : textWords) + " · " + minutes + " " + textMinRead);
		}
		updateWordCount();
		setInterval(updateWordCount, 2000);

		// Called by the autosave, replaces the alert so the writer is not interrupted
		var textAutosaved = <?php echo json_encode($L->g('Draft autosaved at')) ?>;
		window.bluditAutosaved = function() {
			var time = new Date().toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
			$("#jsautosaveStatus").text(textAutosaved + " " + time);
		};
	});
</script>
