(() => {
  const root = document.documentElement;
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
  const darkMQ = matchMedia('(prefers-color-scheme: dark)');
  const isDark = () => (root.dataset.theme ? root.dataset.theme === 'dark' : darkMQ.matches);
  const css = (n) => getComputedStyle(root).getPropertyValue(n).trim();

  /* تم: data-dark آیکن داک را عوض می‌کند، listenerها رنگ canvasها را تازه می‌کنند */
  const themeListeners = [];
  const syncTheme = () => {
    root.toggleAttribute('data-dark', isDark());
    themeListeners.forEach((f) => f());
  };
  syncTheme();
  darkMQ.addEventListener?.('change', syncTheme);
  // تم جدید به شکل دایره از وسط دکمه باز می‌شود و کل صفحه را می‌گیرد
  const themeBtn = document.getElementById('themeBtn');
  themeBtn?.addEventListener('click', () => {
    const next = isDark() ? 'light' : 'dark';
    const apply = () => {
      root.dataset.theme = next;
      try { localStorage.setItem('theme', next); } catch (e) {}
      syncTheme();
    };
    if (!document.startViewTransition || reduce) return apply();
    const r = themeBtn.getBoundingClientRect(), x = r.left + r.width / 2, y = r.top + r.height / 2;
    const end = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
    document.startViewTransition(apply).ready.then(() => root.animate(
      { clipPath: [`circle(0 at ${x}px ${y}px)`, `circle(${end}px at ${x}px ${y}px)`] },
      { duration: 600, easing: 'cubic-bezier(.2,.7,.2,1)', pseudoElement: '::view-transition-new(root)' }));
  });

  /* گرید چشمک‌زن (Flickering Grid) — بالای هیرو و داخل کارت تماس؛ چند خانه نارنجی لوگو.
     با glow، خانه‌های نزدیک نشانگر روشن و نارنجی می‌شوند */
  const flickerGrid = (cv, { sq = 3, gap = 5, maxOp = 0.26, chance = 0.35, tintP = 0.035, glow = null } = {}) => {
    if (!cv) return;
    const ctx = cv.getContext('2d');
    const step = sq + gap, R = 110;
    let cols = 0, rows = 0, ops, tint, dpr = 1, rgb = css('--grid'), acc = '242,106,15', raf = 0, last = 0, visible = true;
    let px = -1e4, py = -1e4, heat = 0, heatTo = 0;
    const size = () => {
      dpr = Math.min(2, devicePixelRatio || 1);
      cv.width = cv.clientWidth * dpr; cv.height = cv.clientHeight * dpr;
      cols = Math.ceil(cv.clientWidth / step); rows = Math.ceil(cv.clientHeight / step);
      ops = new Float32Array(cols * rows).map(() => Math.random() * maxOp);
      tint = new Uint8Array(cols * rows).map(() => (Math.random() < tintP ? 1 : 0));
    };
    const paint = () => {
      ctx.clearRect(0, 0, cv.width, cv.height);
      for (let i = 0; i < cols; i++) for (let j = 0; j < rows; j++) {
        const k = i * rows + j, x = i * step, y = j * step;
        let b = 0;
        if (heat > 0.01) {
          const d = Math.hypot(x - px, y - py);
          if (d < R) b = (1 - d / R) ** 2 * heat;
        }
        if (b > 0.02) ctx.fillStyle = `rgba(${acc},${Math.min(1, ops[k] * 1.6 + b * 0.85)})`;
        else ctx.fillStyle = tint[k] ? `rgba(${acc},${ops[k] * 2.6})` : `rgba(${rgb},${ops[k]})`;
        ctx.fillRect(x * dpr, y * dpr, sq * dpr, sq * dpr);
      }
    };
    const loop = (t) => {
      const dt = Math.min(0.1, (t - last) / 1000); last = t;
      for (let k = 0; k < ops.length; k++) if (Math.random() < chance * dt) ops[k] = Math.random() * maxOp;
      heat += (heatTo - heat) * Math.min(1, dt * 8);
      paint();
      raf = visible ? requestAnimationFrame(loop) : 0;
    };
    size(); paint();
    let rw = innerWidth;
    addEventListener('resize', () => { if (innerWidth !== rw) { rw = innerWidth; size(); paint(); } });
    const retint = () => { rgb = css('--grid'); acc = isDark() ? '255,138,42' : '242,106,15'; paint(); };
    themeListeners.push(retint); retint();
    if (reduce) return;
    if (glow && fine) {
      glow.addEventListener('pointermove', (e) => {
        const r = cv.getBoundingClientRect();
        px = e.clientX - r.left; py = e.clientY - r.top; heatTo = 1;
      });
      glow.addEventListener('pointerleave', () => { heatTo = 0; });
    }
    new IntersectionObserver((es) => {
      visible = es[0].isIntersecting;
      if (visible && !raf) { last = performance.now(); raf = requestAnimationFrame(loop); }
    }).observe(cv);
  };
  flickerGrid(document.getElementById('flicker'));

  /* کارت تماس: گرید زنده + نور لبه که دنبال نشانگر می‌آید */
  const cCard = document.querySelector('.contact-card');
  if (cCard) {
    flickerGrid(cCard.querySelector('.cgrid'), { sq: 3, gap: 4.5, maxOp: 0.38, chance: 0.55, tintP: 0.06, glow: cCard });
    if (fine && !reduce) {
      cCard.addEventListener('pointermove', (e) => {
        const r = cCard.getBoundingClientRect();
        cCard.style.setProperty('--mx', `${e.clientX - r.left}px`);
        cCard.style.setProperty('--my', `${e.clientY - r.top}px`);
        cCard.classList.add('hot');
      });
      cCard.addEventListener('pointerleave', () => cCard.classList.remove('hot'));
    }
  }

  /* بخش‌های پایین صفحه: در حالت عادی دیده می‌شوند، فقط یک بار هنگام ورود انیمیت می‌شوند */
  if (!reduce && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => es.forEach((e) => {
      if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { threshold: 0.2 });
    document.querySelectorAll('.reveal').forEach((el) => {
      if (el.getBoundingClientRect().top > innerHeight) io.observe(el);
    });
  }

  /* افکت نقطه‌ای روی کارت پروژه (Canvas Reveal) */
  const carousel = matchMedia('(max-width: 620px)');
  const opac = [0.3, 0.3, 0.3, 0.5, 0.5, 0.5, 0.8, 0.8, 0.8, 1];
  document.querySelectorAll('.proj').forEach((card) => {
    const vis = card.querySelector('.proj-vis');
    const cv = vis.querySelector('canvas');
    const ctx = cv.getContext('2d');
    const rgb = card.dataset.color, cell = 6, dot = 2;
    let dots = [], w = 0, h = 0, raf = 0, t0 = 0, active = false;
    const setup = () => {
      const dpr = Math.min(2, devicePixelRatio || 1);
      w = vis.clientWidth; h = vis.clientHeight;
      cv.width = w * dpr; cv.height = h * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      const cx = w / 2, cy = h / 2, m = Math.hypot(cx, cy);
      dots = [];
      for (let x = 1; x < w; x += cell) for (let y = 1; y < h; y += cell) {
        dots.push({ x, y, d: Math.hypot(x - cx, y - cy) / m, r: Math.random(), s: 100 + Math.random() * 260 });
      }
    };
    const rest = () => {
      ctx.clearRect(0, 0, w, h);
      ctx.fillStyle = `rgba(${css('--grid')},.13)`;
      for (const p of dots) ctx.fillRect(p.x, p.y, dot, dot);
    };
    const draw = (t) => {
      const el = t - t0, base = `rgba(${css('--grid')},.13)`;
      ctx.clearRect(0, 0, w, h);
      for (const p of dots) {
        ctx.fillStyle = base; ctx.fillRect(p.x, p.y, dot, dot);
        let a;
        if (active) {
          const appear = p.d * 650 + p.r * 160;
          a = el < appear ? 0 : opac[(Math.floor((t + p.r * 1000) / p.s) * 7 + Math.floor(p.r * 97)) % 10] * Math.min(1, (el - appear) / 180);
        } else {
          a = Math.max(0, 1 - el / 450) * opac[Math.floor(p.r * 10)];
        }
        if (a > 0) { ctx.fillStyle = `rgba(${rgb},${a})`; ctx.fillRect(p.x, p.y, dot, dot); }
      }
      if (!active && el > 450) { rest(); raf = 0; return; }
      raf = requestAnimationFrame(draw);
    };
    const on = () => {
      if (active) return;
      active = true; card.classList.add('on');
      if (reduce) return;
      t0 = performance.now(); if (!raf) raf = requestAnimationFrame(draw);
    };
    const off = () => {
      if (!active) return;
      active = false; card.classList.remove('on');
      if (reduce) return;
      t0 = performance.now(); if (!raf) raf = requestAnimationFrame(draw);
    };
    setup(); rest();
    let rw = innerWidth;
    addEventListener('resize', () => { if (innerWidth !== rw) { rw = innerWidth; setup(); if (!raf) rest(); } });
    themeListeners.push(() => { if (!raf) rest(); });
    card.addEventListener('mouseenter', on);
    card.addEventListener('mouseleave', off);
    card.addEventListener('focusin', on);
    card.addEventListener('focusout', off);
    // لمسی: کارتی که در اسلایدر کامل دیده می‌شود (یا وسط صفحه است) روشن می‌شود
    if (!fine && 'IntersectionObserver' in window) {
      const opts = carousel.matches ? { root: card.parentElement, threshold: 0.75 } : { rootMargin: '-35% 0px -35% 0px' };
      new IntersectionObserver((es) => es.forEach((e) => (e.isIntersecting ? on() : off())), opts).observe(card);
    }
  });

  /* نقطه‌های اسلایدر پروژه‌ها در موبایل */
  const list = document.querySelector('.projects');
  const dots = [...document.querySelectorAll('.proj-dots i')];
  if (list && dots.length && 'IntersectionObserver' in window) {
    const cards = [...list.children];
    const dio = new IntersectionObserver((es) => es.forEach((e) => {
      if (e.isIntersecting && carousel.matches) {
        const i = cards.indexOf(e.target);
        dots.forEach((d, k) => d.classList.toggle('on', k === i));
      }
    }), { root: list, threshold: 0.6 });
    cards.forEach((c) => dio.observe(c));
  }

  /* نقشه‌ی مشارکت گیت‌هاب */
  const cal = document.getElementById('cal');
  // اولین بار که دیده شد موج شروع می‌شود؛ بیرون از صفحه متوقف می‌ماند
  if (cal && !reduce && 'IntersectionObserver' in window) {
    new IntersectionObserver((es) => {
      const v = es[0].isIntersecting;
      if (v) cal.classList.add('wave');
      cal.classList.toggle('run', v);
    }, { threshold: 0.2 }).observe(cal);
  }
  // در موبایل جدیدترین هفته‌ها اول دیده شوند
  const calScroll = document.querySelector('.cal-scroll');
  if (calScroll) calScroll.scrollLeft = calScroll.scrollWidth;

  /* داک با بزرگ‌نمایی */
  const dock = document.getElementById('dock');
  if (dock && fine && !reduce) {
    const its = [...dock.querySelectorAll('.it')];
    dock.addEventListener('mousemove', (e) => its.forEach((a) => {
      const r = a.getBoundingClientRect();
      const d = Math.abs(e.clientX - (r.left + r.width / 2));
      const s = 42 + 20 * Math.max(0, 1 - d / 110);
      a.style.width = a.style.height = s + 'px';
    }));
    dock.addEventListener('mouseleave', () => its.forEach((a) => { a.style.width = a.style.height = ''; }));
  }

  /* کپی ایمیل و شماره */
  const note = document.getElementById('note');
  document.querySelectorAll('[data-copy]').forEach((b) => b.addEventListener('click', () => {
    const select = () => {
      const r = document.createRange();
      r.selectNodeContents(b.querySelector('.ltr'));
      const s = getSelection(); s.removeAllRanges(); s.addRange(r);
      note.textContent = note.dataset.fallback;
    };
    try {
      navigator.clipboard.writeText(b.dataset.copy).then(() => { note.textContent = note.dataset.copied; }, select);
    } catch (e) { select(); }
  }));

  /* جرقه‌ی کلیک (Click Spark) */
  const sc = document.getElementById('sparks');
  if (!sc || reduce) return;
  const sx = sc.getContext('2d');
  let sparks = [], sraf = 0;
  const sres = () => {
    const d = Math.min(2, devicePixelRatio || 1);
    sc.width = innerWidth * d; sc.height = innerHeight * d; sx.setTransform(d, 0, 0, d, 0, 0);
  };
  sres(); addEventListener('resize', sres);
  const sdraw = (t) => {
    sx.clearRect(0, 0, innerWidth, innerHeight);
    sparks = sparks.filter((s) => t - s.t < 400);
    const c = isDark() ? '255,138,42' : '242,106,15';
    for (const s of sparks) {
      const p = (t - s.t) / 400, e = 1 - Math.pow(1 - p, 3), d1 = 5 + e * 22, len = 9 * (1 - e);
      sx.strokeStyle = `rgba(${c},${1 - p})`; sx.lineWidth = 1.6; sx.lineCap = 'round';
      sx.beginPath();
      sx.moveTo(s.x + Math.cos(s.a) * d1, s.y + Math.sin(s.a) * d1);
      sx.lineTo(s.x + Math.cos(s.a) * (d1 + len), s.y + Math.sin(s.a) * (d1 + len));
      sx.stroke();
    }
    sraf = sparks.length ? requestAnimationFrame(sdraw) : 0;
  };
  addEventListener('pointerdown', (e) => {
    const t = performance.now();
    for (let i = 0; i < 8; i++) sparks.push({ x: e.clientX, y: e.clientY, a: (i / 8) * Math.PI * 2, t });
    if (!sraf) sraf = requestAnimationFrame(sdraw);
  });
})();
