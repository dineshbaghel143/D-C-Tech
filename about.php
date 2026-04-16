<?php
/**
 * about.php — D&C Tech Solution About Page
 */
$pageTitle = 'About Us';
$pageDesc  = 'Learn about D&C Tech Solution — a modern software development studio founded by Dinesh Baghel. Our mission, vision, and values.';
include 'header.php';
?>

<main>

<!-- ===== ABOUT HERO ===== -->
<section class="about-hero" aria-labelledby="about-heading">
  <div class="page-hero-bg" aria-hidden="true"></div>
  <div class="hero-glow-1" aria-hidden="true"></div>
  <div class="container">
    <div class="section-label" style="justify-content:center;">Our Story</div>
    <h1 class="section-title" id="about-heading" style="font-size:clamp(2.2rem,5vw,3.5rem); text-align:center;">
      A Software Agency Built to <span class="accent">Deliver Results</span>
    </h1>
    <p class="section-sub" style="margin: 0 auto; text-align:center; font-size:1.15rem;">
      D&amp;C Tech Solution is a professional software development agency specialising in
      websites, web applications, and mobile products — built for businesses that take
      their digital presence seriously.
    </p>
  </div>
</section>

<!-- ===== INTRO SECTION ===== -->
<section aria-labelledby="intro-heading">
  <div class="container">
    <div class="about-grid">

      <!-- Visual side -->
      <div class="about-img-wrap reveal-left">
        <div class="about-img-box" aria-hidden="true"><span>🚀</span></div>
        <div class="about-img-badge">
          <div class="num" data-count="30" data-suffix="+">30+</div>
          <div class="lbl">Projects Delivered</div>
        </div>
      </div>

      <!-- Text side -->
      <div class="reveal-right reveal-delay-2">
        <div class="section-label">Who We Are</div>
        <h2 class="section-title" id="intro-heading" style="font-size:clamp(1.8rem,3vw,2.4rem);">
          Your Dedicated <span class="accent">Software Development Partner</span>
        </h2>
        <p style="color:var(--text-secondary); line-height:1.8; margin-bottom:20px;">
          D&amp;C Tech Solution is a professional software agency founded by
          <strong style="color:var(--text-primary);">Dinesh Baghel</strong> with a clear mandate:
          deliver production-grade digital products to businesses, institutions, and creators
          who need a reliable technical partner — without the enterprise price tag.
        </p>
        <p style="color:var(--text-secondary); line-height:1.8; margin-bottom:32px;">
          We work with startups launching their first product, established businesses
          modernising their online presence, and organisations that need custom digital
          tools built to last. Whether it's a business website, a web application, or a
          mobile app, we bring the same rigorous engineering and design standards to every
          engagement.
        </p>
        <a href="contact.php" class="btn btn-primary">Discuss Your Project ↗</a>
      </div>

    </div>
  </div>
</section>

<!-- ===== MISSION & VISION ===== -->
<section style="background: var(--bg-secondary);" aria-labelledby="mv-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:56px;">
      <div class="section-label">Our Direction</div>
      <h2 class="section-title" id="mv-heading">Mission &amp; <span class="accent">Vision</span></h2>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:28px;" class="values-grid">
      <div class="value-card reveal reveal-delay-1" style="padding:36px; border-radius:var(--radius-lg);">
        <div style="font-size:2rem; margin-bottom:16px;">🎯</div>
        <h3 style="font-family:var(--font-display); font-size:1.2rem; font-weight:800; margin-bottom:12px; color:var(--cyan);">Our Mission</h3>
        <p style="color:var(--text-secondary); line-height:1.8;">
          To be the most dependable software development partner for startups, SMBs, and
          organisations across India — delivering technically sound, visually polished,
          and commercially impactful digital products on every engagement.
        </p>
      </div>

      <div class="value-card reveal reveal-delay-2" style="padding:36px; border-radius:var(--radius-lg);">
        <div style="font-size:2rem; margin-bottom:16px;">🔭</div>
        <h3 style="font-family:var(--font-display); font-size:1.2rem; font-weight:800; margin-bottom:12px; color:var(--cyan);">Our Vision</h3>
        <p style="color:var(--text-secondary); line-height:1.8;">
          To grow into India's most trusted independent software agency — recognised not
          for scale, but for consistency, craftsmanship, and the measurable success of
          the businesses we build for.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ===== BRAND VALUES ===== -->
<section aria-labelledby="values-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:56px;">
      <div class="section-label">What We Stand For</div>
      <h2 class="section-title" id="values-heading">Our Core <span class="accent">Values</span></h2>
    </div>

    <div class="values-grid">
      <?php
      $values = [
        ['🧹', 'Clean Code',       'We write structured, well-documented code that your future developer will inherit without frustration.'],
        ['🤝', 'Client-First',     'We treat your project as our own. Every decision is made with your business outcomes in mind.'],
        ['💡', 'Practical Innovation', 'We adopt technologies that are proven and relevant — not bleeding-edge experiments on your budget.'],
        ['🔐', 'Full Transparency', 'Scope, timelines, and costs are agreed upfront. No scope creep surprises, no ambiguous deliverables.'],
        ['⚡', 'Quality at Pace',  'We maintain rigorous quality standards without sacrificing momentum. Speed and excellence coexist here.'],
        ['📈', 'Built to Scale',   'Every product is architected to handle growth — in users, features, and data — without a full rewrite.'],
      ];
      foreach ($values as $i => [$icon, $title, $desc]):
      ?>
      <div class="value-card reveal reveal-delay-<?= ($i % 5) + 1 ?>">
        <div style="font-size:1.5rem; margin-bottom:12px;" aria-hidden="true"><?= $icon ?></div>
        <h4><?= htmlspecialchars($title) ?></h4>
        <p><?= htmlspecialchars($desc) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== WHY TRUST US ===== -->
<section style="background: var(--bg-secondary);" aria-labelledby="trust-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:56px;">
      <div class="section-label">Trust &amp; Credibility</div>
      <h2 class="section-title" id="trust-heading">Why Clients <span class="accent">Keep Coming Back</span></h2>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap:24px;">
      <?php
      $trust = [
        ['✅', 'Defined Scope & Process',  'Every engagement begins with a documented brief. What we build, when we deliver, and what it costs — all agreed in writing before work begins.'],
        ['📋', 'Structured Communication', 'Regular progress updates, milestone check-ins, and an open line of communication throughout. You are never left guessing.'],
        ['📞', 'Genuinely Accessible',     'We are reachable via WhatsApp, email, or call — and we respond promptly. No ticketing queues, no 48-hour waits.'],
        ['🔄', 'Collaborative Revision',   'We iterate alongside you. Feedback is welcomed at every stage, and we don\'t consider a project done until you do.'],
        ['🛡️', 'Security & Reliability',  'Input validation, secure authentication, and regular backups are standard practice — not optional add-ons.'],
        ['🌐', 'Longevity-Focused Tech',   'We select technologies with proven stability and long support lifecycles, protecting your investment over time.'],
      ];
      foreach ($trust as $i => [$icon, $title, $desc]):
      ?>
      <div class="why-card reveal reveal-delay-<?= ($i % 5) + 1 ?>">
        <div class="why-icon" aria-hidden="true"><?= $icon ?></div>
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($desc) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== FOUNDER SECTION ===== -->
<section class="founder-section" aria-labelledby="founder-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:56px;">
      <div class="section-label">Leadership</div>
      <h2 class="section-title" id="founder-heading">Meet the <span class="accent">Founder</span></h2>
    </div>

    <div class="founder-card reveal-scale">
      <div class="founder-avatar" aria-label="Dinesh Baghel initials">DB</div>
      <div class="founder-info">
        <h3>Dinesh Baghel</h3>
        <div class="role">Founder &amp; Lead Developer · D&amp;C Tech Solution, India 🇮🇳</div>
        <p>
          Dinesh is a full-stack developer and the technical lead behind every D&amp;C Tech Solution
          project. He founded the agency with a focused objective: to give businesses access to
          professional-grade software development with genuine accountability and transparent
          delivery. With hands-on expertise across web, mobile, and application development,
          Dinesh is involved at every stage — from technical architecture to final delivery — ensuring
          that quality is never delegated away.
        </p>
        <div style="display:flex; gap:12px; margin-top:20px; flex-wrap:wrap;">
          <a href="contact.php" class="btn btn-primary btn-sm">Start a Project ↗</a>
          <a href="#" class="btn btn-outline btn-sm">LinkedIn →</a>
        </div>
      </div>
    </div>

  </div>
</section>

</main>

<?php include 'footer.php'; ?>
