/* Zest — herramientas gratis: diagnóstico de web (servidor) y tests (navegador). Configuración en window.ZEST_TOOL. */
(() => {
  'use strict';
  const T = window.ZEST_TOOL; if (!T) return;
  const $ = (s, r = document) => r.querySelector(s);
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const ga = (n, p) => { try { window.gtag && window.gtag('event', n, Object.assign({ herramienta: T.titulo }, p || {})); } catch (e) {} };
  const arrow = '<svg class="btn__ico" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 16h20"/><path d="M19 9l7 7-7 7"/></svg>';

  const ring = (score) => {
    const r = 54, c = 2 * Math.PI * r, color = score >= 75 ? '#46D18A' : score >= 50 ? '#FFB020' : '#FF5B2E';
    return `<div class="dg-ring" style="--c:${c.toFixed(1)};--o:${(c * (1 - score / 100)).toFixed(1)};--col:${color}"><svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="${r}" class="dg-ring__bg"/><circle cx="60" cy="60" r="${r}" class="dg-ring__fg"/></svg><div class="dg-ring__n"><b data-count="${score}">0</b><small>/100</small></div></div>`;
  };
  const countUp = (root) => root.querySelectorAll('[data-count]').forEach((el) => {
    const to = +el.dataset.count, t0 = performance.now();
    const tick = (t) => { const k = Math.min((t - t0) / 1100, 1); el.textContent = Math.round(to * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick);
  });
  const veredicto = (s) => s >= 75 ? 'Buen punto de partida' : s >= 50 ? 'Hay margen de mejora' : 'Estás perdiendo oportunidades';
  const locked = (n) => `<div class="dg-locked"><div class="dg-locked__rows" aria-hidden="true"><i></i><i></i><i></i></div><div class="dg-locked__cta"><span class="dg-lock">🔒</span><p><b>${n ? 'Y ' + n + ' punto' + (n > 1 ? 's' : '') + ' más' : 'El informe completo'}</b> con prioridades, cómo se arregla cada cosa y un plan de acción.</p><a class="btn" href="${window.ZEST_FORM}#consulta" data-informe>Quiero el informe completo ${arrow}</a></div></div>`;
  const wire = (box, resumen, ev) => box.querySelectorAll('[data-informe]').forEach((b) => b.addEventListener('click', () => {
    const f = $('input[name="extra[resultado]"]'); if (f) f.value = resumen; ga(ev);
  }));
  const finds = (arr) => arr.map((h) => `<li class="dg-find dg-find--${h.estado}"><span class="dg-dot">${h.estado === 'fail' ? '✕' : '!'}</span><div><b>${esc(h.titulo)}</b><p>${esc(h.detalle)}</p></div></li>`).join('');

  // ---- Herramientas de URL (servidor)
  if (T.tipo === 'url') {
    const form = $('#dg-form'), err = $('#dg-err'), load = $('#dg-loading'), step = $('#dg-step'), out = $('#dg-result');
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault(); err.hidden = true; out.hidden = true;
      if (!form.url.value.trim()) { err.textContent = 'Escribí la dirección de tu web.'; err.hidden = false; return; }
      const btn = form.querySelector('button'); btn.disabled = true; load.hidden = false;
      let i = 0; step.textContent = T.pasos[0]; const iv = setInterval(() => { i = Math.min(i + 1, T.pasos.length - 1); step.textContent = T.pasos[i]; }, 1300);
      ga('herramienta_inicio');
      try {
        const res = await fetch('/diagnostico-api.php', { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
        const d = await res.json(); if (!res.ok || d.error) throw new Error(d.error || 'No pudimos revisar esa web.');
        if (d.modo === 'compartir') {
          out.innerHTML = `<p class="dg-host">${esc(d.host)}</p><div class="dg-share"><div class="dg-share__img">${d.imagen ? `<img src="${esc(d.imagen)}" alt="" loading="lazy" referrerpolicy="no-referrer">` : '<span>Sin imagen</span>'}</div><div class="dg-share__txt"><small>${esc(d.host)}</small><b>${esc(d.titulo || 'Sin título')}</b><p>${esc(d.descripcion || 'Sin descripción')}</p></div></div>
            ${d.problemas.length ? `<ul class="dg-finds">${finds(d.problemas.map((p) => Object.assign({ estado: 'fail' }, p)))}</ul>` : '<ul class="dg-finds"><li class="dg-find"><span class="dg-dot">✓</span><div><b>¡Todo listo!</b><p>Tu link se ve completo al compartirlo.</p></div></li></ul>'}
            <a class="btn" href="${window.ZEST_FORM}#consulta" data-informe>${d.problemas.length ? 'Que lo arreglen por mí' : 'Quiero mejorar más mi web'} ${arrow}</a>`;
          wire(out, d.resumen, 'herramienta_informe');
        } else {
          out.innerHTML = `<div class="dg-score">${ring(d.puntaje)}<div><p class="dg-host">${esc(d.host)}</p><h3>${veredicto(d.puntaje)}</h3><p><b>${d.ok}</b> de ${d.total} puntos están bien · <b>${d.mejorar}</b> para mejorar.</p></div></div><ul class="dg-finds">${finds(d.hallazgos)}</ul>${locked(d.ocultos)}`;
          wire(out, d.resumen, 'herramienta_informe'); ga('herramienta_resultado', { puntaje: d.puntaje });
        }
        out.hidden = false; countUp(out); out.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      } catch (e) { err.textContent = e.message || 'No pudimos revisar esa web.'; err.hidden = false; }
      finally { clearInterval(iv); load.hidden = true; btn.disabled = false; }
    });
    return;
  }

  // ---- Tests (navegador)
  const box = $('#q-box'), qres = $('#q-result'), Q = T.preguntas; let idx = 0; const resp = [];
  const draw = () => {
    if (idx >= Q.length) return fin();
    const [q, opts] = Q[idx];
    box.innerHTML = `<div class="dg-q__bar"><i style="width:${(idx / Q.length) * 100}%"></i></div><p class="dg-q__n">Pregunta ${idx + 1} de ${Q.length}</p><h3>${esc(q)}</h3><div class="dg-opts">${opts.map(([t, v]) => `<button type="button" class="dg-opt" data-v="${v}">${esc(t)}</button>`).join('')}</div>`;
    box.querySelectorAll('.dg-opt').forEach((b) => b.addEventListener('click', () => { resp[idx] = +b.dataset.v; if (idx === 0) ga('herramienta_inicio'); idx++; draw(); }));
  };
  const fin = () => {
    const total = resp.reduce((a, b) => a + b, 0), score = Math.round((total / (Q.length * 3)) * 100);
    const areas = T.areas.map(([n, t, ix]) => ({ n, t, s: ix.reduce((a, i) => a + resp[i], 0) / (ix.length * 3) })).sort((a, b) => a.s - b.s);
    const flojas = areas.filter((a) => a.s < 0.75), mostrar = flojas.slice(0, 2);
    box.hidden = true;
    qres.innerHTML = `<div class="dg-score">${ring(score)}<div><p class="dg-host">${esc(T.titulo)}</p><h3>${veredicto(score)}</h3><p>${flojas.length ? 'Tus áreas más flojas hoy:' : 'Tenés buenas bases en todas las áreas.'}</p></div></div>
      <ul class="dg-finds">${mostrar.map((a) => `<li class="dg-find dg-find--${a.s < 0.4 ? 'fail' : 'warn'}"><span class="dg-dot">${a.s < 0.4 ? '✕' : '!'}</span><div><b>${esc(a.n)}</b><p>${esc(a.t)}</p></div></li>`).join('')}</ul>
      ${locked(Math.max(0, flojas.length - 2))}<button type="button" class="dg-again">Volver a hacer el test</button>`;
    qres.hidden = false; countUp(qres);
    wire(qres, `${T.titulo} · Puntaje ${score}/100 · Áreas flojas: ${flojas.map((a) => a.n).join(', ') || 'ninguna'}`, 'herramienta_informe'); ga('herramienta_resultado', { puntaje: score });
    qres.querySelector('.dg-again').addEventListener('click', () => { idx = 0; resp.length = 0; qres.hidden = true; box.hidden = false; draw(); });
  };
  draw();
})();
