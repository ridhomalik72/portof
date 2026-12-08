const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];

function topo(c) {
  let p = '';
  for (let k = 0; k < 5; k++) {
    const cx = [200, 640, 420, 760, 120][k], cy = [180, 420, 640, 140, 560][k];
    for (let i = 1; i <= 9; i++) {
      let d = '';
      for (let a = 0; a <= 64; a++) {
        const t = a / 64 * 6.283, r = i * 17 * (1 + .2 * Math.sin(3 * t + k) + .1 * Math.sin(5 * t + i * .3));
        d += (a ? 'L' : 'M') + (cx + r * Math.cos(t) * 1.3).toFixed(0) + ' ' + (cy + r * Math.sin(t)).toFixed(0);
      }
      p += `<path d="${d}Z"/>`;
    }
  }
  return `url("data:image/svg+xml,${encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' width='900' height='800'><g fill='none' stroke='${c}' stroke-width='1.2'>${p}</g></svg>`)}")`;
}
document.documentElement.style.setProperty('--topo-d', topo('rgba(255,255,255,.07)') + ' 0 0/900px');
document.documentElement.style.setProperty('--topo-l', topo('rgba(0,0,0,.09)') + ' 0 0/900px');

// Nav + Mascot
const links = $$('nav a'), ms = $('#ms'), secs = ['home', 'about', 'portfolio', 'contact'].map(i => $('#' + i));
function mascot(a) {
  if (!a) return;
  ms.style.left = (a.offsetLeft + a.offsetWidth / 2 - 19) + 'px';
}
function nav() {
  const y = scrollY + innerHeight * .4;
  let n = 0;
  secs.forEach((s, i) => { if (s.offsetTop <= y) n = i; });
  if ($('#gal').offsetTop <= y && y < $('#contact').offsetTop) n = 2;
  links.forEach((a, i) => a.classList.toggle('on', i === n));
  mascot(links[n]);
  ms.classList.toggle('hero', n === 0);
  const lt = prog($('#ptw')) > .82 || y > $('#pf').offsetTop;
  document.body.classList.toggle('lt', lt);
}
links.forEach(a => a.onclick = e => {
  e.preventDefault();
  const t = a.getAttribute('href') == '#portfolio' ? '#pf' : a.getAttribute('href');
  go($(t).offsetTop);
});

function prog(el) {
  const r = el.getBoundingClientRect();
  return Math.min(1, Math.max(0, -r.top / (el.offsetHeight - innerHeight)));
}
function fx() {
  const p = prog($('#home'));
  $('#ht').style.opacity = Math.min(1, Math.max(0, (p - .3) * 4));
  $('#ht').style.transform = `scale(${1.1 - p * .1})`;
  $('#hov').style.opacity = Math.max(0, (p - .55) * 2.2);

  const tp = Math.min(1, p / .32), tq = tp * tp * (3 - 2 * tp);
  $('#htr').style.transform = `scale(${1 + tq * 1.9})`;
  $('#htr').style.opacity = 1 - Math.max(0, (tp - .5) / .5);
  const bt = `translateY(${-Math.min(1, p * 1.6) * 4.1}vh)`;
  $('#hb').style.transform = bt;
  $('#hp').style.transform = bt;

  galFx();

  const z = prog($('#ptw')), e3 = x => 1 - Math.pow(1 - x, 3), up = Math.min(1, z / .16);
  const t = Math.max(0, Math.min(1, (z - .5) / .5)), te = t * t * (3 - 2 * t);
  const sc = (.9 + .1 * e3(Math.min(1, z / .4))) * Math.exp(Math.log(110) * te);
  $('#pw').style.transform = `translateY(${(1 - e3(up)) * 60}vh) scale(${sc}) rotate(${-5 * te}deg)`;
  $('#pw').style.opacity = Math.min(1, up * 2);
  $('#pfill').style.opacity = Math.max(0, Math.min(1, (z - .84) / .1));

  $$('.tl').forEach(tl => {
    const box = tl.querySelector('.exp-scroll');
    const its = [...tl.querySelectorAll('.it')];
    if (!its.length) return;
    let best = its[0], bd = 1e9;
    if (box) {
      const refY = box.getBoundingClientRect().top + box.clientHeight * 0.32;
      its.forEach(i => {
        const d = Math.abs(i.getBoundingClientRect().top - refY);
        if (d < bd) { bd = d; best = i; }
      });
    } else {
      its.forEach(i => {
        const d = Math.abs(i.getBoundingClientRect().top - innerHeight * .45);
        if (d < bd) { bd = d; best = i; }
      });
    }
    its.forEach(i => i.classList.toggle('act', i === best));
  });
  nav();
}

let cur = scrollY, tgt = scrollY, own = scrollY, raf = 0;
const mx = () => document.documentElement.scrollHeight - innerHeight;
function kick() { if (!raf) raf = requestAnimationFrame(tick); }
function go(y) { tgt = Math.max(0, Math.min(mx(), y)); kick(); }
function tick() {
  raf = 0;
  cur += (tgt - cur) * .075;
  if (Math.abs(tgt - cur) < .3) cur = tgt;
  own = cur;
  scrollTo(0, cur);
  if (cur !== tgt) kick();
}
addEventListener('wheel', e => {
  if (e.ctrlKey || Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
  const expBox = e.target.closest && e.target.closest('.exp-scroll');
  if (expBox) {
    const dy = e.deltaY * (e.deltaMode ? 32 : 1);
    const atTop = expBox.scrollTop <= 0 && dy < 0;
    const atBottom = expBox.scrollTop + expBox.clientHeight >= expBox.scrollHeight - 2 && dy > 0;
    if (!atTop && !atBottom) return;
  }
  e.preventDefault();
  tgt = Math.max(0, Math.min(mx(), tgt + e.deltaY * (e.deltaMode ? 32 : 1) * .9));
  kick();
}, { passive: false });
addEventListener('scroll', () => { if (Math.abs(scrollY - own) > 2) { cur = tgt = own = scrollY; } fx(); }, { passive: true });
addEventListener('resize', fx);

const io = new IntersectionObserver(es => es.forEach(e => e.isIntersecting && e.target.classList.add('v')), { threshold: .12 });
$$('.rv').forEach(e => io.observe(e));

const galItems = (window.SITE_DATA && window.SITE_DATA.gallery) || [];
const GAL = { cam: 2.55, pow: 2.2, tail: .45, far: 3.1, near: .35 };
const galPh = galItems.map((g, i) => {
  const d = document.createElement('div');
  d.className = 'ph';
  d.innerHTML = `<img src="${g.img}" alt="${g.cap}"><span>${g.cap}</span>`;
  $('#gs').append(d);
  // cadangan bila data galeri tidak punya z: sebar spiral dari dekat ke jauh
  const ang = i * 2.399;
  const k = 1 + i * .22;
  return {
    el: d,
    x: g.x ?? Math.cos(ang) * 14 * k,
    y: g.y ?? Math.sin(ang) * 11 * k,
    z: g.z ?? 1.2 + i * .22,
    r: g.r ?? ((i % 2 ? 1 : -1) * (3 + i % 4 * 2))
  };
});
const clamp01 = x => Math.min(1, Math.max(0, x));
const sm = x => (x = clamp01(x), x * x * (3 - 2 * x));

function galFx() {
  if (!galPh.length) return;
  const g = $('#gal'), r = g.getBoundingClientRect();
  const run = g.offsetHeight - innerHeight + innerHeight * GAL.tail;
  const u = clamp01(-r.top / run);
  const cam = GAL.cam * Math.pow(u, GAL.pow);
  galPh.forEach(p => {
    const d = p.z - cam;
    if (d < .12) { p.el.style.visibility = 'hidden'; return; }
    const s = 1 / d;
    const o = sm((GAL.far - d) / 1.0) * sm((d - GAL.near) / .5);
    if (o <= .003) { p.el.style.visibility = 'hidden'; return; }
    p.el.style.visibility = 'visible';
    p.el.style.opacity = o.toFixed(3);
    p.el.style.zIndex = Math.round(1000 - d * 100);
    p.el.style.transform = `translate(-50%,-50%) translate(${(p.x * s).toFixed(2)}vw,${(p.y * s).toFixed(2)}vh) rotate(${p.r}deg) scale(${s.toFixed(4)})`;
  });
}

const tabKeys = ['projects', 'certificates', 'skills'];
let tab = 0;
function render(n) {
  tab = n;
  const key = tabKeys[n];
  $$('#tabs button').forEach((b, i) => b.classList.toggle('on', i === n));
  const list = (window.SITE_DATA && window.SITE_DATA[key]) || [];
  $('#trk').innerHTML = list.map((c, i) => `
    <div class="card" style="animation-delay:${i * .08}s">
      <div class="img"><img src="${c.image}" alt="${c.title}"></div>
      <h3>${c.title}</h3>
      <p>${c.desc}</p>
      <a class="btn" href="detail.php?type=${key}&i=${i}">Details →</a>
    </div>
  `).join('');
  $('#trk').scrollLeft = 0;
  cards();
}
$$('#tabs button').forEach((b, i) => b.onclick = () => render(i));
$$('.folder').forEach(f => f.onclick = () => { render(+f.dataset.t); go($('#pf').offsetTop); });

function cards() {
  const t = $('#trk'), m = t.scrollLeft + t.clientWidth / 2;
  let b = 0, bd = 1e9;
  [...t.children].forEach((c, i) => {
    const d = Math.abs(c.offsetLeft + c.offsetWidth / 2 - m);
    c.style.setProperty('--s', (1 - Math.min(.07, d / t.clientWidth * .1)).toFixed(3));
    if (d < bd) { bd = d; b = i; }
  });
  return b;
}
$('#trk').addEventListener('scroll', cards, { passive: true });

function slide(i) {
  const t = $('#trk');
  if (!t.children.length) return;
  const c = t.children[Math.max(0, Math.min(t.children.length - 1, i))];
  if (t._a) cancelAnimationFrame(t._a);
  t.classList.add('go');
  const s = t.scrollLeft;
  const d = Math.max(0, Math.min(t.scrollWidth - t.clientWidth, c.offsetLeft - (t.clientWidth - c.offsetWidth) / 2)) - s;
  const T = 1000, t0 = performance.now(), ez = x => x < .5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2;
  (function f(now) {
    const k = Math.min(1, (now - t0) / T);
    t.scrollLeft = s + d * ez(k);
    if (k < 1) t._a = requestAnimationFrame(f);
    else t.classList.remove('go');
  })(t0);
}
function pulse(btn) {
  const r = btn.getBoundingClientRect(), q = $('#pf').getBoundingClientRect(), g = document.createElement('i'), s = 46;
  g.className = 'rp';
  Object.assign(g.style, { width: s + 'px', height: s + 'px', left: r.left - q.left + r.width / 2 - s / 2 + 'px', top: r.top - q.top + r.height / 2 - s / 2 + 'px' });
  $('#bub').append(g);
  g.animate([{ transform: 'scale(.6)', opacity: .7 }, { transform: 'scale(3.4)', opacity: 0 }], { duration: 900, easing: 'cubic-bezier(.2,.7,.3,1)' }).onfinish = () => g.remove();
}
function step(d, btn) { slide(cards() + d); if (btn) pulse(btn); }

const trk = $('#trk');
$('#pl').onclick = () => step(-1, $('#pl'));
$('#pr').onclick = () => step(1, $('#pr'));
render(0);

const savedComments = (window.SITE_DATA && window.SITE_DATA.comments) || [];
const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const row = c => `<div class="cm">${c[3] ? `<img class="av" src="${esc(c[3])}" alt="">` : ''}<div><b>${esc(c[0])}</b><span>${esc(c[1])}</span></div><time>${esc(c[2])}</time></div>`;
$('#cl').innerHTML = savedComments.map(row).join('');
let n = (window.SITE_DATA && window.SITE_DATA.commentTotal) || savedComments.length;
$('#cnt').textContent = `(${n})`;

function toast(m) {
  const t = $('#toast');
  t.textContent = m;
  t.classList.add('s');
  setTimeout(() => t.classList.remove('s'), 2200);
}
async function post(url, fd, btn) {
  btn.disabled = true;
  try {
    const r = await fetch(url, { method: 'POST', body: fd });
    const j = await r.json();
    if (!r.ok || !j.ok) throw new Error(j.error || 'Gagal mengirim');
    return j;
  } catch (e) {
    toast(e.message === 'Failed to fetch' ? 'Server PHP tidak merespons' : e.message);
    return null;
  } finally {
    btn.disabled = false;
  }
}
$('#msend').onclick = async () => {
  if (!$('#mn').value.trim() || !$('#me').value.trim() || !$('#mm').value.trim()) {
    return toast('Lengkapi nama, email, dan pesan dulu ya');
  }
  const fd = new FormData();
  fd.append('name', $('#mn').value);
  fd.append('email', $('#me').value);
  fd.append('message', $('#mm').value);
  const j = await post('api/message.php', fd, $('#msend'));
  if (!j) return;
  $('#mn').value = $('#me').value = $('#mm').value = '';
  toast('Pesan terkirim ✓');
};
$('#ca').onchange = e => {
  const f = e.target.files[0];
  if (f && f.size > 5 * 1024 * 1024) {
    e.target.value = '';
    $('#flbl').childNodes[0].textContent = '🖼 Choose Profile Photo';
    return toast('Ukuran foto maksimal 5MB');
  }
  if (f) $('#flbl').childNodes[0].textContent = '🖼 ' + f.name;
};
$('#cs').onclick = async () => {
  if (!$('#cc').value.trim()) return toast('Isi komentar dulu ya');
  const fd = new FormData();
  fd.append('name', $('#cn').value);
  fd.append('body', $('#cc').value);
  if ($('#ca').files[0]) fd.append('avatar', $('#ca').files[0]);
  const j = await post('api/comment.php', fd, $('#cs'));
  if (!j) return;
  $('#cl').insertAdjacentHTML('afterbegin', row(j.comment));
  n = j.total;
  $('#cnt').textContent = `(${n})`;
  $('#cn').value = $('#cc').value = $('#ca').value = '';
  $('#flbl').childNodes[0].textContent = '🖼 Choose Profile Photo';
  toast('Komentar terkirim ✓');
};
fx();

const mf = $('#mf');
let awakeT = 0;
addEventListener('mousemove', e => {
  const r = mf.getBoundingClientRect(), cx = r.left + r.width / 2, cy = r.top + r.height / 2;
  const dx = e.clientX - cx, dy = e.clientY - cy, d = Math.hypot(dx, dy) || 1, k = Math.min(1, d / 260);
  const ux = dx / d * k, uy = dy / d * k, s = mf.style;
  s.setProperty('--hx', (ux * 3.5).toFixed(2) + 'px');
  s.setProperty('--hy', (uy * 2.5).toFixed(2) + 'px');
  s.setProperty('--hr', (ux * 9).toFixed(2) + 'deg');
  ms.style.setProperty('--ex', (ux * 2.4).toFixed(2) + 'px');
  ms.style.setProperty('--ey', (uy * 2.2).toFixed(2) + 'px');
  ms.classList.add('awake');
  clearTimeout(awakeT);
  awakeT = setTimeout(() => ms.classList.remove('awake'), 1500);
}, { passive: true });
document.addEventListener('mouseleave', () => {
  [mf.style, ms.style].forEach(s => ['--hx', '--hy', '--hr', '--ex', '--ey'].forEach(v => s.removeProperty(v)));
});
(function blink() {
  ms.classList.add('blink');
  setTimeout(() => ms.classList.remove('blink'), 140);
  setTimeout(blink, 2800 + Math.random() * 2800);
})();

(() => {
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const STEP = .3, CELL = 12;
  const items = [...document.querySelectorAll('.light,.pfill,#gal')].map(el => {
    if (getComputedStyle(el).position === 'static') el.style.position = 'relative';
    el.style.isolation = 'isolate';
    const c = document.createElement('canvas');
    c.className = 'tc';
    el.prepend(c);
    return { el, c, ctx: c.getContext('2d'), vis: false };
  });
  const io = new IntersectionObserver(es => es.forEach(e => {
    const it = items.find(i => i.el === e.target);
    if (it) it.vis = e.isIntersecting;
  }), { rootMargin: '100px' });
  items.forEach(i => io.observe(i.el));

  const cur = { x: -9999, y: -9999, a: 0, tx: -9999, ty: -9999, on: false, cx: 0, cy: 0 }, rip = [];
  addEventListener('pointermove', e => {
    cur.cx = e.clientX; cur.cy = e.clientY; cur.on = true;
    if (cur.x < -9000) { cur.x = e.clientX + scrollX; cur.y = e.clientY + scrollY; }
  }, { passive: true });
  document.addEventListener('mouseleave', () => cur.on = false);
  addEventListener('pointerdown', e => {
    rip.push({ x: e.clientX + scrollX, y: e.clientY + scrollY, t: performance.now() / 1000 });
    if (rip.length > 6) rip.shift();
  });

  function H(x, y, t) {
    let v = Math.sin(x * .0043 + t * .22 + 1.4 * Math.sin(y * .0031 + t * .15)) +
      .9 * Math.sin(y * .0049 - t * .19 + 1.2 * Math.sin(x * .0027 - t * .11)) +
      .55 * Math.sin((x + y) * .0023 + t * .12) +
      .4 * Math.sin((x - y) * .0037 - t * .08 + 2);
    if (cur.a > .01) {
      const dx = x - cur.x, dy = y - cur.y;
      v += cur.a * 2 * Math.exp(-(dx * dx + dy * dy) / 45000);
    }
    for (let k = 0; k < rip.length; k++) {
      const r = rip[k], age = t - r.t;
      if (age > 3.2 || age < 0) continue;
      const d = Math.hypot(x - r.x, y - r.y) - age * 380;
      v += 1.1 * Math.exp(-age * 1.05) * Math.exp(-d * d / 9800) * Math.cos(d * .065);
    }
    return v;
  }

  const SEG = [[], [3, 0], [0, 1], [3, 1], [1, 2], [3, 0, 1, 2], [0, 2], [3, 2], [3, 2], [0, 2], [0, 1, 3, 2], [1, 2], [3, 1], [0, 1], [3, 0]];
  function draw(it, t) {
    const { el, c, ctx } = it, r = el.getBoundingClientRect(), w = Math.round(r.width), h = Math.min(Math.round(r.height), 6000);
    if (c.width !== w || c.height !== h) { c.width = w; c.height = h; }
    ctx.clearRect(0, 0, w, h);
    const top = Math.max(0, -r.top - CELL), bot = Math.min(h, innerHeight - r.top + CELL);
    if (bot <= top) return;
    const oy = r.top + scrollY, ox = r.left + scrollX, r0 = Math.floor(top / CELL), r1 = Math.ceil(bot / CELL);
    const cols = Math.ceil(w / CELL), nr = r1 - r0 + 1, nc = cols + 1, F = new Float32Array(nr * nc);
    for (let j = 0; j < nr; j++) for (let i = 0; i < nc; i++) F[j * nc + i] = H(ox + i * CELL, oy + (r0 + j) * CELL, t);
    const thin = new Path2D(), thick = new Path2D();
    for (let j = 0; j < nr - 1; j++) for (let i = 0; i < nc - 1; i++) {
      const a = F[j * nc + i], b = F[j * nc + i + 1], cc = F[(j + 1) * nc + i + 1], d = F[(j + 1) * nc + i];
      const lo = Math.min(a, b, cc, d), hi = Math.max(a, b, cc, d);
      for (let k = Math.ceil(lo / STEP); k <= Math.floor(hi / STEP); k++) {
        const lv = k * STEP, m = (a > lv ? 1 : 0) | (b > lv ? 2 : 0) | (cc > lv ? 4 : 0) | (d > lv ? 8 : 0), s = SEG[m];
        if (!s || !s.length) continue;
        const x0 = i * CELL, y0 = (r0 + j) * CELL, P = k % 5 === 0 ? thick : thin;
        const pt = e => e === 0 ? [x0 + CELL * (lv - a) / (b - a), y0] : e === 1 ? [x0 + CELL, y0 + CELL * (lv - b) / (cc - b)] : e === 2 ? [x0 + CELL * (lv - d) / (cc - d), y0 + CELL] : [x0, y0 + CELL * (lv - a) / (d - a)];
        for (let q = 0; q < s.length; q += 2) {
          const p1 = pt(s[q]), p2 = pt(s[q + 1]);
          P.moveTo(p1[0], p1[1]); P.lineTo(p2[0], p2[1]);
        }
      }
    }
    ctx.lineWidth = 1; ctx.lineJoin = 'round'; ctx.strokeStyle = 'rgba(20,30,50,.085)'; ctx.stroke(thin);
    ctx.lineWidth = 1.2; ctx.strokeStyle = 'rgba(20,30,50,.17)'; ctx.stroke(thick);
  }

  let last = 0;
  function loop(ms) {
    requestAnimationFrame(loop);
    if (document.hidden || ms - last < 30) return;
    last = ms;
    const t = reduce ? 0 : ms / 1000, now = ms / 1000;
    if (cur.on) { cur.tx = cur.cx + scrollX; cur.ty = cur.cy + scrollY; }
    cur.a += ((cur.on && !reduce ? 1 : 0) - cur.a) * .08;
    if (cur.tx > -9000) { cur.x += (cur.tx - cur.x) * .2; cur.y += (cur.ty - cur.y) * .2; }
    for (let k = rip.length - 1; k >= 0; k--) if (now - rip[k].t > 3.2) rip.splice(k, 1);
    for (const it of items) if (it.vis) draw(it, t);
  }
  requestAnimationFrame(loop);
})();

const expScrollEl = $('#expScroll');
if (expScrollEl) {
  expScrollEl.addEventListener('scroll', () => {
    const its = [...expScrollEl.querySelectorAll('.it')];
    const refY = expScrollEl.getBoundingClientRect().top + expScrollEl.clientHeight * 0.32;
    let best = its[0], bd = 1e9;
    its.forEach(i => {
      const d = Math.abs(i.getBoundingClientRect().top - refY);
      if (d < bd) { bd = d; best = i; }
    });
    its.forEach(i => i.classList.toggle('act', i === best));
  }, { passive: true });
}
