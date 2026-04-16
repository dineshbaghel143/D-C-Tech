<?php
/**
 * header.php — D&C Tech Solution
 * Reusable site header with navbar + dual-theme toggle.
 * Usage: include 'header.php';
 * Before including, set: $pageTitle, $pageDesc (optional)
 */

$pageTitle = isset($pageTitle) ? $pageTitle . ' | D&C Tech Solution' : 'D&C Tech Solution — Website & Mobile App Development';
$pageDesc  = isset($pageDesc)  ? $pageDesc  : 'D&C Tech Solution builds powerful websites and mobile apps for startups, local businesses, and creators. Founded by Dinesh Baghel, India.';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>" />
  <meta name="keywords" content="website development, mobile app development, web app, PHP developer, India, D&C Tech Solution, Dinesh Baghel" />
  <meta name="author" content="Dinesh Baghel — D&C Tech Solution" />

  <!-- Open Graph -->
  <meta property="og:title"       content="<?= htmlspecialchars($pageTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>" />
  <meta property="og:type"        content="website" />
  <meta property="og:url"         content="https://dctechsolution.com" />
  <meta property="og:image"       content="https://dctechsolution.com/assets/dctech_ultra_dark.png" />
  <meta property="og:site_name"   content="D&C Tech Solution" />

  <title><?= htmlspecialchars($pageTitle) ?></title>

  <!--
    ============================================================
    ANTI-FLASH THEME SCRIPT
    Must run BEFORE the stylesheet loads.
    Reads localStorage and applies the correct data-theme
    to <html> immediately, preventing any light/dark flash.
    ============================================================
  -->
  <script>
    (function() {
      var saved = 'light';
      try { saved = localStorage.getItem('rvl-theme') || 'light'; } catch(e) {}
      document.documentElement.setAttribute('data-theme', saved);
    })();
  </script>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet" />

  <!-- Stylesheet -->
  <link rel="stylesheet" href="styles.css" />

  <!-- Favicon — uses brand icon asset -->
  <link rel="icon" href="assets/dctech_ultra_icon.png" type="image/png" />
  <link rel="apple-touch-icon" href="assets/dctech_ultra_icon.png" />

  <!--
    Theme-aware logo switching.
    Two logo images are included in the markup; CSS shows/hides
    the correct one based on the [data-theme] attribute on <html>.
    This works instantly because the anti-flash script above runs first.
  -->
  <style>
    /* Light mode → show light logo, hide dark logo */
    [data-theme="light"] .nav-logo-img-light { display: block; }
    [data-theme="light"] .nav-logo-img-dark  { display: none;  }
    /* Dark mode → show dark logo, hide light logo */
    [data-theme="dark"]  .nav-logo-img-dark  { display: block; }
    [data-theme="dark"]  .nav-logo-img-light { display: none;  }
    /* Shared sizing — keeps logo sharp and non-stretching */
    .nav-logo-img-light,
    .nav-logo-img-dark {
      height: 38px;
      width: auto;
      display: block;
      object-fit: contain;
    }
  </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar" id="navbar" role="navigation" aria-label="Main navigation">
  <div class="nav-inner">

    <!-- Logo -->
    <a href="index.php" class="nav-logo" aria-label="D&C Tech Solution Home">
      <!-- Light-mode logo -->
      <img
        src="assets/dctech_ultra_light.png"
        alt="D&amp;C Tech Solution"
        class="nav-logo-img-light"
        onerror="this.style.display='none';"
      />
      <!-- Dark-mode logo -->
      <img
        src="assets/dctech_ultra_dark.png"
        alt="D&amp;C Tech Solution"
        class="nav-logo-img-dark"
        onerror="this.style.display='none';"
      />
      <!-- Fallback text logo (renders only if both images fail) -->
      <span class="nav-logo-fallback" style="display:none; align-items:center; gap:10px;">
        <div class="nav-logo-icon" aria-hidden="true">D</div>
        <span class="nav-logo-text">D&amp;C Tech<span>Solution</span></span>
      </span>
    </a>

    <!-- Desktop Nav Links -->
    <ul class="nav-links" role="list">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="portfolio.php">Portfolio</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>

    <!-- Desktop Right Actions -->
    <div class="nav-actions">

      <!-- CTA Button -->
      <a href="contact.php" class="btn btn-primary btn-sm nav-cta">
        Get a Quote ↗
      </a>

      <!-- ===== THEME TOGGLE BUTTON ===== -->
      <button
        class="theme-toggle"
        id="themeToggle"
        aria-label="Switch to dark mode"
        title="Switch to dark mode"
        type="button"
      >
        <!-- Moon icon — visible in LIGHT mode (click to go dark) -->
        <svg class="t-icon t-moon" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
        <!-- Sun icon — visible in DARK mode (click to go light) -->
        <svg class="t-icon t-sun" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="5"/>
          <line x1="12" y1="1" x2="12" y2="3"/>
          <line x1="12" y1="21" x2="12" y2="23"/>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
          <line x1="1" y1="12" x2="3" y2="12"/>
          <line x1="21" y1="12" x2="23" y2="12"/>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
        </svg>
      </button>

      <!-- Hamburger (mobile) -->
      <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
        <span></span>
        <span></span>
        <span></span>
      </button>

    </div><!-- /nav-actions -->

  </div>
</nav>

<!-- ===== MOBILE MENU ===== -->
<div class="mobile-menu" id="mobileMenu" role="menu">
  <a href="index.php"     role="menuitem">Home</a>
  <a href="about.php"     role="menuitem">About</a>
  <a href="services.php"  role="menuitem">Services</a>
  <a href="portfolio.php" role="menuitem">Portfolio</a>
  <a href="contact.php"   role="menuitem">Contact</a>
  <a href="contact.php" class="btn btn-primary btn-sm" role="menuitem">Get a Quote ↗</a>

  <!-- Theme toggle row inside mobile menu -->
  <div class="mobile-theme-row">
    <span>Switch Theme</span>
    <button
      class="theme-toggle theme-toggle-sm"
      id="themeToggleMobile"
      aria-label="Switch to dark mode"
      title="Switch theme"
      type="button"
    >
      <svg class="t-icon t-moon" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
      </svg>
      <svg class="t-icon t-sun" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="5"/>
        <line x1="12" y1="1" x2="12" y2="3"/>
        <line x1="12" y1="21" x2="12" y2="23"/>
        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
        <line x1="1" y1="12" x2="3" y2="12"/>
        <line x1="21" y1="12" x2="23" y2="12"/>
        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
      </svg>
    </button>
  </div>

</div><!-- /mobile-menu -->
