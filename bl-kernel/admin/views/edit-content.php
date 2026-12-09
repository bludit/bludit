<?php defined('BLUDIT') or die('Bludit CMS.'); ?>

<!-- Focus mode is applied before the page is shown, see html/writing.php -->
<script>try { if (localStorage.getItem("bluditWritingFocus") === "1") { document.documentElement.classList.add("writing-focus"); } } catch (error) {}</script>

<?php

// FORM START
echo Bootstrap::formOpen(array(
	'id' => 'jsform',
	'class' => 'writing-area d-flex flex-column h-100'
));

// Token CSRF
echo Bootstrap::formInputHidden(array(
	'name' => 'tokenCSRF',
	'value' => $security->getTokenCSRF()
));

// UUID
// The UUID is generated in the controller
echo Bootstrap::formInputHidden(array(
	'name' => 'uuid',
	'value' => $page->uuid()
));

// Type = published, draft, sticky, static
echo Bootstrap::formInputHidden(array(
	'name' => 'type',
	'value' => $page->type()
));

// Cover image
echo Bootstrap::formInputHidden(array(
	'name' => 'coverImage',
	'value' => $page->coverImage(false)
));

// Content
echo Bootstrap::formInputHidden(array(
	'name' => 'content',
	'value' => ''
));

// Current page key
echo Bootstrap::formInputHidden(array(
	'name' => 'key',
	'value' => $page->key()
));
?>

<!-- TOOLBAR -->
<?php
// The Save button saves the content with its current status, the dropdown offers the other one
$saveStatus = ($page->draft() ? 'draft' : 'publish');
$saveLabel = ($saveStatus == 'draft' ? $L->g('Save as draft') : $L->g('Save'));
$otherStatus = ($saveStatus == 'draft' ? 'publish' : 'draft');
$otherLabel = ($saveStatus == 'draft' ? $L->g('Publish') : $L->g('Save as draft'));

// Status of the content and when it was saved, shown in the top bar
$statusBadges = array(
	'published' => array('label' => $L->g('Published'), 'class' => 'status-published'),
	'sticky'    => array('label' => $L->g('Sticky'),    'class' => 'status-published'),
	'static'    => array('label' => $L->g('Static'),    'class' => 'status-static'),
	'draft'     => array('label' => $L->g('Draft'),     'class' => 'status-draft'),
	'scheduled' => array('label' => $L->g('Scheduled'), 'class' => 'status-scheduled')
);
$statusBadge = isset($statusBadges[$page->type()]) ? $statusBadges[$page->type()] : $statusBadges['draft'];
$savedRaw = $page->getValue('dateModified') ? $page->getValue('dateModified') : $page->dateRaw();
if (substr($savedRaw, 0, 10) == Date::current('Y-m-d')) {
	$savedAt = $L->g('Saved at') . ' ' . Date::format($savedRaw, DB_DATE_FORMAT, 'H:i');
} else {
	$savedAt = $L->g('Saved on') . ' ' . Date::format($savedRaw, DB_DATE_FORMAT, $site->dateFormat());
}
?>
<!-- Top bar: the status on the left, the options, preview and save on the right -->
<div id="jseditorToolbar" class="mb-2">
	<div id="jswritingStatus" class="writing-status small text-muted">
		<span id="jsstatusBadge" class="status-badge status-badge-inline <?php echo $statusBadge['class'] ?>"><?php echo $statusBadge['label'] ?></span>
		<span id="jsautosaveStatus"><?php echo $savedAt ?></span>
		<span id="jswordCount"></span>
		<a id="jsurlPreview" href="#" class="text-muted text-decoration-none" data-bs-toggle="modal" data-bs-target="#jsoptionsSeoModal" title="<?php $L->p('SEO') ?>"><span id="jsurlPreviewText"></span><span id="jsurlPreviewSlug"></span></a>
	</div>

	<div id="jseditorToolbarRight" class="d-flex align-items-center gap-1" role="group" aria-label="<?php $L->p('Options') ?>">
		<div id="jseditorOptions" class="d-flex align-items-center gap-1">
			<button type="button" class="btn btn-light d-none d-lg-inline-block" id="jsfocusMode" aria-pressed="false" title="<?php $L->p('Focus mode') ?> (Ctrl+Shift+Alt+F)"><span class="fa fa-expand"></span><span class="visually-hidden"><?php $L->p('Focus mode') ?></span></button>
			<?php Theme::plugins('editorToolbar') ?>
			<div class="btn-group btn-group-sm">
				<button type="button" class="btn btn-light dropdown-toggle" id="jsoptionsDropdown" data-bs-toggle="dropdown" aria-expanded="false"><span class="fa fa-sliders"></span> <span class="btn-label"><?php $L->p('Options') ?></span></button>
				<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="jsoptionsDropdown">
					<li><a class="dropdown-item" href="#" id="jsmediaManagerOpenModal" onclick="openMediaManager('insert'); return false;"><span class="fa fa-image fa-fw"></span> <?php $L->p('Images') ?></a></li>
					<li><hr class="dropdown-divider"></li>
					<li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#jsoptionsGeneralModal"><span class="fa fa-cog fa-fw"></span> <?php $L->p('General') ?></a></li>
					<li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#jsoptionsAdvancedModal"><span class="fa fa-sliders fa-fw"></span> <?php $L->p('Advanced') ?></a></li>
					<?php if (!empty($site->customFields())) : ?>
						<li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#jsoptionsCustomModal"><span class="fa fa-list fa-fw"></span> <?php $L->p('Custom') ?></a></li>
					<?php endif ?>
					<li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#jsoptionsSeoModal"><span class="fa fa-search fa-fw"></span> <?php $L->p('SEO') ?></a></li>
					<li><hr class="dropdown-divider"></li>
					<li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#jsdeletePageModal"><span class="fa fa-trash fa-fw"></span> <?php $L->p('Delete') ?></a></li>
				</ul>
			</div>
		</div>

		<button id="jsbuttonPreview" type="button" class="btn btn-sm btn-secondary"><span class="fa fa-eye"></span> <span class="btn-label"><?php $L->p('Preview') ?></span></button>
		<div id="jseditorSave" class="btn-group btn-group-sm">
			<button id="jsbuttonSave" type="button" class="btn btn-primary" data-save-status="<?php echo $saveStatus ?>"><span id="jsbuttonSaveIcon" class="fa fa-save"></span> <span id="jsbuttonSaveLabel"><?php echo $saveLabel ?></span></button>
			<button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false" title="<?php echo $otherLabel ?>"><span class="visually-hidden"><?php echo $otherLabel ?></span></button>
			<ul class="dropdown-menu dropdown-menu-end">
				<li><a class="dropdown-item" href="#" id="jsbuttonSaveAlt" data-save-status="<?php echo $otherStatus ?>"><?php echo $otherLabel ?></a></li>
			</ul>
		</div>
	</div>

	<?php if ($page->scheduled()) : ?>
		<div class="alert alert-warning p-1 mt-1 mb-0"><?php $L->p('scheduled') ?>: <?php echo $page->date(SCHEDULED_DATE_FORMAT) ?></div>
	<?php endif; ?>
</div>

<!-- OPTIONS: each group has its own modal, they stay inside the form -->
<?php echo Bootstrap::modalOpen(array('id' => 'jsoptionsGeneralModal', 'title' => $L->g('General'), 'icon' => 'cog', 'size' => 'modal-lg')) ?>
			<div class="row">
			<div class="col-md-7">
			<?php
			// Category
			echo Bootstrap::formSelectBlock(array(
				'name' => 'category',
				'label' => $L->g('Category'),
				'selected' => $page->categoryKey(),
				'class' => '',
				'emptyOption' => '- ' . $L->g('Uncategorized') . ' -',
				'options' => $categories->getKeyNameArray(),
				'tip' => $L->g('choose-a-category-to-organize-your-content')
			));

			// Tags: a picker that suggests the existing tags, the hidden input keeps the comma separated list
			$pageTags = $page->tags(true);
			$tagOptions = '';
			foreach (array_unique(array_merge(array_values($tags->getKeyNameArray()), array_values($pageTags))) as $tagName) {
				$tagOptions .= '<option value="' . $tagName . '"' . (in_array($tagName, $pageTags) ? ' selected' : '') . '>' . $tagName . '</option>';
			}
			?>
			<div class="form-group m-0">
				<label class="mt-4 mb-2 pb-2 border-bottom text-uppercase w-100" for="jstagsPicker"><?php $L->p('Tags') ?></label>
				<input type="hidden" id="jstags" name="tags" value="<?php echo implode(',', $pageTags) ?>">
				<select id="jstagsPicker" class="form-select" multiple><?php echo $tagOptions ?></select>
				<small class="form-text text-muted"><?php $L->p('Write the tags separated by commas') ?></small>
			</div>
			<script>
				$(document).ready(function() {
					$("#jstagsPicker").select2({
						tags: true,
						tokenSeparators: [","],
						theme: "bootstrap-5",
						width: "100%",
						placeholder: "",
						dropdownParent: $("#jsoptionsGeneralModal")
					}).on("change", function() {
						$("#jstags").val(($(this).val() || []).join(","));
					});
				});
			</script>
			<?php

			// Date
			echo Bootstrap::formInputTextBlock(array(
				'name' => 'date',
				'label' => $L->g('Date'),
				'placeholder' => '',
				'value' => $page->dateRaw(),
				'tip' => $L->g('date-format-format')
			));
			?>

			</div>
			<div class="col-md-5">
			<!-- Cover Image -->
			<?php
			$coverImage = $page->coverImage(false);
			$externalCoverImage = '';
			if (filter_var($coverImage, FILTER_VALIDATE_URL)) {
				$coverImage = '';
				$externalCoverImage = $page->coverImage(false);
			}
			?>
			<label class="mt-4 mb-2 pb-2 border-bottom text-uppercase w-100"><?php $L->p('Cover Image') ?></label>
			<!-- Click to select an image, click again to remove it -->
			<div id="jscoverImageBox" class="cover-image">
				<img id="jscoverImagePreview" class="cover-image-preview" alt="Cover image preview" src="<?php echo ($page->coverImage() ? $page->coverImage() : HTML_PATH_CORE_IMG . 'default.svg') ?>" />
				<span class="cover-image-remove"><span class="fa fa-trash"></span></span>
				<span class="cover-image-placeholder"><span class="fa fa-image"></span><?php $L->p('Select cover image') ?></span>
			</div>
			<?php
			// External cover image
			echo Bootstrap::formInputTextBlock(array(
				'name' => 'externalCoverImage',
				'label' => $L->g('External cover image'),
				'placeholder' => "https://",
				'value' => $externalCoverImage,
				'tip' => $L->g('Set a cover image from external URL, such as a CDN or some server dedicated for images.')
			));
			?>
			</div>
			</div>
			<script>
				$(document).ready(function() {
					// The media manager is another modal: swap them and come back when it closes
					var generalModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('jsoptionsGeneralModal'));
					var backToGeneral = false;
					var coverImageBox = $("#jscoverImageBox");
					var coverImageDefault = HTML_PATH_CORE_IMG + 'default.svg';

					function coverImageIsSet() {
						return $("#jscoverImagePreview").attr('src') != coverImageDefault;
					}

					// The tooltip tells what the click is going to do
					coverImageBox.on("mouseenter", function() {
						$(this).attr('title', coverImageIsSet() ? "<?php $L->p('Remove cover image') ?>" : "<?php $L->p('Select cover image') ?>");
					});

					coverImageBox.on("click", function() {
						if (coverImageIsSet()) {
							$("#jscoverImage").val('');
							$("#jsexternalCoverImage").val('');
							$("#jscoverImagePreview").attr('src', coverImageDefault);
							return;
						}
						backToGeneral = true;
						// Open the media manager once the general modal is hidden, otherwise
						// Bootstrap removes the modal-open class from the body after it opens
						document.getElementById('jsoptionsGeneralModal').addEventListener('hidden.bs.modal', function() { openMediaManager('cover'); }, { once: true });
						generalModal.hide();
					});
					document.getElementById('jsmediaManagerModal').addEventListener('hidden.bs.modal', function() {
						if (backToGeneral) {
							backToGeneral = false;
							generalModal.show();
						}
					});
				});
			</script>
<?php echo Bootstrap::modalClose() ?>

<?php echo Bootstrap::modalOpen(array('id' => 'jsoptionsAdvancedModal', 'title' => $L->g('Advanced'), 'icon' => 'sliders', 'size' => 'modal-lg')) ?>
			<?php
			// Type
			echo Bootstrap::formSelectBlock(array(
				'name' => 'typeSelector',
				'label' => $L->g('Type'),
				'selected' => $page->type(),
				'options' => array(
					'published' => '- ' . $L->g('Default') . ' -',
					'sticky' => $L->g('Sticky'),
					'static' => $L->g('Static')
				),
				'tip' => ''
			));

			// Position
			echo Bootstrap::formInputTextBlock(array(
				'name' => 'position',
				'label' => $L->g('Position'),
				'tip' => $L->g('Field used when ordering content by position'),
				'value' => $page->position()
			));

			// Parent
			try {
				$options = array();
				$parentKey = $page->parent();
				if (!empty($parentKey)) {
					$parent = new Page($parentKey);
					$options = array($parentKey => $parent->title());
				}
			} catch (Exception $e) {
				// continue
			}
			echo Bootstrap::formSelectBlock(array(
				'name' => 'parent',
				'label' => $L->g('Parent'),
				'options' => $options,
				'selected' => false,
				'class' => '',
				'tip' => $L->g('Start typing a page title to see a list of suggestions.'),
			));

			?>

			<script>
				$(document).ready(function() {
					var parent = $("#jsparent").select2({
						placeholder: "",
						allowClear: true,
						dropdownParent: $("#jsoptionsAdvancedModal"),
						theme: "bootstrap-5",
						minimumInputLength: 2,
						ajax: {
							url: HTML_PATH_ADMIN_ROOT + "ajax/get-published",
							data: function(params) {
								var query = {
									checkIsParent: true,
									query: params.term
								}
								return query;
							},
							processResults: function(data) {
								return data;
							}
						},
						escapeMarkup: function(markup) {
							return markup;
						},
						templateResult: function(data) {
							var html = data.text
							if (data.type == "static") {
								html += ' <span class="status-badge status-badge-inline status-static">' + data.type + '</span>';
							}
							return html;
						}
					});
				});
			</script>

			<?php

			// Template
			echo Bootstrap::formInputTextBlock(array(
				'name' => 'template',
				'label' => $L->g('Template'),
				'placeholder' => '',
				'value' => $page->template(),
				'tip' => $L->g('Write a template name to filter the page in the theme and change the style of the page.')
			));

			// Username
			echo Bootstrap::formInputTextBlock(array(
				'name' => '',
				'label' => $L->g('Author'),
				'placeholder' => '',
				'value' => $page->username(),
				'tip' => '',
				'disabled' => true
			));
			?>
			<script>
				$(document).ready(function() {
					// Changes in External cover image input
					$("#jsexternalCoverImage").change(function() {
						$("#jscoverImage").val($(this).val());
						$("#jscoverImagePreview").attr('src', $(this).val() ? $(this).val() : HTML_PATH_CORE_IMG + 'default.svg');
					});

					// Datepicker
					$("#jsdate").datetimepicker({
						format: DB_DATE_FORMAT
					});
				});
			</script>
<?php echo Bootstrap::modalClose() ?>

<?php if (!empty($site->customFields())) : ?>
<?php echo Bootstrap::modalOpen(array('id' => 'jsoptionsCustomModal', 'title' => $L->g('Custom'), 'icon' => 'list', 'size' => 'modal-lg')) ?>
				<?php
				$customFields = $site->customFields();
				foreach ($customFields as $field => $options) {
					if (!isset($options['position'])) {
						if ($options['type'] == "string") {
							echo Bootstrap::formInputTextBlock(array(
								'name' => 'custom[' . $field . ']',
								'value' => (isset($options['default']) ? $options['default'] : ''),
								'tip' => (isset($options['tip']) ? $options['tip'] : ''),
								'label' => (isset($options['label']) ? $options['label'] : ''),
								'placeholder' => (isset($options['placeholder']) ? $options['placeholder'] : ''),
								'value' => $page->custom($field)
							));
						} elseif ($options['type'] == "bool") {
							echo Bootstrap::formCheckbox(array(
								'name' => 'custom[' . $field . ']',
								'label' => (isset($options['label']) ? $options['label'] : ''),
								'placeholder' => (isset($options['placeholder']) ? $options['placeholder'] : ''),
								'checked' => $page->custom($field),
								'labelForCheckbox' => (isset($options['tip']) ? $options['tip'] : '')
							));
						}
					}
				}
				?>
<?php echo Bootstrap::modalClose() ?>
<?php endif ?>

<?php echo Bootstrap::modalOpen(array('id' => 'jsoptionsSeoModal', 'title' => $L->g('SEO'), 'icon' => 'search', 'size' => 'modal-lg')) ?>
			<?php
			// Friendly URL
			echo Bootstrap::formInputTextBlock(array(
				'name' => 'slug',
				'tip' => $L->g('URL associated with the content'),
				'label' => $L->g('Friendly URL'),
				'placeholder' => $L->g('Leave empty for autocomplete by Bludit.'),
				'value' => $page->slug()
			));

			// Meta description
			echo Bootstrap::formTextareaBlock(array(
				'name' => 'description',
				'label' => $L->g('Meta description'),
				'selected' => '',
				'class' => '',
				'value' => $page->description(),
				'rows' => 4,
				'placeholder' => '',
				'tip' => ''
			));
			?>
			<small class="form-text text-muted d-flex justify-content-between gap-3">
				<span><?php $L->p('meta-description-tip') ?></span>
				<span id="jsmetaDescriptionCounter" class="text-nowrap"><span id="jsmetaDescriptionCount">0</span>/160</span>
			</small>
			<?php

			// Robots
			echo Bootstrap::formCheckbox(array(
				'name' => 'noindex',
				'label' => 'Robots',
				'labelForCheckbox' => $L->g('apply-code-noindex-code-to-this-page'),
				'placeholder' => '',
				'checked' => $page->noindex(),
				'tip' => $L->g('This tells search engines not to show this page in their search results.')
			));

			// Robots
			echo Bootstrap::formCheckbox(array(
				'name' => 'nofollow',
				'label' => '',
				'labelForCheckbox' => $L->g('apply-code-nofollow-code-to-this-page'),
				'placeholder' => '',
				'checked' => $page->nofollow(),
				'tip' => $L->g('This tells search engines not to follow links on this page.')
			));

			// Robots
			echo Bootstrap::formCheckbox(array(
				'name' => 'noarchive',
				'label' => '',
				'labelForCheckbox' => $L->g('apply-code-noarchive-code-to-this-page'),
				'placeholder' => '',
				'checked' => $page->noarchive(),
				'tip' => $L->g('This tells search engines not to save a cached copy of this page.')
			));
			?>
<?php echo Bootstrap::modalClose() ?>

<!-- Custom fields: TOP -->
<?php
$customFields = $site->customFields();
foreach ($customFields as $field => $options) {
	if (isset($options['position']) && ($options['position'] == 'top')) {
		if ($options['type'] == "string") {
			echo Bootstrap::formInputTextBlock(array(
				'name' => 'custom[' . $field . ']',
				'label' => (isset($options['label']) ? $options['label'] : ''),
				'value' => $page->custom($field),
				'tip' => (isset($options['tip']) ? $options['tip'] : ''),
				'placeholder' => (isset($options['placeholder']) ? $options['placeholder'] : ''),
				'class' => 'mb-2',
				'labelClass' => 'mb-2 pb-2 border-bottom text-uppercase w-100'

			));
		} elseif ($options['type'] == "bool") {
			echo Bootstrap::formCheckbox(array(
				'name' => 'custom[' . $field . ']',
				'label' => (isset($options['label']) ? $options['label'] : ''),
				'placeholder' => (isset($options['placeholder']) ? $options['placeholder'] : ''),
				'checked' => $page->custom($field),
				'labelForCheckbox' => (isset($options['tip']) ? $options['tip'] : ''),
				'class' => 'mb-2',
				'labelClass' => 'mb-2 pb-2 border-bottom text-uppercase w-100'
			));
		}
	}
}
?>

<!-- Title -->
<div class="form-group mb-1">
	<input id="jstitle" name="title" type="text" dir="auto" class="form-control form-control-lg rounded-0" value="<?php echo $page->title() ?>" placeholder="<?php $L->p('Enter title') ?>">
</div>

<!-- Editor -->
<textarea id="jseditor" class="editable h-100" style=""><?php echo $page->contentRaw(true) ?></textarea>

<!-- Custom fields: BOTTOM -->
<?php
$customFields = $site->customFields();
foreach ($customFields as $field => $options) {
	if (isset($options['position']) && ($options['position'] == 'bottom')) {
		if ($options['type'] == "string") {
			echo Bootstrap::formInputTextBlock(array(
				'name' => 'custom[' . $field . ']',
				'label' => (isset($options['label']) ? $options['label'] : ''),
				'value' => $page->custom($field),
				'tip' => (isset($options['tip']) ? $options['tip'] : ''),
				'placeholder' => (isset($options['placeholder']) ? $options['placeholder'] : ''),
				'class' => 'mt-2',
				'labelClass' => 'mb-2 pb-2 border-bottom text-uppercase w-100'

			));
		} elseif ($options['type'] == "bool") {
			echo Bootstrap::formCheckbox(array(
				'name' => 'custom[' . $field . ']',
				'label' => (isset($options['label']) ? $options['label'] : ''),
				'placeholder' => (isset($options['placeholder']) ? $options['placeholder'] : ''),
				'checked' => $page->custom($field),
				'labelForCheckbox' => (isset($options['tip']) ? $options['tip'] : ''),
				'class' => 'mt-2',
				'labelClass' => 'mb-2 pb-2 border-bottom text-uppercase w-100'
			));
		}
	}
}
?>

</form>

<!-- Modal for Delete page -->
<div id="jsdeletePageModal" class="modal" tabindex="-1" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-body">
				<h3><?php $L->p('Delete content') ?></h3>
				<p><?php $L->p('Are you sure you want to delete this page') ?></p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-link" data-bs-dismiss="modal"><?php $L->p('Cancel') ?></button>
				<button type="button" class="btn btn-danger" data-bs-dismiss="modal" id="jsbuttonDeleteAccept"><?php $L->p('Delete') ?></button>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function() {
			$("#jsbuttonDeleteAccept").on("click", function() {
				$("#jstype").val("delete");
				$("#jscontent").val("");
				$("#jsform").submit();
			});
		});
	</script>
</div>

<!-- Modal for Media Manager -->
<?php include(PATH_ADMIN_THEMES . 'booty/html/media.php'); ?>
<?php include(PATH_ADMIN_THEMES . 'booty/html/writing.php'); ?>

<script>
	$(document).ready(function() {

		// Define function if they don't exist
		// This helps if the user doesn't activate any plugin as editor
		if (typeof editorGetContent != "function") {
			window.editorGetContent = function() {
				return $("#jseditor").val();
			};
		}
		if (typeof editorInsertMedia != "function") {
			window.editorInsertMedia = function(filename, alt) {
				var imageAlt = (typeof alt != 'undefined' && alt !== null) ? alt : '';
				$("#jseditor").val($('#jseditor').val() + '<img src="' + sanitizeHTML(filename) + '" alt="' + sanitizeHTML(String(imageAlt)) + '">');
			};
		}
		if (typeof editorInsertLinkedMedia != "function") {
			window.editorInsertLinkedMedia = function(filename, link, alt) {
				var imageAlt = (typeof alt != 'undefined' && alt !== null) ? alt : '';
				$("#jseditor").val($('#jseditor').val() + '<a href="' + sanitizeHTML(link) + '"><img src="' + sanitizeHTML(filename) + '" alt="' + sanitizeHTML(String(imageAlt)) + '"></a>');
			};
		}

		// URL of the content in the top bar, built from the parent and the friendly URL.
		// Without a friendly URL yet, an example in grey shows where the title goes
		window.updateUrlPreview = function() {
			var slug = $("#jsslug").val();
			var parent = $("#jsparent").val();
			$("#jsurlPreviewText").text(<?php echo json_encode(DOMAIN_PAGES) ?> + (parent ? parent + "/" : ""));
			$("#jsurlPreviewSlug").text(slug || <?php echo json_encode($L->g('your-title')) ?>).toggleClass("writing-url-example", !slug);
		};
		$("#jsslug").on("input", updateUrlPreview);
		$("#jsparent").on("change", updateUrlPreview);
		updateUrlPreview();

		// Button preview
		$("#jsbuttonPreview").on("click", function() {
			var uuid = $("#jsuuid").val();
			var title = $("#jstitle").val();
			var content = editorGetContent();
			var ajax = new bluditAjax();
			bluditAjax.saveAsDraft(uuid, title, content).then(function(data) {
				var preview = window.open("<?php echo DOMAIN_PAGES . 'autosave-' . $page->uuid() . '?preview=' . hash_hmac('sha256', 'autosave-' . $page->uuid(), $site->previewKey()) ?>", "bludit-preview");
				preview.focus();
			});
		});

		// Button Save: "draft" or the type selected in Advanced > Type
		function saveWithStatus(status) {
			var type = 'draft';
			if (status == 'publish') {
				type = $("#jstypeSelector option:selected").val();
			}

			$("#jstype").val(type);
			$("#jscontent").val(editorGetContent());
			$("#jsform").submit();
		}

		$("#jsbuttonSave").on("click", function() {
			saveWithStatus($(this).data("save-status"));
		});

		$("#jsbuttonSaveAlt").on("click", function(e) {
			e.preventDefault();
			saveWithStatus($(this).data("save-status"));
		});

		// Autosave
		var currentContent = editorGetContent();
		setInterval(function() {
			var uuid = $("#jsuuid").val();
			var title = $("#jstitle").val() + "[<?php $L->p('Autosave') ?>]";
			var content = editorGetContent();
			// Autosave when content has at least 100 characters
			if (content.length < 100) {
				return false;
			}
			// Autosave only when the user change the content
			if (currentContent != content) {
				currentContent = content;
				bluditAjax.saveAsDraft(uuid, title, content).then(function(data) {
					if (data.status == 0) {
						bluditAutosaved();
					}
				});
			}
		}, 1000 * 60 * AUTOSAVE_INTERVAL);

		// Ctrl+S or Cmd+S saves the content instead of the browser page
		$(document).on("keydown", function(e) {
			var isSaveKey = (e.code == "KeyS") || (String(e.key).toLowerCase() == "s");
			if (!e.repeat && !e.shiftKey && (e.ctrlKey || e.metaKey) && !e.altKey && isSaveKey) {
				e.preventDefault();
				$("#jsbuttonSave").trigger("click");
			}
		});

		// The content is scheduled when the type is published and the date is
		// in the future, show it on the Save button before saving
		var defaultSaveLabel = <?php echo json_encode($saveLabel); ?>;
		var saveStatusType = <?php echo json_encode($saveStatus); ?>;
		var initialBadge = { label: <?php echo json_encode($statusBadge['label']) ?>, cls: <?php echo json_encode($statusBadge['class']) ?> };

		function updateScheduleState() {
			var scheduled = false;
			if (saveStatusType == "publish") {
				var type = $("#jstypeSelector option:selected").val();
				var timestamp = Date.parse($("#jsdate").val().replace(" ", "T"));
				scheduled = (type == "published") && !isNaN(timestamp) && timestamp > Date.now();
			}

			$("#jsbuttonSaveLabel").text(scheduled ? <?php echo json_encode($L->g('Schedule')); ?> : defaultSaveLabel);
			$("#jsbuttonSaveIcon").toggleClass("fa-clock-o", scheduled).toggleClass("fa-save", !scheduled);
			var badge = scheduled ? { label: <?php echo json_encode($L->g('Scheduled')) ?>, cls: "status-scheduled" } : initialBadge;
			$("#jsstatusBadge").text(badge.label).removeClass("status-published status-static status-draft status-scheduled").addClass(badge.cls)
				.attr("title", scheduled ? $("#jsdate").val() : "");
		}
		$("#jsdate").on("input change", updateScheduleState);
		$("#jstypeSelector").on("change", updateScheduleState);
		updateScheduleState();

		// Warn before leaving with changes that were not saved. The editor
		// content is compared too because it is only copied to the hidden field
		// when the form is submitted.
		var formSnapshot = null;
		var contentSnapshot = null;
		var formSubmitting = false;

		function formState() {
			var fields = $("#jsform").serializeArray();
			for (var i = 0; i < fields.length; i++) {
				if (fields[i].name == "content") {
					fields[i].value = "";
				}
			}
			return JSON.stringify(fields);
		}

		// TinyMCE is not ready while it is initializing, fall back to the
		// textarea while the editor is not available
		function currentEditorContent() {
			try {
				return editorGetContent();
			} catch (error) {
				return $("#jseditor").val();
			}
		}

		function takeFormSnapshot() {
			formSnapshot = formState();
			contentSnapshot = currentEditorContent();
		}

		// TinyMCE initializes asynchronously and reformats the content, so the
		// content baseline is taken again when the editor is ready
		window.bluditTakeFormSnapshot = function() {
			contentSnapshot = currentEditorContent();
		};
		takeFormSnapshot();

		$("#jsform").on("submit", function() {
			formSubmitting = true;
		});

		$(window).on("beforeunload", function(e) {
			if (formSubmitting || formSnapshot === null) {
				return;
			}
			if (formState() === formSnapshot && currentEditorContent() === contentSnapshot) {
				return;
			}

			var message = <?php echo json_encode($L->g('You have unsaved changes')); ?>;
			e.preventDefault();
			e.returnValue = message;
			return message;
		});

		// Meta description length, over 160 characters is usually truncated
		function updateMetaDescriptionCounter() {
			var length = $("#jsdescription").val().length;
			$("#jsmetaDescriptionCount").text(length);
			$("#jsmetaDescriptionCounter").toggleClass("text-danger", length > 160);
		}
		$("#jsdescription").on("input", updateMetaDescriptionCounter);
		updateMetaDescriptionCounter();

	});
</script>
