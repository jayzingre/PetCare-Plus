(() => {
  const ready = (fn) => document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn();
  ready(() => {
    const top = document.querySelector('.top');
    const progress = document.getElementById('pcScrollProgress');

    const updateScroll = () => {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      const pct = max > 0 ? (window.scrollY / max) * 100 : 0;
      if (progress) progress.style.width = pct + '%';
      if (top) top.classList.toggle('scrolled', window.scrollY > 12);
    };
    updateScroll();
    window.addEventListener('scroll', updateScroll, {passive:true});

    // Reveal content as it enters the viewport.
    const revealTargets = document.querySelectorAll('.card,.panel,.table,.section,.head,.hero-actions,.contact-panel,.stat,.row,.form,.faq-item');
    revealTargets.forEach((el, i) => {
      if (el.closest('.pc-float-menu')) return;
      el.classList.add('pc-observe');
      el.style.setProperty('--pc-delay', Math.min((i % 6) * 55, 275) + 'ms');
    });
    const io = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('pc-visible'); io.unobserve(entry.target); }
    }), {threshold:.08, rootMargin:'0px 0px -35px'});
    document.querySelectorAll('.pc-observe').forEach(el => io.observe(el));

    // Gentle pointer parallax on cinematic heroes.
    document.querySelectorAll('.hero,.page-hero-auto,.dashboard-hero').forEach(hero => {
      hero.addEventListener('pointermove', e => {
        const r = hero.getBoundingClientRect();
        const x = ((e.clientX-r.left)/r.width-.5)*8;
        const y = ((e.clientY-r.top)/r.height-.5)*5;
        hero.style.setProperty('--mx', x.toFixed(2)+'px');
        hero.style.setProperty('--my', y.toFixed(2)+'px');
      }, {passive:true});
      hero.addEventListener('pointerleave', () => { hero.style.setProperty('--mx','0px'); hero.style.setProperty('--my','0px'); });
    });

    // Pause decorative videos when their tab is hidden to save CPU.
    document.addEventListener('visibilitychange', () => {
      document.querySelectorAll('video').forEach(v => {
        if (document.hidden) v.pause(); else v.play().catch(()=>{});
      });
    });
  });
})();
