<?php
/**
 * contact.php — D&C Tech Solution Contact Page
 * With PHP-powered form handling + AJAX submission
 */

// Session must be started before any output (before header.php).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Contact Us';
$pageDesc  = 'Get in touch with D&C Tech Solution to start your website or mobile app project. Quick response guaranteed.';
include 'header.php';

// Check status from redirect (non-AJAX fallback)
$statusMsg   = '';
$statusClass = '';
$status = $_GET['status'] ?? '';
if ($status === 'success') {
    $statusMsg   = '✅ Message sent successfully! We\'ll be in touch within 24 hours.';
    $statusClass = 'success';
} elseif ($status === 'error') {
    $statusMsg   = '⚠️ Please check the form and try again.';
    $statusClass = 'error';
} elseif ($status === 'mail_error') {
    $statusMsg   = '⚠️ Message could not be delivered. Please email us directly at dctechsolution147@gmail.com';
    $statusClass = 'error';
}

// Repopulate form on error
$formData   = $_SESSION['form_data']   ?? [];
$formErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_data'], $_SESSION['form_errors']);
?>

<main>

<!-- ===== CONTACT HERO ===== -->
<section class="contact-hero" aria-labelledby="contact-heading">
  <div class="page-hero-bg" aria-hidden="true"></div>
  <div class="hero-glow-1" aria-hidden="true"></div>
  <div class="container">
    <div class="section-label" style="justify-content:center;">Get In Touch</div>
    <h1 class="section-title" id="contact-heading" style="font-size:clamp(2.2rem,5vw,3.5rem); text-align:center;">
      Tell Us About Your <span class="accent">Project</span>
    </h1>
    <p class="section-sub" style="margin:0 auto; text-align:center; font-size:1.15rem;">
      Whether you need a new website, a web application, a mobile app, or a redesign of
      something existing — we're ready to help. Send us a message and we'll respond within
      24 hours with a clear path forward.
    </p>
  </div>
</section>

<!-- ===== CONTACT LAYOUT ===== -->
<section aria-labelledby="contact-form-heading">
  <div class="container">
    <div class="contact-layout">

      <!-- Left: Info -->
      <div class="reveal-left">
        <h2 class="contact-info-title">Let's Start a Conversation</h2>
        <p class="contact-info-sub">
          We work with businesses, institutions, startups, and individual creators across
          India and internationally. If you have a project — whether it's clearly defined
          or still just an idea — reach out. We'll help you shape it into something
          deliverable and impactful. No pressure, no jargon, no sales pitch.
        </p>

        <div class="contact-info-items">

          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">📧</div>
            <div>
              <div class="contact-item-label">Email Us</div>
              <div class="contact-item-value">
                <a href="mailto:dctechsolution147@gmail.com">dctechsolution147@gmail.com</a>
              </div>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">💬</div>
            <div>
              <div class="contact-item-label">WhatsApp</div>
              <div class="contact-item-value">
                <a href="https://wa.me/919315070356" target="_blank" rel="noopener">+91 9315070356</a>
              </div>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">📍</div>
            <div>
              <div class="contact-item-label">Based In</div>
              <div class="contact-item-value">India 🇮🇳 · Serving Globally</div>
            </div>
          </div>

          <div class="contact-item">
            <div class="contact-item-icon" aria-hidden="true">⏱️</div>
            <div>
              <div class="contact-item-label">Response Time</div>
              <div class="contact-item-value">Within 24 hours</div>
            </div>
          </div>

        </div><!-- /contact-info-items -->

        <!-- Social -->
        <div style="margin-top:32px;">
          <p style="color:var(--text-muted); font-size:0.85rem; margin-bottom:16px;">Follow us on social media</p>
          <div class="footer-socials">
            <a href="#" class="social-link" aria-label="Twitter">𝕏</a>
            <a href="#" class="social-link" aria-label="LinkedIn">in</a>
            <a href="#" class="social-link" aria-label="Instagram">ig</a>
            <a href="#" class="social-link" aria-label="GitHub">gh</a>
          </div>
        </div>

      </div><!-- /left -->

      <!-- Right: Form -->
      <div class="reveal-right reveal-delay-2">
        <div class="contact-form-wrap">
          <h2 class="form-title">Send Us a Message</h2>

          <!-- Status message (PHP redirect fallback) -->
          <?php if ($statusMsg): ?>
          <div class="form-message <?= $statusClass ?>" role="alert"><?= htmlspecialchars($statusMsg) ?></div>
          <?php endif; ?>

          <!-- AJAX status message -->
          <div id="formMessage" class="form-message" role="alert" aria-live="polite"></div>

          <form
            id="contactForm"
            action="process_contact.php"
            method="POST"
            novalidate
            aria-label="Contact form"
          >
            <!-- Honeypot (anti-spam) -->
            <div style="display:none;" aria-hidden="true">
              <input type="text" name="website" tabindex="-1" autocomplete="off" />
            </div>

            <div class="form-row">
              <!-- Name -->
              <div class="form-group">
                <label for="name">Full Name <span style="color:#f87171;" aria-label="required">*</span></label>
                <input
                  type="text"
                  id="name"
                  name="name"
                  placeholder="Rahul Sharma"
                  value="<?= htmlspecialchars($formData['name'] ?? '') ?>"
                  required
                  autocomplete="name"
                />
                <?php if (isset($formErrors['name'])): ?>
                <span style="color:#f87171; font-size:0.8rem;" role="alert"><?= htmlspecialchars($formErrors['name']) ?></span>
                <?php endif; ?>
              </div>

              <!-- Email -->
              <div class="form-group">
                <label for="email">Email Address <span style="color:#f87171;" aria-label="required">*</span></label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  placeholder="you@example.com"
                  value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
                  required
                  autocomplete="email"
                />
                <?php if (isset($formErrors['email'])): ?>
                <span style="color:#f87171; font-size:0.8rem;" role="alert"><?= htmlspecialchars($formErrors['email']) ?></span>
                <?php endif; ?>
              </div>
            </div>

            <!-- Phone -->
            <div class="form-group">
              <label for="phone">Phone Number <span style="color:var(--text-muted); font-size:0.8rem;">(optional)</span></label>
              <input
                type="tel"
                id="phone"
                name="phone"
                placeholder="+91 98765 43210"
                value="<?= htmlspecialchars($formData['phone'] ?? '') ?>"
                autocomplete="tel"
              />
              <?php if (isset($formErrors['phone'])): ?>
              <span style="color:#f87171; font-size:0.8rem;" role="alert"><?= htmlspecialchars($formErrors['phone']) ?></span>
              <?php endif; ?>
            </div>

            <!-- Message -->
            <div class="form-group">
              <label for="message">Your Message <span style="color:#f87171;" aria-label="required">*</span></label>
              <textarea
                id="message"
                name="message"
                placeholder="Describe your project — what you need built, your expected timeline, and any budget considerations. The more context you provide, the more precisely we can respond."
                required
                aria-describedby="message-hint"
              ><?= htmlspecialchars($formData['message'] ?? '') ?></textarea>
              <span id="message-hint" style="color:var(--text-muted); font-size:0.78rem;">Include details about your goals, audience, and any existing digital presence.</span>
              <?php if (isset($formErrors['message'])): ?>
              <span style="color:#f87171; font-size:0.8rem; display:block; margin-top:4px;" role="alert"><?= htmlspecialchars($formErrors['message']) ?></span>
              <?php endif; ?>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px;">
              Send Message ↗
            </button>

            <p style="color:var(--text-muted); font-size:0.8rem; text-align:center; margin-top:16px;">
              🔒 Your information is secure and will never be shared.
            </p>

          </form>
        </div><!-- /contact-form-wrap -->
      </div><!-- /right -->

    </div><!-- /contact-layout -->
  </div>
</section>

<!-- ===== FAQ ===== -->
<section style="background:var(--bg-secondary);" aria-labelledby="faq-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:56px;">
      <div class="section-label">Before You Write</div>
      <h2 class="section-title" id="faq-heading">Frequently Asked <span class="accent">Questions</span></h2>
    </div>

    <div style="max-width:720px; margin:0 auto; display:flex; flex-direction:column; gap:16px;">
      <?php
      $faqs = [
        ['What types of projects do you take on?',
         'We handle websites, web applications, mobile apps, redesigns, maintenance contracts, and custom business tools. If it\'s a digital product, we can likely build it — reach out and we\'ll confirm quickly.'],
        ['How long does a typical project take?',
         'A standard business website is typically delivered in 7–14 days. Web applications and mobile apps range from 3–8 weeks depending on scope. All timelines are agreed and documented before work begins.'],
        ['How is pricing determined?',
         'Every project is quoted individually based on your specific requirements — scope, complexity, and timeline. You receive a full breakdown before committing to anything. There are no surprise charges.'],
        ['Do you offer revisions during the project?',
         'Yes. Revisions are included throughout the development process. We share work at key milestones and incorporate your feedback before proceeding to the next phase.'],
        ['Can I reach you on WhatsApp?',
         'Absolutely. WhatsApp is one of the fastest ways to reach us for quick questions or to kick off a project conversation. Use the number listed above or the floating chat button.'],
        ['Do you work with international clients?',
         'Yes. We work with clients across India and internationally. All communication and delivery happens seamlessly over WhatsApp, email, and video calls.'],
      ];
      foreach ($faqs as $i => [$q, $a]):
      ?>
      <div class="why-card reveal reveal-delay-<?= ($i % 4) + 1 ?>" style="padding:24px 28px;">
        <h4 style="font-family:var(--font-display); font-weight:700; font-size:0.95rem; margin-bottom:8px; color:var(--text-primary);">
          <?= htmlspecialchars($q) ?>
        </h4>
        <p style="color:var(--text-secondary); font-size:0.875rem; line-height:1.6; margin:0;">
          <?= htmlspecialchars($a) ?>
        </p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

</main>

<!-- AJAX form submission script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const form    = document.getElementById('contactForm');
  const msgDiv  = document.getElementById('formMessage');

  if (!form) return;

  form.addEventListener('submit', async function(e) {
    e.preventDefault();

    // Honeypot check (client-side)
    if (form.querySelector('[name="website"]').value) return;

    const btn = form.querySelector('[type="submit"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = 'Sending…';
    btn.disabled  = true;

    // Client-side validation
    const name    = form.querySelector('[name="name"]').value.trim();
    const email   = form.querySelector('[name="email"]').value.trim();
    const message = form.querySelector('[name="message"]').value.trim();
    const emailRx = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!name || !email || !message) {
      showMsg('⚠️ Please fill in all required fields.', 'error');
      btn.innerHTML = originalText;
      btn.disabled  = false;
      return;
    }
    if (!emailRx.test(email)) {
      showMsg('⚠️ Please enter a valid email address.', 'error');
      btn.innerHTML = originalText;
      btn.disabled  = false;
      return;
    }

    try {
      const data = new FormData(form);
      const res  = await fetch('process_contact.php', {
        method: 'POST',
        body: data,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const json = await res.json();

      if (json.success) {
        showMsg(json.message, 'success');
        form.reset();
      } else {
        const errText = json.errors
          ? Object.values(json.errors).join(' ')
          : 'Something went wrong. Please try again.';
        showMsg('⚠️ ' + errText, 'error');
      }
    } catch (err) {
      showMsg('⚠️ Network error. Please email us directly at dctechsolution147@gmail.com', 'error');
    }

    btn.innerHTML = originalText;
    btn.disabled  = false;
  });

  function showMsg(text, type) {
    msgDiv.textContent = text;
    msgDiv.className   = 'form-message ' + type;
    msgDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
});
</script>

<?php include 'footer.php'; ?>
