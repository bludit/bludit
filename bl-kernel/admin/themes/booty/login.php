<!DOCTYPE html>
<html lang="<?php echo Sanitize::html(str_replace('_', '-', $L->currentLanguage())) ?>" dir="<?php echo $L->direction() ?>" data-bs-theme="<?php echo $site->adminColorMode() === 'dark' ? 'dark' : 'light' ?>">

<head>
  <title><?php echo (defined('BLUDIT_PRO') ? $site->title() : 'BLUDIT') ?> - <?php $L->p('Login') ?></title>
  <meta charset="<?php echo CHARSET ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="robots" content="noindex,nofollow">

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="<?php echo HTML_PATH_CORE_IMG . 'favicon.png?version=' . BLUDIT_VERSION ?>">

  <!-- Color mode -->
  <?php include('html/color-mode.php'); ?>

  <!-- Photo of the part of the day, Settings > General > Login background -->
  <?php if ($site->loginBackground()) { include('html/day-part.php'); } ?>

  <!-- CSS -->
  <?php
  // Admin uses Bootstrap 5, while the public-facing themes still ship with Bootstrap 4.
  echo Theme::cssBootstrap();
  echo Theme::css(array(
    'bludit.css',
    'bludit.bootstrap.css'
  ), DOMAIN_ADMIN_THEME_CSS);
  ?>

  <style>
    body.login {
      min-height: 100vh;
      min-height: 100dvh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      /* The average color of the photo while it loads, without the photo the default gradient */
      background: var(--day-part-color, var(--bg-login-page));
      padding: 20px;
    }

    /* The photo, in its own layer to fade it in when it is ready.
       The gradient keeps the card and the clock readable over any photo. */
    body.login::before {
      content: "";
      position: fixed;
      inset: 0;
      z-index: 0;
      background:
        linear-gradient(180deg, rgba(2, 6, 23, 0.35) 0%, rgba(2, 6, 23, 0.05) 40%, rgba(2, 6, 23, 0.45) 100%),
        var(--day-part-image, none) center / cover no-repeat;
      opacity: 0;
      transition: opacity 0.6s ease;
    }

    [data-bs-theme="dark"] body.login::before {
      background:
        linear-gradient(180deg, rgba(2, 6, 23, 0.6) 0%, rgba(2, 6, 23, 0.35) 40%, rgba(2, 6, 23, 0.7) 100%),
        var(--day-part-image, none) center / cover no-repeat;
    }

    .day-part-loaded body.login::before {
      opacity: 1;
    }

    .day-part-cached body.login::before {
      transition: none;
    }

    /* Date and clock, top left like a lock screen */
    .login-clock {
      position: absolute;
      z-index: 1;
      top: 32px;
      inset-inline-start: 40px;
      color: #fff;
      text-shadow: 0 1px 12px rgba(0, 0, 0, 0.35);
      line-height: 1.1;
      user-select: none;
    }

    .login-clock-date {
      font-size: 1.05rem;
      font-weight: var(--font-weight-medium, 550);
    }

    .login-clock-time {
      font-size: 3rem;
      font-weight: var(--font-weight-semibold, 650);
      font-variant-numeric: tabular-nums;
      letter-spacing: -0.02em;
    }

    @media (max-width: 575.98px), (max-height: 640px) {
      .login-clock {
        display: none;
      }
    }

    .login-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 420px;
    }

    .login-card {
      background: var(--bg-card);
      border-radius: var(--radius-md, 8px);
      box-shadow: 0 20px 50px rgba(15, 23, 42, 0.35);
      padding: 36px;
      animation: fadeInUp 0.4s ease-out;
    }

    /* Glass: the photo shows through the form, blurred */
    .login-card-glass .login-card,
    .login-card-dark-glass .login-card {
      -webkit-backdrop-filter: blur(18px);
      backdrop-filter: blur(18px);
      border: 1px solid rgba(255, 255, 255, 0.45);
    }

    .login-card-glass .login-card {
      background: rgba(255, 255, 255, 0.72);
      --bg-main: rgba(255, 255, 255, 0.6);
    }

    [data-bs-theme="dark"] .login-card-glass .login-card {
      background: rgba(15, 23, 42, 0.62);
      border-color: rgba(255, 255, 255, 0.1);
      --bg-main: rgba(15, 23, 42, 0.5);
    }

    /* Dark glass: dark see-through form with white text, in light and dark mode */
    .login-card-dark-glass .login-card {
      background: rgba(2, 6, 23, 0.5);
      border-color: rgba(255, 255, 255, 0.14);
      --bg-main: rgba(255, 255, 255, 0.08);
      --bg-card: rgba(255, 255, 255, 0.12);
      --text-primary: #F8FAFC;
      --text-secondary: rgba(248, 250, 252, 0.82);
      --text-muted: rgba(248, 250, 252, 0.55);
      --border-color: rgba(255, 255, 255, 0.18);
      --border-light: rgba(255, 255, 255, 0.35);
    }

    .login-card-dark-glass .login-logo .logo-icon {
      background: rgba(255, 255, 255, 0.14);
    }

    /* Browser autofill paints over the see-through fields, use a solid color close to the form */
    .login-card-glass .login-card .form-control:-webkit-autofill {
      -webkit-box-shadow: 0 0 0 1000px #EEF2F7 inset !important;
      box-shadow: 0 0 0 1000px #EEF2F7 inset !important;
    }

    [data-bs-theme="dark"] .login-card-glass .login-card .form-control:-webkit-autofill,
    .login-card-dark-glass .login-card .form-control:-webkit-autofill {
      -webkit-box-shadow: 0 0 0 1000px #1E293B inset !important;
      box-shadow: 0 0 0 1000px #1E293B inset !important;
    }

    @media (max-width: 400px) {
      body.login {
        padding: 16px;
      }

      .login-card {
        padding: 24px 20px;
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(12px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-logo {
      text-align: center;
      margin-bottom: 24px;
    }

    .login-logo .logo-icon {
      width: 52px;
      height: 52px;
      background: var(--bg-brand, #1E293B);
      border-radius: var(--radius-sm, 4px);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 12px;
    }

    .login-logo .logo-icon img {
      width: 26px;
      height: 26px;
      filter: brightness(0) invert(1);
    }

    .login-logo .logo-icon.custom-logo {
      background: transparent;
      box-shadow: none;
      width: auto;
      height: auto;
      max-width: 150px;
      max-height: 80px;
    }

    .login-logo .logo-icon.custom-logo img {
      width: auto;
      height: auto;
      max-width: 150px;
      max-height: 80px;
      filter: none;
      border-radius: var(--radius-sm, 4px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .login-logo h1 {
      font-size: 1.25rem;
      font-weight: var(--font-weight-semibold, 650);
      color: var(--text-primary, #1E293B);
      margin: 0;
    }

    .login-logo p {
      color: var(--text-secondary, #475569);
      font-size: 0.9rem;
      margin-top: 4px;
    }

    .login-card .form-control {
      border: 2px solid var(--border-color, #E2E8F0);
      border-radius: var(--radius-sm, 4px);
      padding: 10px 14px;
      /* 16px, not rem: the admin root is 15.12px and iOS Safari zooms in on inputs under 16px */
      font-size: 16px;
      transition: all 0.2s ease;
      background-color: var(--bg-main, #F8FAFC);
      color: var(--text-primary, #1E293B);
    }

    .login-card .form-control:focus {
      border-color: #0078D4 !important;
      box-shadow: none !important;
      background-color: var(--bg-card);
    }

    .login-card .form-control::placeholder {
      color: var(--text-muted, #94A3B8);
    }

    /* Browser autofill: keep the theme colors instead of the light-blue/yellow background */
    .login-card .form-control:-webkit-autofill,
    .login-card .form-control:-webkit-autofill:hover,
    .login-card .form-control:-webkit-autofill:focus {
      -webkit-text-fill-color: var(--text-primary, #1E293B);
      -webkit-box-shadow: 0 0 0 1000px var(--bg-main, #F8FAFC) inset !important;
      box-shadow: 0 0 0 1000px var(--bg-main, #F8FAFC) inset !important;
      caret-color: var(--text-primary, #1E293B);
      transition: background-color 9999s ease-out 0s;
    }

    .login-card .form-group {
      margin-bottom: 16px;
    }

    .login-card .form-group label {
      font-weight: var(--font-weight-medium, 550);
      color: var(--text-secondary, #475569);
      margin-bottom: 6px;
      font-size: 0.85rem;
    }

    .login-card .btn-login {
      /* The same blue in light and dark mode, white text keeps the contrast */
      background: #0078D4;
      border: none;
      border-radius: var(--radius-sm, 4px);
      padding: 11px 16px;
      font-size: 0.95rem;
      font-weight: var(--font-weight-semibold, 650);
      color: white;
      width: 100%;
      transition: all 0.2s ease;
    }

    .login-card .btn-login:hover {
      background: #005A9E;
    }

    .login-card .form-check {
      display: flex;
      align-items: center;
      padding-inline-start: 0;
      margin-bottom: 8px;
    }

    .login-card .form-check-input {
      width: 16px;
      height: 16px;
      margin: 0;
      float: none;
      flex-shrink: 0;
      border: 2px solid var(--border-light, #CBD5E1);
      border-radius: 4px;
    }

    .login-card .form-check-input:checked {
      background-color: #0078D4;
      border-color: #0078D4;
    }

    .login-card .form-check-label {
      color: var(--text-secondary, #475569);
      font-size: 0.9rem;
      margin: 0;
      padding: 12px 0;
      padding-inline-start: 8px;
      flex: 1;
      cursor: pointer;
    }

    .login-footer {
      text-align: center;
      margin-top: 22px;
      padding-top: 16px;
      border-top: 1px solid var(--border-color, #E2E8F0);
    }

    .login-footer p {
      color: var(--text-secondary, #475569);
      font-size: 0.85rem;
      margin: 0;
    }

    .login-footer a {
      color: var(--text-secondary, #475569);
      text-decoration: underline;
    }

    .login-footer a:hover {
      color: var(--text-primary, #1E293B);
    }

    /* Alert styles for login page */
    .login-alert {
      border-radius: var(--radius-sm, 4px);
      padding: 12px 16px;
      margin-bottom: 20px;
      font-weight: var(--font-weight-medium, 550);
      font-size: 0.9rem;
    }

    .login-alert.alert-danger {
      background: var(--color-danger, #DC2626);
      color: white;
      border: none;
      box-shadow: var(--shadow-md, 0 4px 6px -1px rgba(0, 0, 0, 0.1));
    }

    .login-alert.alert-success {
      background: var(--color-success, #16A34A);
      color: white;
      border: none;
      box-shadow: var(--shadow-md, 0 4px 6px -1px rgba(0, 0, 0, 0.1));
    }

    /* Input icons */
    .input-icon-wrapper {
      position: relative;
    }

    /* Physical padding from the page direction, the username uses dir="auto" and can be LTR on an RTL page */
    .input-icon-wrapper .form-control {
      padding-left: 38px;
    }

    [dir="rtl"] .input-icon-wrapper .form-control {
      padding-left: 14px;
      padding-right: 38px;
    }

    .input-icon-wrapper .input-icon {
      position: absolute;
      inset-inline-start: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted, #94A3B8);
      pointer-events: none;
    }

    /* Show/hide password */
    .input-icon-wrapper .form-control.has-password-toggle {
      padding-right: 44px;
    }

    [dir="rtl"] .input-icon-wrapper .form-control.has-password-toggle {
      padding-left: 44px;
    }

    .input-icon-wrapper .form-control::-ms-reveal {
      display: none;
    }

    .input-icon-wrapper .password-toggle {
      position: absolute;
      top: 0;
      inset-inline-end: 0;
      bottom: 0;
      width: 44px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0;
      border: 0;
      background: transparent;
      color: var(--text-muted, #94A3B8);
      cursor: pointer;
    }

    .input-icon-wrapper .password-toggle:hover,
    .input-icon-wrapper .password-toggle:focus-visible {
      color: var(--text-primary, #1E293B);
    }

    .input-icon-wrapper .password-toggle:focus-visible {
      outline: 2px solid var(--color-secondary, #64748B);
      outline-offset: -4px;
      border-radius: var(--radius-sm, 4px);
    }

    /* The fields have a blank placeholder (the label already names them), it keeps :placeholder-shown working */
    .input-icon-wrapper .form-control:focus + .input-icon,
    .input-icon-wrapper .form-control:not(:placeholder-shown) + .input-icon {
      color: #0078D4;
    }

    @media (prefers-reduced-motion: reduce) {
      .login-card,
      .login-alert {
        animation: none;
      }

      body.login::before {
        transition: none;
      }

      .login-card .form-control,
      .login-card .btn-login {
        transition: none;
      }
    }
  </style>

  <!-- Javascript -->
  <?php
  echo Theme::jquery();
  // Admin uses Bootstrap 5, while the public-facing themes still ship with Bootstrap 4.
  echo Theme::js('bootstrap5.bundle.min.js', DOMAIN_CORE_JS);
  ?>

  <!-- Plugins -->
  <?php Theme::plugins('loginHead') ?>
</head>

<?php
// The form style only applies over the photo, without the photo the form is always solid
$loginCardStyle = $site->loginBackground() ? $site->loginCardStyle() : 'solid';
?>
<body class="login login-card-<?php echo $loginCardStyle ?>">

  <!-- Plugins -->
  <?php Theme::plugins('loginBodyBegin') ?>

  <?php if ($site->loginBackground()): ?>
  <!-- Date and clock, from the browser clock in the admin language -->
  <div class="login-clock" aria-hidden="true">
    <div class="login-clock-date" id="jsclockDate"></div>
    <div class="login-clock-time" id="jsclockTime"></div>
  </div>
  <script>
  (function () {
    var locale = <?php echo json_encode(str_replace('_', '-', $L->currentLanguage())) ?>;
    var dateElement = document.getElementById('jsclockDate');
    var timeElement = document.getElementById('jsclockTime');
    function format(date, options) {
      try {
        return date.toLocaleString(locale, options);
      } catch (error) {
        return date.toLocaleString(undefined, options);
      }
    }
    function tick() {
      var now = new Date();
      dateElement.textContent = format(now, { weekday: 'long', day: 'numeric', month: 'long' });
      timeElement.textContent = format(now, { hour: '2-digit', minute: '2-digit' });
    }
    tick();
    setInterval(tick, 10000);
  })();
  </script>
  <?php endif; ?>

  <div class="login-container">
    <div class="login-card">
      <!-- Alert -->
      <?php if (Alert::defined()): ?>
      <?php $alertFail = (Alert::status() == ALERT_STATUS_FAIL); ?>
      <div id="login-alert" class="login-alert alert <?php echo $alertFail ? 'alert-danger' : 'alert-success' ?>" role="<?php echo $alertFail ? 'alert' : 'status' ?>">
        <?php echo Alert::get() ?>
      </div>
      <?php endif; ?>

      <?php
      if (Sanitize::pathFile(PATH_ADMIN_VIEWS, $layout['view'] . '.php')) {
        include(PATH_ADMIN_VIEWS . $layout['view'] . '.php');
      }
      ?>
    </div>
  </div>

  <!-- Plugins -->
  <?php Theme::plugins('loginBodyEnd') ?>

</body>

</html>
