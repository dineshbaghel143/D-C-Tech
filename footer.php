<?php
/**
 * footer.php — D&C Tech Solution
 * Reusable site footer
 */
$currentYear = date('Y');
?>

<!-- ===== CTA BANNER ===== -->
<section class="container" aria-label="Call to action">
  <div class="cta-banner reveal">
    <h2>Ready to Build Your <span class="accent">Next Digital Product?</span></h2>
    <p>From websites and web applications to mobile apps and custom business tools — we deliver professional software solutions with full transparency and zero compromise on quality.</p>
    <div class="cta-btns">
      <a href="contact.php" class="btn btn-primary">Start Your Project ↗</a>
      <a href="portfolio.php" class="btn btn-outline">View Our Work</a>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer" role="contentinfo">
  <div class="container">

    <div class="footer-grid">

      <!-- Brand -->
      <div class="footer-brand">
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
          <!-- Fallback text logo -->
          <span class="nav-logo-fallback" style="display:none; align-items:center; gap:10px;">
            <div class="nav-logo-icon" aria-hidden="true">D</div>
            <span class="nav-logo-text">D&amp;C Tech<span>Solution</span></span>
          </span>
        </a>
        <p>D&amp;C Tech Solution is a professional software development agency delivering websites, web applications, and mobile products for businesses, startups, and institutions across India and beyond.</p>
        <div class="footer-socials" aria-label="Social media links">
          <a href="#" class="social-link" aria-label="Twitter / X" title="Twitter">𝕏</a>
          <a href="#" class="social-link" aria-label="LinkedIn"    title="LinkedIn">in</a>
          <a href="#" class="social-link" aria-label="Instagram"   title="Instagram">ig</a>
          <a href="#" class="social-link" aria-label="GitHub"      title="GitHub">gh</a>
        </div>
      </div>

      <!-- Company -->
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="about.php">About Us</a></li>
          <li><a href="services.php">Our Services</a></li>
          <li><a href="portfolio.php">Portfolio</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="services.php">Website Development</a></li>
          <li><a href="services.php">Web Application Development</a></li>
          <li><a href="services.php">Mobile App Development</a></li>
          <li><a href="services.php">Maintenance &amp; Support</a></li>
          <li><a href="services.php">Custom Business Solutions</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="footer-col">
        <h4>Get In Touch</h4>
        <ul>
          <li><a href="mailto:dctechsolution147@gmail.com">📧 dctechsolution147@gmail.com</a></li>
          <li><a href="https://wa.me/919315070356" target="_blank" rel="noopener">💬 WhatsApp Us</a></li>
          <li><a href="#">📍 India</a></li>
          <li><a href="contact.php">📋 Request a Quote</a></li>
        </ul>
      </div>

    </div><!-- /footer-grid -->

    <hr class="divider" />

    <div class="footer-bottom">
      <p>© <?= $currentYear ?> D&C Tech Solution. All rights reserved.</p>
      <p>Developed by <a href="index.php">D&C Tech Solution</a> · Founded by <strong>Dinesh Baghel</strong></p>
      <p style="color: var(--text-muted); font-size: 0.8rem;">Made with ❤️ in India 🇮🇳</p>
    </div>

  </div>
</footer>

<!-- ===== FLOATING WHATSAPP BUTTON =====
     To change the number: update the href below.
     Format: https://wa.me/91XXXXXXXXXX
     Replace XXXXXXXXXX with the 10-digit Indian mobile number.
     ===================================== -->
<a
  id="waFloatBtn"
  href="https://wa.me/919315070356"
  target="_blank"
  rel="noopener noreferrer"
  class="wa-float"
  aria-label="Chat with us on WhatsApp"
  title="Chat on WhatsApp"
  draggable="false"
>
  <!-- WhatsApp SVG Icon -->
  <svg class="wa-icon" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M16 3C9.373 3 4 8.373 4 15c0 2.385.668 4.61 1.822 6.502L4 29l7.697-1.797A12.93 12.93 0 0 0 16 28c6.627 0 12-5.373 12-12S22.627 3 16 3z" fill="#fff" opacity=".15"/>
    <path d="M16 4.5C9.924 4.5 5 9.424 5 15.5c0 2.29.69 4.42 1.874 6.19L5.5 27l5.47-1.432A11.44 11.44 0 0 0 16 26.5c6.076 0 11-4.924 11-11S22.076 4.5 16 4.5zm5.906 15.422c-.248.697-1.457 1.332-2.006 1.418-.513.08-1.16.114-1.873-.117a17.1 17.1 0 0 1-1.695-.626c-2.98-1.287-4.927-4.27-5.076-4.47-.148-.2-1.207-1.607-1.207-3.065 0-1.457.765-2.175 1.036-2.472.27-.296.59-.37.787-.37.198 0 .395.002.567.01.182.01.426-.069.666.508.248.594.843 2.052.916 2.2.074.148.123.322.025.52-.1.198-.148.322-.297.495-.148.173-.312.387-.445.52-.149.148-.303.308-.13.604.173.297.768 1.267 1.65 2.053 1.132 1.01 2.087 1.322 2.384 1.47.297.148.47.124.643-.074.173-.198.74-.864.938-1.16.198-.297.395-.247.666-.148.272.1 1.728.815 2.025.963.297.148.494.222.567.346.073.124.073.716-.175 1.415z" fill="#fff"/>
  </svg>
  <!-- Ping pulse ring -->
  <span class="wa-ping" aria-hidden="true"></span>
</a>

<!-- Scripts -->
<script src="script.js"></script>
</body>
</html>
