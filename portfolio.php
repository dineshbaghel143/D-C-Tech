<?php
/**
 * portfolio.php — D&C Tech Solution Portfolio Page
 */
$pageTitle = 'Portfolio';
$pageDesc  = 'Explore projects built by D&C Tech Solution — institutional websites, organization portals, and developer portfolios.';
include 'header.php';

// Project data
$projects = [
  [
    'emoji'       => '🏫',
    'category'    => 'Website',
    'title'       => 'Disha Institute of Technology',
    'desc'        => 'Official institutional website built with a modern responsive layout and a structured academic information system. Designed to provide clear navigation for prospective students, faculty, and staff across all departments.',
    'techs'       => ['HTML5', 'CSS3', 'JavaScript', 'PHP', 'Responsive Design'],
    'gradient'    => 'linear-gradient(135deg, rgba(37,99,235,0.15), rgba(6,182,212,0.08))',
    'status'      => 'Live',
    'statusColor' => '#34d399',
    'url'         => 'https://dishainstituteoftechnology.com/',
  ],
  [
    'emoji'       => '🕉️',
    'category'    => 'Organization Website',
    'title'       => 'विश्व ब्रह्मर्षि ब्राह्मण महासभा पंजीकृत',
    'desc'        => 'Community organization website designed to present cultural identity, announcements, and structured public communication. Features a clean bilingual layout tailored for community engagement and informational outreach.',
    'techs'       => ['HTML5', 'CSS3', 'JavaScript', 'PHP', 'Bilingual UI'],
    'gradient'    => 'linear-gradient(135deg, rgba(245,158,11,0.15), rgba(124,58,237,0.08))',
    'status'      => 'Live',
    'statusColor' => '#34d399',
    'url'         => 'https://bksharmahanuman.com/',
  ],
  [
    'emoji'       => '👨‍💻',
    'category'    => 'Personal Portfolio Website',
    'title'       => 'Dinesh Baghel Portfolio',
    'desc'        => 'Professional developer portfolio showcasing projects, skills, and technical capabilities. Built for maximum impact with a modern dark aesthetic, smooth animations, and clear project storytelling.',
    'techs'       => ['HTML5', 'CSS3', 'JavaScript', 'Netlify', 'Responsive Design'],
    'gradient'    => 'linear-gradient(135deg, rgba(6,182,212,0.15), rgba(37,99,235,0.08))',
    'status'      => 'Live',
    'statusColor' => '#34d399',
    'url'         => 'https://dineshbaghel.netlify.app/',
  ],
  [
    'emoji'       => '🧑‍💼',
    'category'    => 'Personal Portfolio Website',
    'title'       => 'Chetan Singh Portfolio',
    'desc'        => 'Modern responsive developer portfolio built for professional presentation and client engagement. Features a clean layout that highlights skills, featured work, and contact information effectively.',
    'techs'       => ['HTML5', 'CSS3', 'JavaScript', 'Netlify', 'Responsive Design'],
    'gradient'    => 'linear-gradient(135deg, rgba(124,58,237,0.15), rgba(16,185,129,0.08))',
    'status'      => 'Live',
    'statusColor' => '#34d399',
    'url'         => 'https://chetansingh17.netlify.app/',
  ],
];
?>

<main>

<!-- ===== PORTFOLIO HERO ===== -->
<section class="portfolio-hero" aria-labelledby="portfolio-heading">
  <div class="page-hero-bg" aria-hidden="true"></div>
  <div class="hero-glow-1" aria-hidden="true"></div>
  <div class="container">
    <div class="section-label" style="justify-content:center;">Our Work</div>
    <h1 class="section-title" id="portfolio-heading" style="font-size:clamp(2.2rem,5vw,3.5rem); text-align:center;">
      Projects We're <span class="accent">Proud Of</span>
    </h1>
    <p class="section-sub" style="margin:0 auto; text-align:center; font-size:1.15rem;">
      Real products built with real care. Each project represents our commitment
      to quality, performance, and user experience.
    </p>
  </div>
</section>

<!-- ===== STATS STRIP ===== -->
<section style="padding:48px 0; background:var(--bg-secondary);" aria-label="Portfolio statistics">
  <div class="container">
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(180px,1fr)); gap:24px;">
      <?php
      $stats = [
        ['30+',    'Projects Delivered'],
        ['4',      'Featured Projects'],
        ['100%',   'Client Satisfaction'],
        ['3+',     'Years Experience'],
      ];
      foreach ($stats as [$num, $label]):
      ?>
      <div style="text-align:center;" class="reveal">
        <div style="font-family:var(--font-display); font-size:2.2rem; font-weight:800; background:var(--gradient-text); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;"><?= $num ?></div>
        <div style="color:var(--text-muted); font-size:0.875rem; margin-top:4px;"><?= htmlspecialchars($label) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== PROJECTS GRID ===== -->
<section aria-labelledby="projects-heading">
  <div class="container">
    <h2 class="sr-only" id="projects-heading">Featured Projects</h2>
    <div class="portfolio-grid">

      <?php foreach ($projects as $i => $p): ?>
      <article class="project-card <?= $i % 2 === 0 ? 'reveal-left' : 'reveal-right' ?> reveal-delay-<?= $i + 1 ?>" aria-labelledby="proj-<?= $i ?>">

        <!-- Project Image -->
        <div class="project-img" style="background: <?= $p['gradient'] ?>;">
          <span style="font-size:5rem;" aria-hidden="true"><?= $p['emoji'] ?></span>
          <div class="project-img-overlay">
            <a href="<?= htmlspecialchars($p['url']) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">View Live Site ↗</a>
          </div>
        </div>

        <!-- Project Body -->
        <div class="project-body">
          <div class="project-meta">
            <span class="project-cat"><?= htmlspecialchars($p['category']) ?></span>
            <span style="display:inline-flex; align-items:center; gap:6px; font-size:0.8rem; font-weight:500; color:<?= $p['statusColor'] ?>;">
              <span style="width:6px; height:6px; border-radius:50%; background:<?= $p['statusColor'] ?>; display:inline-block; animation:pulse 2s ease infinite;"></span>
              <?= htmlspecialchars($p['status']) ?>
            </span>
          </div>

          <h3 id="proj-<?= $i ?>"><?= htmlspecialchars($p['title']) ?></h3>
          <p><?= htmlspecialchars($p['desc']) ?></p>

          <div class="project-techs" role="list" aria-label="Technologies used">
            <?php foreach ($p['techs'] as $tech): ?>
            <span class="project-tech" role="listitem"><?= htmlspecialchars($tech) ?></span>
            <?php endforeach; ?>
          </div>

          <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a href="contact.php" class="btn btn-primary btn-sm">Build Something Similar ↗</a>
            <a href="<?= htmlspecialchars($p['url']) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Visit Live Site →</a>
          </div>
        </div>

      </article>
      <?php endforeach; ?>

    </div><!-- /portfolio-grid -->

    <!-- More projects coming notice -->
    <div class="reveal" style="text-align:center; margin-top:64px; padding:48px; background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius-lg);">
      <div style="font-size:2.5rem; margin-bottom:16px;" aria-hidden="true">🚧</div>
      <h3 style="font-family:var(--font-display); font-weight:800; font-size:1.3rem; margin-bottom:12px;">More Projects Coming Soon</h3>
      <p style="color:var(--text-secondary); max-width:460px; margin:0 auto 24px;">
        We're constantly building. New client projects and in-house products are launching soon — stay tuned or follow us on social media.
      </p>
      <a href="contact.php" class="btn btn-primary">Be Our Next Project ↗</a>
    </div>

  </div>
</section>

<!-- ===== TESTIMONIALS PLACEHOLDER ===== -->
<section style="background:var(--bg-secondary);" aria-labelledby="testimonials-heading">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:48px;">
      <div class="section-label">Client Feedback</div>
      <h2 class="section-title" id="testimonials-heading">What Clients <span class="accent">Say</span></h2>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px,1fr)); gap:24px;">
      <?php
      $testimonials = [
        ['"D&C Tech Solution delivered our project on time and with exactly the quality we expected. Dinesh is incredibly responsive and professional."', 'Client — Mobile App Project'],
        ['"The website they built for our business looked stunning and performed perfectly from day one. Highly recommended!"', 'Client — Business Website'],
        ['"Affordable, fast, and high quality. D&C Tech Solution is our go-to partner for all things digital."', 'Client — Web App Project'],
      ];
      foreach ($testimonials as $i => [$quote, $by]):
      ?>
      <div class="why-card reveal reveal-delay-<?= $i + 1 ?>" style="padding:32px;">
        <div style="font-size:1.5rem; color:var(--cyan); margin-bottom:16px; font-family:serif; line-height:1;">❝</div>
        <p style="color:var(--text-secondary); line-height:1.7; margin-bottom:20px; font-style:italic;"><?= htmlspecialchars($quote) ?></p>
        <div style="font-family:var(--font-display); font-weight:700; font-size:0.85rem; color:var(--text-primary);">— <?= htmlspecialchars($by) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

</main>

<?php include 'footer.php'; ?>
