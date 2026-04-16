<?php
/**
 * services.php — D&C Tech Solution Services Page
 */
$pageTitle = 'Our Services';
$pageDesc  = 'Website development, mobile app development, web apps, maintenance and custom business solutions by D&C Tech Solution.';
include 'header.php';

// Service data
$services = [
  [
    'icon'  => '🌐',
    'title' => 'Website Development',
    'desc'  => 'We build fast, SEO-optimised, and visually authoritative websites that establish credibility and convert visitors into clients. From institutional portals to business showcase sites, every website is custom-built — no templates, no shortcuts.',
    'tags'  => ['Business Websites', 'Institutional Portals', 'Landing Pages', 'Portfolio Sites', 'PHP & MySQL', 'SEO-Ready'],
    'color' => 'rgba(37,99,235',
  ],
  [
    'icon'  => '⚙️',
    'title' => 'Web Application Development',
    'desc'  => 'We engineer scalable web applications that replace manual processes and give your team real operational leverage. Whether it\'s a client portal, admin system, or data dashboard — we build for reliability, security, and long-term maintainability.',
    'tags'  => ['Admin Panels', 'Client Portals', 'Business Dashboards', 'CRM & ERP Modules', 'REST APIs', 'React'],
    'color' => 'rgba(6,182,212',
  ],
  [
    'icon'  => '📱',
    'title' => 'Mobile App Development',
    'desc'  => 'We develop cross-platform mobile applications using Capacitor and hybrid frameworks — delivering a native-grade experience on Android without the cost of a separate native codebase. Ideal for businesses expanding to mobile.',
    'tags'  => ['Android Apps', 'Hybrid Apps', 'Capacitor', 'Offline-First', 'Firebase', 'PWA'],
    'color' => 'rgba(124,58,237',
  ],
  [
    'icon'  => '🛠️',
    'title' => 'Maintenance & Technical Support',
    'desc'  => 'A launched product still needs care. We provide structured maintenance — security updates, performance optimisation, content changes, and bug resolution — ensuring your platform remains fast, secure, and fully operational.',
    'tags'  => ['Security Patches', 'Performance Tuning', 'Bug Resolution', 'Content Updates', 'Hosting & Backups', 'Uptime Monitoring'],
    'color' => 'rgba(16,185,129',
  ],
  [
    'icon'  => '💼',
    'title' => 'Custom Business Solutions',
    'desc'  => 'Not every business fits an off-the-shelf product. We design and build bespoke digital tools — booking systems, school management portals, inventory trackers, e-commerce platforms — precisely scoped to your operational requirements.',
    'tags'  => ['Booking Systems', 'School Portals', 'Inventory Management', 'E-commerce', 'WordPress Custom', 'Workflow Automation'],
    'color' => 'rgba(245,158,11',
  ],
];
?>

<main>

<!-- ===== SERVICES HERO ===== -->
<section class="services-hero" aria-labelledby="services-heading">
  <div class="page-hero-bg" aria-hidden="true"></div>
  <div class="hero-glow-1" aria-hidden="true"></div>
  <div class="container">
    <div class="section-label" style="justify-content:center;">What We Offer</div>
    <h1 class="section-title" id="services-heading" style="font-size:clamp(2.2rem,5vw,3.5rem); text-align:center;">
      Professional Software Services <span class="accent">From Brief to Launch</span>
    </h1>
    <p class="section-sub" style="margin:0 auto; text-align:center; font-size:1.15rem;">
      We handle the complete development lifecycle — strategy, design, engineering, and
      post-launch support — so you can focus on running your business.
    </p>
  </div>
</section>

<!-- ===== SERVICES GRID ===== -->
<section aria-labelledby="services-list-heading">
  <div class="container">
    <h2 class="sr-only" id="services-list-heading">All Services</h2>
    <div class="services-grid">
      <?php foreach ($services as $i => $service): ?>
      <article class="service-card reveal reveal-delay-<?= ($i % 4) + 1 ?>" aria-labelledby="service-<?= $i ?>">
        <div class="service-icon" aria-hidden="true"><?= $service['icon'] ?></div>
        <h3 id="service-<?= $i ?>"><?= htmlspecialchars($service['title']) ?></h3>
        <p><?= htmlspecialchars($service['desc']) ?></p>
        <div class="service-tags" role="list" aria-label="Technologies and features">
          <?php foreach ($service['tags'] as $tag): ?>
          <span class="service-tag" role="listitem"><?= htmlspecialchars($tag) ?></span>
          <?php endforeach; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== PROCESS SECTION ===== -->
<section style="background: var(--bg-secondary);" aria-labelledby="process-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:64px;">
      <div class="section-label">How We Work</div>
      <h2 class="section-title" id="process-heading">A Process Built for <span class="accent">Clarity &amp; Results</span></h2>
      <p class="section-sub" style="margin:0 auto;">We follow a disciplined engagement model that keeps every project on scope, on budget, and on time.</p>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px,1fr)); gap:0; position:relative;">
      <?php
      $steps = [
        ['01', '💬', 'Requirements &amp; Discovery',  'We begin with a structured briefing to understand your business objectives, technical requirements, and project constraints — no assumptions.'],
        ['02', '📐', 'Proposal &amp; Agreement',      'You receive a clear, itemised proposal covering deliverables, timelines, and pricing. Work begins only once everything is agreed and documented.'],
        ['03', '🎨', 'Design, Build &amp; Review',    'We develop iteratively, sharing previews at key milestones. You retain visibility and input throughout the entire build phase.'],
        ['04', '🚀', 'Launch &amp; Ongoing Support',  'We manage a smooth deployment and remain available post-launch for support, updates, and future feature development.'],
      ];
      foreach ($steps as $i => [$num, $icon, $title, $desc]):
      ?>
      <div class="why-card reveal reveal-delay-<?= $i + 1 ?>" style="border-radius:0; border-right:none; border-bottom:none; <?= $i === 0 ? 'border-radius: var(--radius-lg) 0 0 0;' : '' ?> <?= $i === count($steps)-1 ? 'border-right:1px solid var(--border); border-radius:0 var(--radius-lg) var(--radius-lg) 0;' : '' ?>">
        <div style="font-family:var(--font-display); font-size:0.75rem; font-weight:800; color:var(--cyan); letter-spacing:0.1em; margin-bottom:12px;"><?= $num ?></div>
        <div class="why-icon" aria-hidden="true"><?= $icon ?></div>
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($desc) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== PRICING NOTE ===== -->
<section aria-labelledby="pricing-heading">
  <div class="container">
    <div class="cta-banner reveal" style="margin:0;">
      <h2 id="pricing-heading">Project-Based <span class="accent">Transparent Pricing</span></h2>
      <p style="max-width:560px; margin:0 auto 32px;">
        Every project is scoped and quoted individually — based on your actual requirements,
        not arbitrary packages. You see the full cost breakdown before committing to anything.
        No retainers, no hidden fees.
      </p>
      <div class="cta-btns">
        <a href="contact.php" class="btn btn-primary">Request a Free Quote ↗</a>
        <a href="portfolio.php" class="btn btn-outline">Review Our Work First</a>
      </div>
    </div>
  </div>
</section>

</main>

<?php include 'footer.php'; ?>
