import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

const RM = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const DESKTOP = window.matchMedia('(hover: hover) and (min-width: 1025px)').matches;
const q = (s, r = document) => r.querySelector(s);
const qa = (s, r = document) => [...r.querySelectorAll(s)];

/* ---------- Lenis smooth scroll ---------- */
let lenis;
if (!RM) {
  lenis = new Lenis({ duration: 1.1, easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), wheelMultiplier: 0.92 });
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((t) => lenis.raf(t * 1000));
  gsap.ticker.lagSmoothing(0);
  window.__lenis = lenis;
  qa('a[href^="#"]').forEach((a) => {
    a.addEventListener('click', (e) => {
      const id = a.getAttribute('href');
      if (id.length < 2) return;
      const t = q(id);
      if (!t) return;
      e.preventDefault();
      lenis.scrollTo(t, { offset: -80, duration: 1.2 });
      document.body.classList.remove('nav-open');
    });
  });
}

/* ---------- Header ---------- */
const header = q('.site-header');
if (header) {
  let last = 0;
  const on = () => {
    const y = window.scrollY;
    header.classList.toggle('is-stuck', y > 60);
    if (y > 500 && y > last + 6) header.classList.add('is-hidden');
    else if (y < last - 6 || y < 260) header.classList.remove('is-hidden');
    last = y;
  };
  on();
  addEventListener('scroll', on, { passive: true });
}

const navToggle = q('.nav-toggle');
navToggle?.addEventListener('click', () => {
  const open = document.body.classList.toggle('nav-open');
  navToggle.setAttribute('aria-expanded', open);
  if (lenis) open ? lenis.stop() : lenis.start();
});
qa('.main-nav a').forEach((a) => a.addEventListener('click', () => document.body.classList.remove('nav-open')));

/* ---------- Custom cursor + magnetic ---------- */
if (DESKTOP && !RM) {
  const cur = document.createElement('div');
  cur.className = 'cur';
  document.body.appendChild(cur);
  const p = { x: innerWidth / 2, y: innerHeight / 2 };
  const r = { ...p };
  addEventListener('mousemove', (e) => { p.x = e.clientX; p.y = e.clientY; document.body && cur.classList.add('on'); });
  gsap.ticker.add(() => { r.x += (p.x - r.x) * 0.2; r.y += (p.y - r.y) * 0.2; gsap.set(cur, { x: r.x, y: r.y }); });
  qa('a, button, .magnetic').forEach((el) => {
    el.addEventListener('mouseenter', () => cur.classList.add('hov'));
    el.addEventListener('mouseleave', () => cur.classList.remove('hov'));
  });
  qa('.magnetic, .btn').forEach((el) => {
    el.addEventListener('mousemove', (e) => {
      const b = el.getBoundingClientRect();
      gsap.to(el, { x: (e.clientX - b.left - b.width / 2) * 0.3, y: (e.clientY - b.top - b.height / 2) * 0.3, duration: 0.5, ease: 'power3.out' });
    });
    el.addEventListener('mouseleave', () => gsap.to(el, { x: 0, y: 0, duration: 0.7, ease: 'elastic.out(1,0.4)' }));
  });
}

/* ---------- Split-word heading reveal (Waxking style) ---------- */
function splitWords(el) {
  const segs = el.innerHTML.split(/<br\s*\/?>/i);
  el.setAttribute('aria-label', el.textContent.replace(/\s+/g, ' ').trim());
  el.innerHTML = '';
  const inners = [];
  segs.forEach((seg, si) => {
    if (si > 0) el.appendChild(document.createElement('br'));
    const tmp = document.createElement('span');
    tmp.innerHTML = seg;
    const nodes = [...tmp.childNodes];
    nodes.forEach((node) => {
      if (node.nodeType === 3) {
        node.textContent.split(/(\s+)/).forEach((w) => {
          if (!w.trim()) { el.appendChild(document.createTextNode(w)); return; }
          const m = document.createElement('span'); m.className = 'wm';
          const s = document.createElement('span'); s.textContent = w; s.setAttribute('aria-hidden', 'true');
          m.appendChild(s); el.appendChild(m); inners.push(s);
        });
      } else {
        // preserve inline element (e.g. <span class="accent">) but still mask it
        const wrap = node.cloneNode(true);
        wrap.setAttribute('aria-hidden', 'true');
        const m = document.createElement('span'); m.className = 'wm';
        wrap.style.display = 'inline-block';
        m.appendChild(wrap); el.appendChild(m); inners.push(wrap);
      }
    });
  });
  return inners;
}

if (!RM) {
  const io = new IntersectionObserver((es) => {
    es.forEach((e) => {
      if (!e.isIntersecting) return;
      gsap.to(e.target.__in, { yPercent: 0, duration: 0.9, ease: 'power4.out', stagger: 0.04 });
      io.unobserve(e.target);
    });
  }, { rootMargin: '0px 0px -10% 0px' });
  qa('[data-split]').forEach((el) => {
    const inners = splitWords(el);
    gsap.set(inners, { yPercent: 115 });
    el.__in = inners;
    io.observe(el);
  });
}

/* ---------- Generic reveal ---------- */
(() => {
  const items = qa('.reveal');
  if (!items.length) return;
  if (RM) { items.forEach((el) => el.classList.add('in')); return; }
  const io = new IntersectionObserver((es) => {
    es.forEach((e) => {
      if (!e.isIntersecting) return;
      const g = e.target.closest('.cards, .vgrid, .tiles, .iconbox-row, .klist, .core, .statbar');
      const d = g ? Math.min([...g.children].indexOf(e.target.closest('*')), 6) * 70 : 0;
      e.target.style.transitionDelay = d + 'ms';
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
  }, { rootMargin: '0px 0px -6% 0px' });
  items.forEach((el) => io.observe(el));
})();

/* failsafe: reveal anything visible that JS/IO missed */
function failsafe() {
  const vh = innerHeight * 1.3;
  qa('.reveal:not(.in)').forEach((el) => { if (el.getBoundingClientRect().top < vh) el.classList.add('in'); });
  qa('[data-split]').forEach((el) => {
    if (el.__in && el.getBoundingClientRect().top < vh && el.__in.some((s) => Math.abs(gsap.getProperty(s, 'yPercent')) > 2)) {
      gsap.set(el.__in, { yPercent: 0 });
    }
  });
}
addEventListener('load', () => { ScrollTrigger.refresh(); failsafe(); });
document.fonts?.ready.then(() => { ScrollTrigger.refresh(); failsafe(); });
document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'visible') failsafe(); });
let sfn = 0;
const sfi = setInterval(() => { failsafe(); if (++sfn > 8) clearInterval(sfi); }, 800);

/* ---------- Hero parallax ---------- */
if (!RM) {
  const hb = q('.hero__bg img');
  if (hb) gsap.fromTo(hb, { yPercent: -4, scale: 1.04 }, { yPercent: 8, scale: 1.12, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  qa('[data-parallax]').forEach((el) => {
    if (el.closest('.hero')) return;
    gsap.fromTo(el, { yPercent: -8 }, { yPercent: 8, ease: 'none', scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true } });
  });
}

/* ---------- Stat bar scroll fill ---------- */
const statbar = q('.statbar');
if (statbar) {
  if (RM) {
    statbar.style.setProperty('--fill', 1);
  } else {
    gsap.fromTo(statbar, { '--fill': 0 }, {
      '--fill': 1, ease: 'none',
      scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true },
    });
  }
}

/* ---------- Count-up ---------- */
qa('[data-count]').forEach((el) => {
  const t = parseFloat(el.dataset.count);
  if (RM) { el.textContent = Number.isInteger(t) ? t.toLocaleString() : t.toFixed(1); return; }
  const o = { v: 0 };
  ScrollTrigger.create({ trigger: el, start: 'top 92%', once: true, onEnter: () => gsap.to(o, { v: t, duration: 1.5, ease: 'power2.out', onUpdate: () => { el.textContent = Number.isInteger(t) ? Math.round(o.v).toLocaleString() : o.v.toFixed(1); } }) });
});

/* ---------- Accordion (FAQ) ---------- */
qa('[data-acc]').forEach((acc) => {
  const items = qa('.acc__item', acc);
  const setH = (it) => { const a = q('.acc__a', it); a.style.maxHeight = it.classList.contains('open') ? a.scrollHeight + 'px' : '0px'; };
  items.forEach((it) => {
    setH(it);
    q('.acc__q', it).addEventListener('click', () => {
      const open = it.classList.contains('open');
      items.forEach((o) => { o.classList.remove('open'); setH(o); });
      if (!open) { it.classList.add('open'); setH(it); }
    });
  });
  addEventListener('resize', () => items.forEach(setH));
});

/* ---------- Marquee (logos / testimonials) ---------- */
qa('[data-marquee]').forEach((track) => {
  if (RM || !track.children.length) return;
  track.innerHTML += track.innerHTML;
  let x = 0;
  const sp = parseFloat(track.dataset.marqueeSpeed || '0.4');
  let paused = false;
  track.addEventListener('pointerenter', () => (paused = true));
  track.addEventListener('pointerleave', () => (paused = false));
  const loop = () => { if (!paused) { x -= sp; if (Math.abs(x) >= track.scrollWidth / 2) x = 0; track.style.transform = `translate3d(${x}px,0,0)`; } requestAnimationFrame(loop); };
  loop();
});

/* ---------- Smart search + inventory filter ---------- */
qa('[data-search]').forEach((form) => {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const p = new URLSearchParams();
    new FormData(form).forEach((v, k) => { if (v) p.set(k, v); });
    location.href = form.dataset.search + (p.toString() ? '?' + p.toString() : '');
  });
});
qa('[data-filter-form]').forEach((form) => qa('select', form).forEach((s) => s.addEventListener('change', () => form.submit())));

/* ---------- Query form stepper + dependent make/model ---------- */
const qform = q('[data-query-form]');
if (qform) {
  const panels = qa('[data-step-panel]', qform);
  const tabs = qa('[data-step]', qform);
  const show = (n) => { panels.forEach((p) => (p.hidden = p.dataset.stepPanel !== String(n))); tabs.forEach((t) => t.setAttribute('aria-selected', t.dataset.step === String(n))); };
  tabs.forEach((t) => t.addEventListener('click', () => show(t.dataset.step)));
  qa('[data-step-next]', qform).forEach((b) => b.addEventListener('click', () => show(b.dataset.stepNext)));
  qa('[data-step-prev]', qform).forEach((b) => b.addEventListener('click', () => show(b.dataset.stepPrev)));
  show(1);
  const makeSel = qform.querySelector('[name="make"]');
  const modelSel = qform.querySelector('[data-model-select]');
  if (makeSel && modelSel) {
    const preset = modelSel.dataset.selected || '';
    const load = async () => {
      modelSel.innerHTML = '<option value="">Any model</option>';
      if (!makeSel.value) return;
      try {
        const res = await fetch(`/ajax/models?make=${encodeURIComponent(makeSel.value)}`);
        (await res.json()).forEach((m) => { const o = document.createElement('option'); o.value = m; o.textContent = m; if (m === preset) o.selected = true; modelSel.appendChild(o); });
      } catch (_) {}
    };
    makeSel.addEventListener('change', load);
    if (makeSel.value) load();
  }
}

/* ---------- Chat widget ---------- */
(() => {
  const fab = q('[data-chat-fab]'); const panel = q('[data-chat-panel]');
  if (!fab || !panel) return;
  const log = q('[data-chat-log]', panel); const quick = q('[data-chat-quick]', panel);
  const form = q('[data-chat-form]', panel); const input = form?.querySelector('input');
  let greeted = false;
  const add = (t, who) => { const el = document.createElement('div'); el.className = `chat-msg chat-msg--${who}`; el.textContent = t; log.appendChild(el); log.scrollTop = log.scrollHeight; };
  const setQuick = (items = []) => { quick.innerHTML = ''; items.forEach((x) => { const b = document.createElement('button'); b.type = 'button'; b.textContent = x; b.addEventListener('click', () => send(x)); quick.appendChild(b); }); };
  const send = async (text) => {
    add(text, 'user'); if (input) input.value = '';
    try {
      const res = await fetch('/assistant', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': q('meta[name=csrf-token]')?.content }, body: JSON.stringify({ message: text }) });
      const d = await res.json();
      add(d.reply || 'Thanks. A specialist will follow up shortly.', 'bot');
      setQuick(d.quick || []);
    } catch (_) { add('Sorry, I could not reach the server. Please call us or start an inquiry.', 'bot'); }
  };
  fab.addEventListener('click', () => {
    const open = panel.classList.toggle('is-open');
    if (open && !greeted) { greeted = true; add('Hi. I can help you find a vehicle or explain the inquiry process. What are you looking for?', 'bot'); setQuick(['Browse SUVs', 'How financing works', 'Start an inquiry']); }
  });
  q('[data-chat-close]', panel)?.addEventListener('click', () => panel.classList.remove('is-open'));
  form?.addEventListener('submit', (e) => { e.preventDefault(); const v = input.value.trim(); if (v) send(v); });
})();

/* ---------- Offer widget dismiss ---------- */
q('[data-offer-close]')?.addEventListener('click', (e) => e.target.closest('.offer-fab')?.remove());
