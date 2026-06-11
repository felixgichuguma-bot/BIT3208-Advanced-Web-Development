// Hero slideshow
(function(){
  const slides = document.querySelectorAll('.hero-slides .slide');
  if (slides.length > 1) {
    let i = 0;
    setInterval(() => {
      slides[i].classList.remove('active');
      i = (i + 1) % slides.length;
      slides[i].classList.add('active');
    }, 5000);
  }
})();

// Reveal on scroll
(function(){
  const els = document.querySelectorAll('.reveal');
  if (!('IntersectionObserver' in window)) {
    els.forEach(el => el.classList.add('in'));
    return;
  }
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('in');
        // Counter animation
        const num = e.target.querySelector('.num[data-target]');
        if (num && !num.dataset.done) {
          num.dataset.done = '1';
          const target = parseInt(num.dataset.target, 10);
          const dur = 1400; const start = performance.now();
          const tick = (t) => {
            const p = Math.min(1, (t - start) / dur);
            num.textContent = Math.floor(p * target).toLocaleString();
            if (p < 1) requestAnimationFrame(tick);
          };
          requestAnimationFrame(tick);
        }
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.15 });
  els.forEach(el => io.observe(el));
})();

// Smooth-scroll for in-page anchors
document.querySelectorAll('a[href*="#"]').forEach(a => {
  a.addEventListener('click', (e) => {
    const url = new URL(a.href, location.href);
    if (url.pathname === location.pathname && url.hash) {
      const t = document.querySelector(url.hash);
      if (t) { e.preventDefault(); t.scrollIntoView({behavior:'smooth'}); }
    }
  });
});
