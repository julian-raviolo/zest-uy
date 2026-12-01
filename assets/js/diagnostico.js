/* Zest — herramientas gratis de diagnóstico (web + test del negocio). */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const ga = (n, p) => { try { window.gtag && window.gtag('event', n, p || {}); } catch (e) {} };

  // ---- Pestañas
  const tabs = document.querySelectorAll('.dg-tab');
  tabs.forEach((t) => t.addEventListener('click', () => {
    tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); document.getElementById(x.getAttribute('aria-controls')).hidden = !on; });
  }));

  // ---- Anillo de puntaje animado
  const ring = (score) => {
    const r = 54, c = 2 * Math.PI * r;
    const color = score >= 75 ? '#46D18A' : score >= 50 ? '#FFB020' : '#FF5B2E';
    return `<div class="dg-ring" style="--c:${c.toFixed(1)};--o:${(c * (1 - score / 100)).toFixed(1)};--col:${color}">
      <svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="${r}" class="dg-ring__bg"/><circle cx="60" cy="60" r="${r}" class="dg-ring__fg"/></svg>
      <div class="dg-ring__n"><b data-count="${score}">0</b><small>/100</small></div></div>`;
  };
  const countUp = (root) => root.querySelectorAll('[data-count]').forEach((el) => {
    const to = +el.dataset.count, t0 = performance.now();
    const tick = (t) => { const k = Math.min((t - t0) / 1100, 1); el.textContent = Math.round(to * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick);
  });
  const veredicto = (s) => s >= 75 ? 'Buen punto de partida' : s >= 50 ? 'Hay margen de mejora' : 'Estás perdiendo oportunidades';

  const pedirInforme = (box, resumen, evento) => {
    const btn = box.querySelector('[data-informe]');
    btn.addEventListener('click', (e) => {
      const f = $('input[name="extra[resultado]"]');
      if (f) f.value = resumen;
      ga(evento, { page: location.pathname });
      // el enlace #consulta baja solo
    });
  };

  const lockedBlock = (n) => `<div class="dg-locked"><div class="dg-locked__rows" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="dg-locked__cta"><span class="dg-lock">🔒</span><p><b>${n ? 'Y ' + n + ' punto' + (n > 1 ? 's' : '') + ' más' : 'El informe completo'}</b> con prioridades, cómo se arregla cada cosa y un plan de acción.</p>
    <a class="btn" href="/diagnostico/#consulta" data-informe>Quiero el informe completo ${'<svg class="btn__ico" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 16h20"/><path d="M19 9l7 7-7 7"/></svg>'}</a></div></div>`;

  // ---- Diagnóstico web
  const form = $('#dg-form'), err = $('#dg-err'), load = $('#dg-loading'), step = $('#dg-step'), out = $('#dg-result');
  form && form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    err.hidden = true; out.hidden = true;
    const url = form.url.value.trim();
    if (!url) { err.textContent = 'Escribí la dirección de tu web.'; err.hidden = false; return; }
    const btn = form.querySelector('button'); btn.disabled = true; load.hidden = false;
    const msgs = ['Conectando con tu web…', 'Midiendo la velocidad…', 'Revisando cómo la ve Google…', 'Buscando medición y contacto…'];
    let i = 0; step.textContent = msgs[0]; const iv = setInterval(() => { i = Math.min(i + 1, msgs.length - 1); step.textContent = msgs[i]; }, 1300);
    ga('diagnostico_web_inicio');
    try {
      const res = await fetch('/diagnostico-api.php', { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
      const d = await res.json();
      if (!res.ok || d.error) throw new Error(d.error || 'No pudimos revisar esa web.');
      out.innerHTML = `<div class="dg-score">${ring(d.puntaje)}<div><p class="dg-host">${esc(d.host)}</p><h3>${veredicto(d.puntaje)}</h3>
        <p><b>${d.ok}</b> de ${d.total} puntos están bien · <b>${d.mejorar}</b> para mejorar.</p></div></div>
        <ul class="dg-finds">${d.hallazgos.map((h) => `<li class="dg-find dg-find--${h.estado}"><span class="dg-dot">${h.estado === 'fail' ? '✕' : '!'}</span><div><b>${esc(h.titulo)}</b><p>${esc(h.detalle)}</p></div></li>`).join('')}</ul>
        ${lockedBlock(d.ocultos)}`;
      out.hidden = false; countUp(out); pedirInforme(out, d.resumen, 'diagnostico_web_informe');
      ga('diagnostico_web_resultado', { puntaje: d.puntaje });
      out.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } catch (e) { err.textContent = e.message || 'No pudimos revisar esa web.'; err.hidden = false; }
    finally { clearInterval(iv); load.hidden = true; btn.disabled = false; }
  });

  // ---- Test del negocio
  const Q = [
    ['¿Tu negocio tiene página web propia?', [['Sí, y la usamos para vender o recibir consultas', 3], ['Sí, pero está desactualizada', 1], ['No', 0]]],
    ['¿Aparecés cuando buscan tu rubro en Google o Maps?', [['Sí, en los primeros resultados', 3], ['A veces', 1], ['No, o no lo sé', 0]]],
    ['¿Cada cuánto publicás en redes sociales?', [['Varias veces por semana', 3], ['Cuando me acuerdo', 1], ['Casi nunca', 0]]],
    ['¿Hacés anuncios pagos (Google o Meta)?', [['Sí, y medimos resultados', 3], ['Probé sin mucha idea', 1], ['No', 0]]],
    ['¿Sabés cuántas consultas o ventas te trae cada canal?', [['Sí, lo medimos', 3], ['Más o menos', 1], ['No', 0]]],
    ['¿Tu marca se ve igual y profesional en todos lados?', [['Sí, tenemos identidad definida', 3], ['Parcialmente', 1], ['No, cada pieza es distinta', 0]]],
    ['Cuando alguien consulta, ¿le hacés seguimiento?', [['Sí, con un orden o CRM', 3], ['Solo si me acuerdo', 1], ['No', 0]]],
    ['¿Automatizás tareas repetitivas (respuestas, avisos, reportes)?', [['Sí, varias', 3], ['Alguna', 1], ['Ninguna', 0]]],
  ];
  const recos = [
    ['Web y Google', [0, 1], 'Ordenar tu presencia en Google y tener una web que convierta.'],
    ['Redes y contenido', [2, 5], 'Constancia de contenido y una imagen de marca consistente.'],
    ['Anuncios y medición', [3, 4], 'Anuncios medidos para saber qué canal trae clientes.'],
    ['Ventas y automatización', [6, 7], 'Seguimiento de consultas y tareas automáticas.'],
  ];
  const box = $('#q-box'), qres = $('#q-result');
  let idx = 0; const resp = [];
  const draw = () => {
    if (idx >= Q.length) return fin();
    const [q, opts] = Q[idx];
    box.innerHTML = `<div class="dg-q__bar"><i style="width:${(idx / Q.length) * 100}%"></i></div><p class="dg-q__n">Pregunta ${idx + 1} de ${Q.length}</p><h3>${esc(q)}</h3>
      <div class="dg-opts">${opts.map(([t, v]) => `<button type="button" class="dg-opt" data-v="${v}">${esc(t)}</button>`).join('')}</div>`;
    box.querySelectorAll('.dg-opt').forEach((b) => b.addEventListener('click', () => { resp[idx] = +b.dataset.v; idx++; if (idx === 1) ga('diagnostico_test_inicio'); draw(); }));
  };
  const fin = () => {
    const total = resp.reduce((a, b) => a + b, 0), score = Math.round((total / (Q.length * 3)) * 100);
    const areas = recos.map(([n, ix, t]) => ({ n, t, s: ix.reduce((a, i) => a + resp[i], 0) / (ix.length * 3) })).sort((a, b) => a.s - b.s);
    const flojas = areas.filter((a) => a.s < 0.75);
    const mostrar = flojas.slice(0, 2);
    box.hidden = true;
    qres.innerHTML = `<div class="dg-score">${ring(score)}<div><p class="dg-host">Test de tu negocio</p><h3>${veredicto(score)}</h3>
      <p>Tus áreas más flojas hoy:</p></div></div>
      <ul class="dg-finds">${mostrar.map((a) => `<li class="dg-find dg-find--${a.s < 0.4 ? 'fail' : 'warn'}"><span class="dg-dot">${a.s < 0.4 ? '✕' : '!'}</span><div><b>${esc(a.n)}</b><p>${esc(a.t)}</p></div></li>`).join('') || '<li class="dg-find"><span class="dg-dot">✓</span><div><b>¡Muy bien!</b><p>Tenés buenas bases en todas las áreas. Igual se puede mejorar el detalle.</p></div></li>'}</ul>
      ${lockedBlock(Math.max(0, flojas.length - 2))}
      <button type="button" class="dg-again">Volver a hacer el test</button>`;
    qres.hidden = false; countUp(qres);
    pedirInforme(qres, `Test del negocio · Puntaje ${score}/100 · Áreas flojas: ${flojas.map((a) => a.n).join(', ') || 'ninguna'}`, 'diagnostico_test_informe');
    ga('diagnostico_test_resultado', { puntaje: score });
    qres.querySelector('.dg-again').addEventListener('click', () => { idx = 0; resp.length = 0; qres.hidden = true; box.hidden = false; draw(); });
  };
  box && draw();
})();
