/* ============================================================
   sudip Adventure Holidays — main.js
   ============================================================ */

// ── Sticky Nav Shadow ──────────────────────────────────────────
(function () {
  const navbar = document.getElementById('navbar');
  if (!navbar) return;
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });
})();

// ── Mobile Hamburger ───────────────────────────────────────────
(function () {
  const btn  = document.getElementById('hamburger');
  const menu = document.getElementById('mobileMenu');
  if (!btn || !menu) return;
  btn.addEventListener('click', () => {
    const isOpen = menu.classList.toggle('open');
    btn.classList.toggle('open', isOpen);
    btn.setAttribute('aria-expanded', isOpen);
  });
  document.addEventListener('click', (e) => {
    if (!btn.contains(e.target) && !menu.contains(e.target)) {
      menu.classList.remove('open');
      btn.classList.remove('open');
    }
  });
})();

// ── Toast Notification ─────────────────────────────────────────
function showToast(message) {
  let toast = document.querySelector('.toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.className = 'toast';
    document.body.appendChild(toast);
  }
  toast.textContent = message;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3500);
}

// ── Scroll Fade-In ─────────────────────────────────────────────
(function () {
  const selector = '.post-card, .cat-card, .stat-item, .why-card, .dest-card, .gallery-item, .team-card, .featured-inner > *, .value-item';
  const els = document.querySelectorAll(selector);
  if (!els.length || !('IntersectionObserver' in window)) return;
  els.forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(24px)';
    el.style.transition = `opacity 0.55s ease ${i * 0.06}s, transform 0.55s ease ${i * 0.06}s`;
  });
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });
  els.forEach(el => obs.observe(el));
})();

// ── Stats Counter ──────────────────────────────────────────────
(function () {
  const stats = document.querySelectorAll('.stat-number');
  if (!stats.length || !('IntersectionObserver' in window)) return;
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const rawText = el.textContent.trim();
      const match = rawText.match(/^(\d+)([^\d]*)$/);
      if (!match) return;
      const end = parseInt(match[1], 10);
      const suffix = match[2] || '';
      let start = 0;
      const interval = setInterval(() => {
        start += Math.ceil(end / 50);
        if (start >= end) { el.textContent = end + suffix; clearInterval(interval); }
        else { el.textContent = start + suffix; }
      }, 28);
      obs.unobserve(el);
    });
  }, { threshold: 0.5 });
  stats.forEach(el => obs.observe(el));
})();

// ── Gallery Lightbox ───────────────────────────────────────────
(function () {
  const items = document.querySelectorAll('.gallery-item');
  if (!items.length) return;

  const lb = document.createElement('div');
  lb.style.cssText = 'position:fixed;inset:0;background:rgba(10,25,45,0.95);z-index:9999;display:none;align-items:center;justify-content:center;cursor:zoom-out;';
  lb.innerHTML = '<img id="lb-img" style="max-width:90vw;max-height:90vh;border-radius:12px;object-fit:contain;"><button id="lb-close" style="position:absolute;top:20px;right:24px;background:none;border:none;color:#fff;font-size:32px;cursor:pointer;line-height:1;">&times;</button>';
  document.body.appendChild(lb);

  items.forEach(item => {
    item.addEventListener('click', () => {
      const img = item.querySelector('img');
      document.getElementById('lb-img').src = img.src.replace('w=600', 'w=1200');
      lb.style.display = 'flex';
    });
  });

  lb.addEventListener('click', () => { lb.style.display = 'none'; });
  document.getElementById('lb-close').addEventListener('click', () => { lb.style.display = 'none'; });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') lb.style.display = 'none'; });
})();
