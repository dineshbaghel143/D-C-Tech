/* ============================================
   RishiVerse Labs — script.js
   DUAL THEME + PREMIUM ANIMATIONS v3.0
   ============================================ */

'use strict';

/* ============================================
   THEME SYSTEM
   Runs immediately (before DOMContentLoaded)
   to prevent any theme flash.
   ============================================ */

const THEME_KEY    = 'rvl-theme';
const DEFAULT_THEME = 'light';

/**
 * Read saved theme or fall back to default.
 * The <script> in <head> already sets data-theme on <html>
 * before the page renders. This function syncs the toggle UI.
 */
function getSavedTheme() {
  try {
    return localStorage.getItem(THEME_KEY) || DEFAULT_THEME;
  } catch {
    return DEFAULT_THEME;
  }
}

function saveTheme(theme) {
  try { localStorage.setItem(THEME_KEY, theme); } catch {}
}

function applyTheme(theme, animate = true) {
  const html = document.documentElement;

  if (animate) {
    // Add transition class, then switch, then remove after animation
    html.classList.add('theme-transition');
    html.setAttribute('data-theme', theme);
    // Brief timeout to let browser paint transition end
    setTimeout(() => html.classList.remove('theme-transition'), 500);
  } else {
    html.setAttribute('data-theme', theme);
  }

  saveTheme(theme);

  // Update all toggle button aria-labels
  document.querySelectorAll('#themeToggle, #themeToggleMobile').forEach(btn => {
    btn.setAttribute('aria-label',
      theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
    );
    btn.setAttribute('title',
      theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
    );
  });

  // Update canvas particle colors
  updateCanvasTheme(theme);
}

function toggleTheme() {
  const current = document.documentElement.getAttribute('data-theme') || DEFAULT_THEME;
  const next = current === 'dark' ? 'light' : 'dark';
  applyTheme(next, true);
}

// ---- Init toggle buttons once DOM is ready ----
function initThemeToggle() {
  const btn1 = document.getElementById('themeToggle');
  const btn2 = document.getElementById('themeToggleMobile');

  [btn1, btn2].forEach(btn => {
    if (!btn) return;
    btn.addEventListener('click', toggleTheme);
  });

  // Set initial aria-label
  const current = getSavedTheme();
  [btn1, btn2].forEach(btn => {
    if (!btn) return;
    btn.setAttribute('aria-label',
      current === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
    );
  });
}

/* ============================================
   SCROLL PROGRESS BAR
   ============================================ */
(function initScrollProgress() {
  const bar = document.createElement('div');
  bar.id = 'scrollProgress';
  document.body.prepend(bar);

  window.addEventListener('scroll', () => {
    const scrollTop  = window.scrollY;
    const docHeight  = document.documentElement.scrollHeight - window.innerHeight;
    const pct = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    bar.style.width = pct + '%';
  }, { passive: true });
})();

/* ============================================
   CURSOR GLOW FOLLOWER (desktop only)
   ============================================ */
(function initCursorGlow() {
  if (window.matchMedia('(max-width: 1024px)').matches) return;

  const glow = document.createElement('div');
  glow.id = 'cursorGlow';
  document.body.appendChild(glow);

  let mouseX = 0, mouseY = 0;
  let glowX = 0, glowY = 0;
  let visible = false;

  document.addEventListener('mousemove', (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    if (!visible) { glow.style.opacity = '1'; visible = true; }
  }, { passive: true });

  document.addEventListener('mouseleave', () => {
    glow.style.opacity = '0'; visible = false;
  });

  function tick() {
    glowX += (mouseX - glowX) * 0.1;
    glowY += (mouseY - glowY) * 0.1;
    glow.style.left = glowX + 'px';
    glow.style.top  = glowY + 'px';
    requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);
})();

/* ============================================
   NAVBAR — scroll + active link
   ============================================ */
const navbar = document.getElementById('navbar');
if (navbar) {
  if (window.scrollY > 40) navbar.classList.add('scrolled');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
  }, { passive: true });
}

(function setActiveLink() {
  const path = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-links a, .mobile-menu a').forEach(link => {
    const href = link.getAttribute('href');
    if (href && (href === path || (path === '' && href === 'index.php'))) {
      link.classList.add('active');
    }
  });
})();

/* ============================================
   HAMBURGER + MOBILE MENU
   ============================================ */
const hamburger  = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');

if (hamburger && mobileMenu) {
  hamburger.addEventListener('click', () => {
    const isOpen = mobileMenu.classList.toggle('open');
    hamburger.classList.toggle('open', isOpen);
    hamburger.setAttribute('aria-expanded', isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
  });

  mobileMenu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
      hamburger.classList.remove('open');
      hamburger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    });
  });

  document.addEventListener('click', (e) => {
    if (
      mobileMenu.classList.contains('open') &&
      !mobileMenu.contains(e.target) &&
      !hamburger.contains(e.target)
    ) {
      mobileMenu.classList.remove('open');
      hamburger.classList.remove('open');
      hamburger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    }
  });
}

/* ============================================
   SCROLL REVEAL — IntersectionObserver
   ============================================ */
function initReveal() {
  const targets = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
  if (!targets.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -48px 0px' });

  targets.forEach(el => observer.observe(el));
}

/* ============================================
   AUTO-STAGGER GRID CHILDREN
   ============================================ */
function initAutoStagger() {
  document.querySelectorAll('.why-grid, .values-grid').forEach(grid => {
    Array.from(grid.children).forEach((child, i) => {
      if (!child.classList.contains('reveal') && !child.classList.contains('reveal-left')) {
        child.classList.add('reveal');
        child.classList.add(`reveal-delay-${Math.min(i % 6 + 1, 6)}`);
      }
    });
  });
}

/* ============================================
   COUNTER ANIMATION — triggered by scroll
   ============================================ */
function initCounters() {
  const counters = document.querySelectorAll('[data-count]');
  if (!counters.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el     = entry.target;
        const target = parseInt(el.getAttribute('data-count'), 10);
        const suffix = el.dataset.suffix || '';
        const dur    = 1600;
        const start  = performance.now();
        const easeOut = t => 1 - Math.pow(1 - t, 3);

        function tick(now) {
          const progress = Math.min((now - start) / dur, 1);
          el.textContent = Math.round(easeOut(progress) * target) + suffix;
          if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
        observer.unobserve(el);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(c => observer.observe(c));
}

/* ============================================
   HERO PARALLAX
   ============================================ */
function initHeroParallax() {
  const heroContent = document.querySelector('.hero-content');
  const heroGlows   = document.querySelectorAll('.hero-glow-1, .hero-glow-2, .hero-glow-3');
  if (!heroContent) return;

  let ticking = false;
  window.addEventListener('scroll', () => {
    if (!ticking) {
      requestAnimationFrame(() => {
        const y = window.scrollY;
        heroContent.style.transform = `translateY(${y * 0.12}px)`;
        heroGlows.forEach((glow, i) => {
          const speed = [0.07, 0.05, 0.09][i] || 0.07;
          glow.style.transform = `translateY(${y * speed}px)`;
        });
        ticking = false;
      });
      ticking = true;
    }
  }, { passive: true });
}

/* ============================================
   ORB MOUSE PARALLAX (hero)
   ============================================ */
function initOrbParallax() {
  const hero = document.querySelector('.hero');
  if (!hero || window.matchMedia('(hover: none)').matches) return;

  const glow1 = hero.querySelector('.hero-glow-1');
  const glow2 = hero.querySelector('.hero-glow-2');
  const glow3 = hero.querySelector('.hero-glow-3');

  hero.addEventListener('mousemove', (e) => {
    const rect = hero.getBoundingClientRect();
    const mx = (e.clientX - rect.left) / rect.width  - 0.5;
    const my = (e.clientY - rect.top)  / rect.height - 0.5;

    if (glow1) glow1.style.transform = `translate(${mx * 28}px, ${my * 20}px)`;
    if (glow2) glow2.style.transform = `translate(${-mx * 20}px, ${-my * 14}px)`;
    if (glow3) glow3.style.transform = `translate(${mx * 16}px, ${my * 22}px)`;
  }, { passive: true });

  hero.addEventListener('mouseleave', () => {
    [glow1, glow2, glow3].forEach(g => { if (g) g.style.transform = ''; });
  });
}

/* ============================================
   CARD 3D TILT
   ============================================ */
function initCardTilt() {
  if (window.matchMedia('(hover: none)').matches) return;

  const tiltables = document.querySelectorAll('.service-card, .project-card, .why-card, .value-card');
  const MAX_TILT = 5;
  const SCALE    = 1.02;

  tiltables.forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect  = card.getBoundingClientRect();
      const cx    = rect.left + rect.width  / 2;
      const cy    = rect.top  + rect.height / 2;
      const tiltX = -((e.clientY - cy) / (rect.height / 2)) * MAX_TILT;
      const tiltY =  ((e.clientX - cx) / (rect.width  / 2)) * MAX_TILT;

      card.style.transition = 'transform 0.08s ease';
      card.style.transform  = `perspective(800px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) scale(${SCALE})`;
    });

    card.addEventListener('mouseleave', () => {
      card.style.transition = 'transform 0.45s cubic-bezier(0.23,1,0.32,1)';
      card.style.transform  = 'perspective(800px) rotateX(0deg) rotateY(0deg) scale(1)';
    });
  });
}

/* ============================================
   BUTTON RIPPLE — on primary button clicks
   ============================================ */
function initButtonRipple() {
  if (!document.getElementById('ripple-style')) {
    const s = document.createElement('style');
    s.id = 'ripple-style';
    s.textContent = `@keyframes ripple-expand { to { transform: scale(1); opacity: 0; } }`;
    document.head.appendChild(s);
  }

  document.querySelectorAll('.btn-primary').forEach(btn => {
    btn.addEventListener('click', function(e) {
      const rect   = this.getBoundingClientRect();
      const size   = Math.max(rect.width, rect.height) * 1.4;
      const ripple = document.createElement('span');
      ripple.style.cssText = `
        position:absolute; border-radius:50%;
        left:${e.clientX - rect.left - size / 2}px;
        top:${e.clientY - rect.top  - size / 2}px;
        width:${size}px; height:${size}px;
        background:rgba(255,255,255,0.2);
        transform:scale(0);
        animation:ripple-expand 0.55s ease-out forwards;
        pointer-events:none; z-index:10;
      `;
      this.style.overflow = 'hidden';
      this.appendChild(ripple);
      setTimeout(() => ripple.remove(), 600);
    });
  });
}

/* ============================================
   TYPED TEXT EFFECT + CURSOR
   ============================================ */
function initTyped() {
  const el = document.getElementById('typedText');
  if (!el) return;

  const words = ['Websites', 'Mobile Apps', 'Web Apps', 'Digital Products'];
  let wi = 0, ci = 0, deleting = false;

  // Blinking cursor
  if (!document.getElementById('typed-cursor-style')) {
    const s = document.createElement('style');
    s.id = 'typed-cursor-style';
    s.textContent = `
      #typedCursor {
        display:inline-block; width:2px; height:1em;
        background: var(--blue); margin-left:2px;
        vertical-align:text-bottom; border-radius:1px;
        animation:typed-blink 0.9s step-end infinite;
      }
      [data-theme="dark"] #typedCursor { background: var(--cyan); }
      @keyframes typed-blink { 0%,100%{opacity:1} 50%{opacity:0} }
    `;
    document.head.appendChild(s);
  }

  // Only inject cursor once
  if (!document.getElementById('typedCursor')) {
    const cursor = document.createElement('span');
    cursor.id = 'typedCursor';
    el.after(cursor);
  }

  function type() {
    const word    = words[wi];
    const display = deleting ? word.substring(0, ci--) : word.substring(0, ci++);
    el.textContent = display;

    let speed = deleting ? 55 : 100;
    if (!deleting && ci === word.length + 1) { speed = 2000; deleting = true; }
    else if (deleting && ci < 0) { deleting = false; wi = (wi + 1) % words.length; speed = 350; }

    setTimeout(type, speed);
  }
  type();
}

/* ============================================
   PARTICLE CANVAS — theme-aware colors
   ============================================ */
let canvasParticleConfig = {
  dotColor:  'rgba(37,99,235,',
  lineColor: 'rgba(37,99,235,',
};

function updateCanvasTheme(theme) {
  if (theme === 'dark') {
    canvasParticleConfig = {
      dotColor:  'rgba(6,182,212,',
      lineColor: 'rgba(37,99,235,',
    };
  } else {
    canvasParticleConfig = {
      dotColor:  'rgba(37,99,235,',
      lineColor: 'rgba(37,99,235,',
    };
  }
}

function initParticleCanvas() {
  const canvas = document.getElementById('heroCanvas');
  if (!canvas) return;

  // Set initial theme config
  updateCanvasTheme(getSavedTheme());

  const ctx = canvas.getContext('2d');

  function resize() {
    canvas.width  = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;
  }
  resize();

  const COUNT = 60;
  const particles = Array.from({ length: COUNT }, () => ({
    x:       Math.random() * canvas.width,
    y:       Math.random() * canvas.height,
    r:       Math.random() * 1.8 + 0.3,
    dx:      (Math.random() - 0.5) * 0.35,
    dy:      (Math.random() - 0.5) * 0.35,
    opacity: Math.random() * 0.5 + 0.12,
  }));

  let animId;
  function draw() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    const dc = canvasParticleConfig.dotColor;
    const lc = canvasParticleConfig.lineColor;

    particles.forEach(p => {
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `${dc}${p.opacity})`;
      ctx.fill();

      p.x += p.dx;
      p.y += p.dy;
      if (p.x < 0 || p.x > canvas.width)  p.dx *= -1;
      if (p.y < 0 || p.y > canvas.height) p.dy *= -1;
    });

    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const dx   = particles[i].x - particles[j].x;
        const dy   = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 130) {
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.strokeStyle = `${lc}${0.12 * (1 - dist / 130)})`;
          ctx.lineWidth = 0.5;
          ctx.stroke();
        }
      }
    }
    animId = requestAnimationFrame(draw);
  }

  draw();

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) cancelAnimationFrame(animId);
    else draw();
  });

  window.addEventListener('resize', resize, { passive: true });
}

/* ============================================
   SMOOTH SCROLL — anchor links
   ============================================ */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
}

/* ============================================
   FOOTER STAGGER REVEAL
   ============================================ */
function initFooterReveal() {
  const footer = document.querySelector('.footer');
  if (!footer) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.querySelectorAll('.footer-col, .footer-brand').forEach((col, i) => {
          col.style.opacity   = '0';
          col.style.transform = 'translateY(20px)';
          col.style.transition = `opacity 0.6s ease ${i * 0.1}s, transform 0.6s ease ${i * 0.1}s`;
          requestAnimationFrame(() => requestAnimationFrame(() => {
            col.style.opacity   = '1';
            col.style.transform = 'translateY(0)';
          }));
        });
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  observer.observe(footer);
}

/* ============================================
   CONTACT FORM — AJAX + animated validation
   ============================================ */
function initContactForm() {
  const form   = document.getElementById('contactForm');
  const msgDiv = document.getElementById('formMessage');
  if (!form) return;

  // Inject styles once
  if (!document.getElementById('form-anim-style')) {
    const s = document.createElement('style');
    s.id = 'form-anim-style';
    s.textContent = `
      @keyframes form-shake {
        0%,100%{transform:translateX(0)} 20%{transform:translateX(-6px)}
        40%{transform:translateX(6px)} 60%{transform:translateX(-4px)} 80%{transform:translateX(4px)}
      }
      @keyframes spin-btn { to { transform: rotate(360deg); } }
    `;
    document.head.appendChild(s);
  }

  form.querySelectorAll('input, textarea').forEach(f => {
    f.addEventListener('input', () => {
      f.style.borderColor = '';
      f.style.boxShadow   = '';
    });
  });

  form.addEventListener('submit', async function(e) {
    e.preventDefault();

    // Honeypot check
    const hp = form.querySelector('[name="website"]');
    if (hp && hp.value) return;

    const nameF  = form.querySelector('[name="name"]');
    const emailF = form.querySelector('[name="email"]');
    const msgF   = form.querySelector('[name="message"]');
    let valid    = true;

    [nameF, emailF, msgF].forEach(f => {
      if (!f) return;
      if (!f.value.trim()) { markInvalid(f); valid = false; } else markValid(f);
    });
    if (emailF && emailF.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailF.value)) {
      markInvalid(emailF); valid = false;
    }

    if (!valid) {
      showMsg('⚠️ Please fill in all required fields correctly.', 'error');
      const wrap = form.closest('.contact-form-wrap');
      if (wrap) { wrap.style.animation = 'none'; wrap.offsetHeight; wrap.style.animation = 'form-shake 0.4s ease'; }
      return;
    }

    const btn = form.querySelector('[type="submit"]');
    const origHTML = btn.innerHTML;
    btn.innerHTML = `<span style="display:inline-flex;align-items:center;gap:8px"><span style="width:14px;height:14px;border:2px solid rgba(255,255,255,0.3);border-top-color:#fff;border-radius:50%;animation:spin-btn 0.7s linear infinite;display:inline-block"></span>Sending…</span>`;
    btn.disabled = true;

    try {
      const res  = await fetch('process_contact.php', {
        method: 'POST', body: new FormData(form),
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const json = await res.json();

      if (json.success) {
        showMsg(json.message || '✅ Message sent! We\'ll reply within 24 hours.', 'success');
        form.reset();
      } else {
        const errText = json.errors ? Object.values(json.errors).join(' ') : 'Something went wrong.';
        showMsg('⚠️ ' + errText, 'error');
      }
    } catch {
      showMsg('⚠️ Network error — please email us directly at dctechsolution147@gmail.com', 'error');
    }

    btn.innerHTML = origHTML;
    btn.disabled  = false;
  });

  function markInvalid(f) {
    f.style.borderColor = 'rgba(239,68,68,0.55)';
    f.style.boxShadow   = '0 0 0 3px rgba(239,68,68,0.1)';
  }
  function markValid(f) {
    f.style.borderColor = '';
    f.style.boxShadow   = '';
  }
  function showMsg(text, type) {
    if (!msgDiv) return;
    msgDiv.textContent = text;
    msgDiv.className   = 'form-message ' + type;
    msgDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
}

/* ============================================
   FLOATING WHATSAPP BUTTON — Drag + Persist
   ============================================ */
function initWhatsAppBtn() {
  const btn = document.getElementById('waFloatBtn');
  if (!btn) return;

  // ---- Restore saved position from localStorage ----
  const WA_POS_KEY = 'wa-btn-pos';
  function clampPos(x, y) {
    const bw = btn.offsetWidth  || 58;
    const bh = btn.offsetHeight || 58;
    const pad = 10;
    const maxX = window.innerWidth  - bw - pad;
    const maxY = window.innerHeight - bh - pad;
    return {
      x: Math.max(pad, Math.min(x, maxX)),
      y: Math.max(pad, Math.min(y, maxY)),
    };
  }

  function applyPos(x, y) {
    const p = clampPos(x, y);
    // Switch from CSS bottom/right to fixed top/left positioning
    btn.style.bottom = 'auto';
    btn.style.right  = 'auto';
    btn.style.left   = p.x + 'px';
    btn.style.top    = p.y + 'px';
  }

  try {
    const saved = JSON.parse(localStorage.getItem(WA_POS_KEY));
    if (saved && typeof saved.x === 'number') {
      // Small delay — let layout settle first
      requestAnimationFrame(() => applyPos(saved.x, saved.y));
    }
  } catch {}

  // ---- Drag logic (shared for mouse + touch) ----
  let isDragging  = false;
  let hasMoved    = false;
  let startX, startY;   // pointer start coords
  let origLeft, origTop; // button position at drag-start

  function dragStart(clientX, clientY) {
    isDragging = true;
    hasMoved   = false;
    btn.classList.add('wa-dragging');

    // If still using CSS bottom/right, convert to left/top once
    if (btn.style.left === '' || btn.style.left === 'auto') {
      const rect = btn.getBoundingClientRect();
      btn.style.bottom = 'auto';
      btn.style.right  = 'auto';
      btn.style.left   = rect.left + 'px';
      btn.style.top    = rect.top  + 'px';
    }

    startX   = clientX;
    startY   = clientY;
    origLeft = parseFloat(btn.style.left) || 0;
    origTop  = parseFloat(btn.style.top)  || 0;
  }

  function dragMove(clientX, clientY) {
    if (!isDragging) return;
    const dx = clientX - startX;
    const dy = clientY - startY;
    if (Math.abs(dx) > 4 || Math.abs(dy) > 4) hasMoved = true;
    applyPos(origLeft + dx, origTop + dy);
  }

  function dragEnd() {
    if (!isDragging) return;
    isDragging = false;
    btn.classList.remove('wa-dragging');

    // Save position
    const pos = {
      x: parseFloat(btn.style.left) || 0,
      y: parseFloat(btn.style.top)  || 0,
    };
    try { localStorage.setItem(WA_POS_KEY, JSON.stringify(pos)); } catch {}

    // If it barely moved, treat as a click → open WhatsApp
    if (!hasMoved) {
      window.open(btn.href, '_blank', 'noopener,noreferrer');
    }
  }

  // ---- Mouse events ----
  btn.addEventListener('mousedown', (e) => {
    if (e.button !== 0) return; // left click only
    e.preventDefault();
    dragStart(e.clientX, e.clientY);
  });
  document.addEventListener('mousemove', (e) => dragMove(e.clientX, e.clientY));
  document.addEventListener('mouseup',   () => dragEnd());

  // ---- Touch events ----
  btn.addEventListener('touchstart', (e) => {
    const t = e.touches[0];
    dragStart(t.clientX, t.clientY);
  }, { passive: true });
  document.addEventListener('touchmove', (e) => {
    if (!isDragging) return;
    e.preventDefault();
    const t = e.touches[0];
    dragMove(t.clientX, t.clientY);
  }, { passive: false });
  document.addEventListener('touchend', () => dragEnd());

  // Prevent native link navigation during drag
  btn.addEventListener('click', (e) => {
    if (hasMoved) e.preventDefault();
  });

  // ---- Re-clamp on window resize ----
  window.addEventListener('resize', () => {
    if (btn.style.left && btn.style.left !== 'auto') {
      applyPos(parseFloat(btn.style.left), parseFloat(btn.style.top));
    }
  }, { passive: true });
}

/* ============================================
   INIT ALL ON DOM READY
   ============================================ */
document.addEventListener('DOMContentLoaded', () => {
  initThemeToggle();   // Theme toggle buttons
  initAutoStagger();   // Must be before initReveal
  initReveal();
  initCounters();
  initHeroParallax();
  initOrbParallax();
  initCardTilt();
  initButtonRipple();
  initTyped();
  initParticleCanvas();
  initSmoothScroll();
  initFooterReveal();
  initContactForm();
  initWhatsAppBtn();  // Floating WhatsApp drag button
});
