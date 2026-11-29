(() => {
  const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion || !('IntersectionObserver' in window)) return;

  const selectors = [
    'main > section', 'main > .container > .row > [class*="col-"] > *',
    '.card', '.stat-card', '.ann-card', '.camp-card-lg', '.form-card',
    '.report-card', '.dashboard-card', '.profile-card', '.empty-state',
    '.table-responsive', '.portal-content-card'
  ].join(',');

  const candidates = [...document.querySelectorAll(selectors)];
  const seen = new Set();
  candidates.forEach((element) => {
    if (seen.has(element)) return;
    seen.add(element);
    element.classList.add('dhsaca-reveal');
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -36px 0px' });

  seen.forEach((element) => observer.observe(element));
})();
