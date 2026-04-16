<?php
/**
 * index.php — D&C Tech Solution Homepage
 */
$pageTitle = 'Building Powerful Websites & Mobile Apps';
$pageDesc  = 'D&C Tech Solution helps businesses, startups, and local brands grow with modern websites, scalable apps, and smart digital solutions. Founded by Dinesh Baghel, India.';
include 'header.php';
?>

<!-- ===== HERO ===== -->
<main>
<section class="hero" id="hero" aria-label="Hero section">

  <!-- Animated background canvas -->
  <canvas id="heroCanvas" style="position:absolute;inset:0;width:100%;height:100%;z-index:0;opacity:0.6;" aria-hidden="true"></canvas>

  <!-- Glow orbs -->
  <div class="hero-glow-1" aria-hidden="true"></div>
  <div class="hero-glow-2" aria-hidden="true"></div>
  <div class="hero-glow-3" aria-hidden="true"></div>

  <!-- Orbit rings (desktop) -->
  <div class="hero-orbits" aria-hidden="true">
    <div class="orbit-ring"><div class="orbit-dot"></div></div>
    <div class="orbit-ring"><div class="orbit-dot"></div></div>
    <div class="orbit-ring"><div class="orbit-dot"></div></div>
  </div>

  <div class="container">
    <div class="hero-content">

      <!-- Badge -->
      <div class="hero-badge">
        <span class="dot"></span>
        Now accepting new clients for <?= date('Y') ?>
      </div>

      <!-- Title -->
      <h1 class="hero-title">
        We Design, Build &amp;<br>
        <span class="gradient-text" id="typedText">Launch</span><br>
        Your Digital Product
      </h1>

      <p class="hero-sub">
        D&amp;C Tech Solution is a professional software agency delivering high-performance
        websites, web applications, and mobile apps — built to grow your business.
      </p>

      <div class="hero-btns">
        <a href="contact.php" class="btn btn-primary">Start Your Project ↗</a>
        <a href="portfolio.php" class="btn btn-outline">View Our Work →</a>
      </div>

      <!-- Stats -->
      <div class="hero-stats">
        <div>
          <div class="hero-stat-num"><span data-count="30" data-suffix="+">0+</span></div>
          <div class="hero-stat-label">Projects Delivered</div>
        </div>
        <div>
          <div class="hero-stat-num"><span data-count="100" data-suffix="%">0%</span></div>
          <div class="hero-stat-label">Client Satisfaction</div>
        </div>
        <div>
          <div class="hero-stat-num"><span data-count="3" data-suffix="+">0+</span></div>
          <div class="hero-stat-label">Years Experience</div>
        </div>
      </div>

    </div><!-- /hero-content -->
  </div>

  <!-- Scroll indicator -->
  <div class="scroll-indicator" aria-hidden="true">
    <div class="scroll-line"></div>
    <span>Scroll</span>
  </div>

</section>

<!-- ===== WHY CHOOSE US ===== -->
<section aria-labelledby="why-heading">
  <div class="container">
    <div class="reveal">
      <div class="section-label">Why Us</div>
      <h2 class="section-title" id="why-heading">Why Businesses Choose <span class="accent">D&amp;C Tech Solution</span></h2>
      <p class="section-sub">We deliver more than code — we deliver outcomes. Every project is built with performance, long-term scalability, and your success in mind.</p>
    </div>

    <div class="why-grid">
      <?php
      $whyItems = [
        ['⚡', 'On-Time Delivery',        'Clear milestones, honest timelines, and disciplined execution — your project ships when we say it will.'],
        ['💰', 'Transparent Pricing',     'No hidden costs, no vague estimates. You receive a detailed quote before a single line of code is written.'],
        ['🎨', 'Polished UI/UX Design',   'Interfaces designed for clarity and conversion — not just aesthetics. We build products users actually enjoy using.'],
        ['🔒', 'Security-First Backend',  'Authentication, validation, and data protection are built into every layer from day one, not added later.'],
        ['📱', 'Fully Responsive',        'Flawless experience across every device and screen size — tested on mobile, tablet, and desktop.'],
        ['🚀', 'Scalable Architecture',   'Clean, documented code built to grow. Adding features or scaling users never requires a full rebuild.'],
      ];
      foreach ($whyItems as $i => [$icon, $title, $desc]):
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

<!-- ===== SERVICES PREVIEW ===== -->
<section style="background: var(--bg-secondary);" aria-labelledby="services-preview-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom: 56px;">
      <div class="section-label">What We Build</div>
      <h2 class="section-title" id="services-preview-heading">End-to-End <span class="accent">Development Services</span></h2>
      <p class="section-sub" style="margin:0 auto;">From a professional business website to a fully custom web or mobile application — we handle the entire product lifecycle.</p>
    </div>

    <div class="services-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px,1fr));">
      <?php
      $services = [
        ['🌐', 'Website Development',     'Custom-built business websites, landing pages, and institutional portals — optimised for speed, SEO, and conversions.'],
        ['⚙️', 'Web App Development',     'Scalable web applications, admin dashboards, and business automation tools engineered for real-world workflows.'],
        ['📱', 'Mobile App Development',  'Cross-platform Android and hybrid apps using Capacitor — native performance at a startup-friendly cost.'],
        ['🛠️', 'Maintenance & Support',  'Proactive upkeep, security patches, performance monitoring, and rapid bug resolution — long after launch.'],
      ];
      foreach ($services as $i => [$icon, $title, $desc]):
      ?>
      <div class="service-card reveal reveal-delay-<?= $i + 1 ?>">
        <div class="service-icon" aria-hidden="true"><?= $icon ?></div>
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($desc) ?></p>
        <a href="services.php" class="btn btn-outline btn-sm">Learn More →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== TECH STACK ===== -->
<section class="tech-section" aria-labelledby="tech-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom: 48px;">
      <div class="section-label">Technology</div>
      <h2 class="section-title" id="tech-heading">Built With <span class="accent">Industry-Standard Tech</span></h2>
    </div>
  </div>

  <?php
  $techs = [
    ['🌐','HTML5'], ['🎨','CSS3'], ['⚡','JavaScript'],
    ['🐘','PHP'],   ['⚛️','React'], ['🔥','Firebase'],
    ['🧩','WordPress'], ['📦','Node.js'], ['🗄️','MySQL'],
    ['📲','Capacitor'], ['🐙','Git'], ['☁️','cPanel Hosting'],
  ];
  // Duplicate for seamless marquee
  $allTechs = array_merge($techs, $techs);
  ?>

  <div class="tech-marquee-wrap" aria-label="Technologies we use">
    <div class="tech-marquee" role="list">
      <?php foreach ($allTechs as [$emoji, $name]): ?>
      <div class="tech-chip" role="listitem">
        <span class="emoji" aria-hidden="true"><?= $emoji ?></span>
        <?= htmlspecialchars($name) ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== PORTFOLIO PREVIEW ===== -->
<section aria-labelledby="portfolio-preview-heading">
  <div class="container">
    <div class="reveal" style="display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:24px; margin-bottom:56px;">
      <div>
        <div class="section-label">Featured Work</div>
        <h2 class="section-title" id="portfolio-preview-heading">Selected <span class="accent">Client Projects</span></h2>
      </div>
      <a href="portfolio.php" class="btn btn-outline">See Full Portfolio →</a>
    </div>

    <div class="portfolio-grid">

      <!-- Project 1 -->
      <div class="project-card reveal-left reveal-delay-1">
        <div class="project-img" style="background: linear-gradient(135deg, rgba(37,99,235,0.15), rgba(6,182,212,0.08));">
          <span aria-hidden="true">🏫</span>
          <div class="project-img-overlay">
            <a href="https://dishainstituteoftechnology.com/" target="_blank" rel="noopener" class="btn btn-primary btn-sm">View Live Site</a>
          </div>
        </div>
        <div class="project-body">
          <div class="project-meta">
            <span class="project-cat">Website</span>
          </div>
          <h3>Disha Institute of Technology</h3>
          <p>Official institutional website with modern responsive layout and a structured academic information system.</p>
          <div class="project-techs">
            <span class="project-tech">HTML5</span>
            <span class="project-tech">CSS3</span>
            <span class="project-tech">PHP</span>
          </div>
          <a href="portfolio.php" class="btn btn-outline btn-sm">View Details →</a>
        </div>
      </div>

      <!-- Project 2 -->
      <div class="project-card reveal-right reveal-delay-2">
        <div class="project-img" style="background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(124,58,237,0.08));">
          <span aria-hidden="true">🕉️</span>
          <div class="project-img-overlay">
            <a href="https://bksharmahanuman.com/" target="_blank" rel="noopener" class="btn btn-primary btn-sm">View Live Site</a>
          </div>
        </div>
        <div class="project-body">
          <div class="project-meta">
            <span class="project-cat">Organization Website</span>
          </div>
          <h3>विश्व ब्रह्मर्षि ब्राह्मण महासभा</h3>
          <p>Community organization website presenting cultural identity, announcements, and structured public communication.</p>
          <div class="project-techs">
            <span class="project-tech">HTML5</span>
            <span class="project-tech">CSS3</span>
            <span class="project-tech">Bilingual UI</span>
          </div>
          <a href="portfolio.php" class="btn btn-outline btn-sm">View Details →</a>
        </div>
      </div>

    </div>
  </div>
</section>

</main>

<?php include 'footer.php'; ?>
