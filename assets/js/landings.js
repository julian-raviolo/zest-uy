/* Zest — hoja de ruta animada de las landings: los pasos se encienden uno por uno mientras se avanza. */
(() => {
  'use strict';
  const roads = document.querySelectorAll('[data-road]');
  if (!roads.length) return;
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const wide = () => window.matchMedia('(min-width: 900px)').matches;

  roads.forEach((road) => {
    const steps = Array.from(road.querySelectorAll('.road__step'));
    const max = Math.max(steps.length - 1, 1);
    const turnOn = (i) => {
      for (let k = 0; k <= i; k++) steps[k].classList.add('is-on');
      road.style.setProperty('--p', String(Math.min(i / max, 1)));
    };
    if (reduce || !('IntersectionObserver' in window)) { turnOn(steps.length - 1); return; }

    let timers = [];
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (!en.isIntersecting) return;
        const target = en.target;
        if (target === road) {            // escritorio: se encienden en cadena
          io.unobserve(road);
          steps.forEach((_, i) => timers.push(setTimeout(() => turnOn(i), 350 + i * 650)));
        } else {                           // celular: cada paso al llegar a la mitad de la pantalla
          turnOn(steps.indexOf(target));
          io.unobserve(target);
        }
      });
    }, wide() ? { threshold: 0.35 } : { rootMargin: '0px 0px -40% 0px', threshold: 0.2 });

    if (wide()) io.observe(road); else steps.forEach((s) => io.observe(s));
  });
})();
