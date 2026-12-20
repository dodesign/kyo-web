/* 最近見た商品・お気に入り・問い合わせフォーム（お客様のブラウザに覚えさせる。会員登録は要らない） */
(function () {
  if (!window.MM) return;
  var LS = window.localStorage;
  function get(k) { try { return JSON.parse(LS.getItem(k) || '[]') || []; } catch (e) { return []; } }
  function set(k, v) { try { LS.setItem(k, JSON.stringify(v)); } catch (e) {} }
  function post(data, cb) {
    var x = new XMLHttpRequest(), body = [];
    for (var k in data) body.push(encodeURIComponent(k) + '=' + encodeURIComponent(data[k]));
    x.open('POST', MM.ajax); x.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    x.onload = function () { var r = null; try { r = JSON.parse(x.responseText); } catch (e) {} if (cb) cb(r); };
    x.onerror = function () { if (cb) cb(null); };
    x.send(body.join('&'));
  }

  /* 最近見た商品 */
  var hist = get('mm_hist'), id = parseInt(MM.id, 10) || 0;
  var before = hist.filter(function (v) { return v !== id; });
  if (id) {
    if (hist[0] !== id && before.length) post({ action: 'mm_view', nonce: MM.nonce, id: id, prev: before.slice(0, 3).join(',') });
    set('mm_hist', [id].concat(before).slice(0, 20));
  }

  /* カードを後から入れる枠: data-mm-cards="history|fav" data-count="4" */
  function fill(box) {
    var kind = box.getAttribute('data-mm-cards'), n = parseInt(box.getAttribute('data-count'), 10) || 4;
    var ids = (kind === 'fav' ? get('mm_fav') : before).slice(0, n);
    var wrap = box.closest('[data-mm-wrap]') || box;
    if (!ids.length) { wrap.classList.add('is-empty'); box.innerHTML = ''; return; }
    post({ action: 'mm_cards', ids: ids.join(','), layout: box.getAttribute('data-layout') || 'six' }, function (r) {
      if (r && r.success && r.data) { box.innerHTML = r.data; wrap.classList.remove('is-empty'); wrap.hidden = false; }
      else wrap.classList.add('is-empty');
    });
  }
  var boxes = document.querySelectorAll('[data-mm-cards]');
  for (var i = 0; i < boxes.length; i++) fill(boxes[i]);

  /* お気に入り */
  function favCount() {
    var n = get('mm_fav').length, els = document.querySelectorAll('.mm-favnum');
    for (var i = 0; i < els.length; i++) { els[i].textContent = n; els[i].hidden = !n; }
  }
  favCount();
  var fb = document.querySelector('.mm-fav');
  if (fb && id) {
    var paint = function () {
      var on = get('mm_fav').indexOf(id) > -1;
      fb.classList.toggle('is-on', on); fb.setAttribute('aria-pressed', on ? 'true' : 'false');
      fb.querySelector('span').textContent = on ? 'お気に入りに入っています' : 'お気に入りに入れる';
    };
    paint();
    fb.addEventListener('click', function () {
      var f = get('mm_fav'), at = f.indexOf(id);
      if (at > -1) f.splice(at, 1); else f.unshift(id);
      set('mm_fav', f.slice(0, 60)); paint(); favCount();
      fb.classList.remove('is-pop'); void fb.offsetWidth; fb.classList.add('is-pop');
    });
  }

  /* 問い合わせ */
  var open = document.querySelector('.mm-ask__open'), form = document.getElementById('mm-ask-form');
  if (open && form) {
    var msg = form.querySelector('.mm-ask__msg');
    open.addEventListener('click', function () {
      form.hidden = !form.hidden; open.setAttribute('aria-expanded', form.hidden ? 'false' : 'true');
      if (!form.hidden) form.querySelector('input').focus();
    });
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = form.querySelector('button[type=submit]'); btn.disabled = true; msg.textContent = '送信しています…';
      post({ action: 'mm_ask', nonce: MM.nonce, id: id, name: form.name.value, email: form.email.value, message: form.message.value, website: form.website.value }, function (r) {
        btn.disabled = false;
        if (r && r.success) { form.reset(); msg.textContent = 'お問い合わせを受け付けました。メールでお返事します。'; form.classList.add('is-done'); }
        else msg.textContent = (r && r.data) || '送信できませんでした。時間をおいてお試しください。';
      });
    });
  }
})();

/* メニュー・写真の切り替え・トップのスライドと流れる棚 */
(function () {
  var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function each(sel, fn, root) { var a = (root || document).querySelectorAll(sel); for (var i = 0; i < a.length; i++) fn(a[i], i); }

  /* スマホのメニュー */
  var btn = document.querySelector('.mm-menubtn'), dr = document.getElementById('mm-drawer');
  if (btn && dr) {
    var show = function (on) {
      dr.hidden = !on; btn.setAttribute('aria-expanded', on ? 'true' : 'false');
      document.documentElement.classList.toggle('mm-noscroll', on);
    };
    btn.addEventListener('click', function () { show(dr.hidden); });
    dr.addEventListener('click', function (e) { if (e.target === dr || e.target.classList.contains('mm-drawer__close')) show(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') show(false); });
    each('.mm-acc__btn', function (b) {
      b.addEventListener('click', function () {
        var body = b.closest('.mm-acc').querySelector('.mm-acc__body');
        body.hidden = !body.hidden; b.setAttribute('aria-expanded', body.hidden ? 'false' : 'true');
      });
    });
  }

  /* 商品ページの写真: 小さい写真・左右の矢印・スワイプ */
  var main = document.getElementById('mm-main-img'), thumbs = document.querySelectorAll('.mm-gallery__thumbs button');
  if (main && thumbs.length) {
    var at = 0, box = main.parentNode, num = box.querySelector('.mm-gallery__count b');
    var go = function (n) {
      at = (n + thumbs.length) % thumbs.length;
      main.src = thumbs[at].getAttribute('data-src');
      for (var j = 0; j < thumbs.length; j++) thumbs[j].className = j === at ? 'is-on' : '';
      if (num) num.textContent = at + 1;
      if (thumbs[at].scrollIntoView && thumbs[at].parentNode.scrollWidth > thumbs[at].parentNode.clientWidth) thumbs[at].parentNode.scrollLeft = thumbs[at].offsetLeft - thumbs[at].parentNode.clientWidth / 2;
    };
    for (var i = 0; i < thumbs.length; i++) (function (k) { thumbs[k].addEventListener('click', function () { go(k); }); })(i);
    each('.mm-gallery__arrow', function (a) { a.addEventListener('click', function () { go(at + (a.classList.contains('is-next') ? 1 : -1)); }); });
    var sx = null, sy = 0;
    box.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
    box.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy; sx = null;
      if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.4) go(at + (dx < 0 ? 1 : -1));
    }, { passive: true });
  }

  /* トップのスライド */
  var slides = document.querySelectorAll('.mm-heroes .mm-hero'), dots = document.querySelectorAll('.mm-heroes__dots button');
  if (slides.length > 1) {
    var cur = 0, timer = null, wrap = document.querySelector('.mm-heroes');
    var to = function (n) {
      cur = (n + slides.length) % slides.length;
      for (var i = 0; i < slides.length; i++) { slides[i].classList.toggle('is-on', i === cur); if (dots[i]) dots[i].classList.toggle('is-on', i === cur); }
    };
    var play = function () { stop(); if (!still) timer = setInterval(function () { to(cur + 1); }, 5200); };
    var stop = function () { if (timer) clearInterval(timer); timer = null; };
    for (var d = 0; d < dots.length; d++) (function (k) { dots[k].addEventListener('click', function () { to(k); play(); }); })(d);
    wrap.addEventListener('mouseenter', stop); wrap.addEventListener('mouseleave', play);
    var hx = null;
    wrap.addEventListener('touchstart', function (e) { hx = e.touches[0].clientX; stop(); }, { passive: true });
    wrap.addEventListener('touchend', function (e) { var dx = e.changedTouches[0].clientX - hx; if (Math.abs(dx) > 40) to(cur + (dx < 0 ? 1 : -1)); play(); }, { passive: true });
    play();
  }

  /* ゆっくり流れる棚。指やマウスで触っている間は止まり、自分でも動かせる */
  each('.mm-flow', function (flow) {
    var track = flow.querySelector('.mm-shelf'); if (!track || track.children.length < 4) return;
    var n = track.children.length;
    for (var i = 0; i < n; i++) { var c = track.children[i].cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.tabIndex = -1; track.appendChild(c); }
    if (still) return;
    var hold = false, pos = 0, last = 0, resume = null;
    var pause = function () { hold = true; if (resume) clearTimeout(resume); };
    var later = function () { if (resume) clearTimeout(resume); resume = setTimeout(function () { hold = false; pos = flow.scrollLeft; }, 1800); };
    flow.addEventListener('mouseenter', pause); flow.addEventListener('mouseleave', later);
    flow.addEventListener('touchstart', pause, { passive: true }); flow.addEventListener('touchend', later, { passive: true });
    flow.addEventListener('wheel', function () { pause(); later(); }, { passive: true });
    (function tick(t) {
      var half = track.scrollWidth / 2;
      if (!hold && half > flow.clientWidth) {
        pos += last ? Math.min(40, t - last) * 0.035 : 0;
        if (pos >= half) pos -= half;
        flow.scrollLeft = pos;
      } else if (flow.scrollLeft >= half) { flow.scrollLeft -= half; }
      last = t; requestAnimationFrame(tick);
    })(0);
  });
})();

/* トップへ戻るボタン */
(function () {
  var b = document.querySelector('.mm-totop'); if (!b) return;
  function up(e) { if (e) e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); }
  b.addEventListener('click', up);
  var l = document.querySelector('.mm-totop-link'); if (l) l.addEventListener('click', up);
  var t = null;
  function upd() { t = null; b.classList.toggle('is-on', window.pageYOffset > 500); }
  window.addEventListener('scroll', function () { if (!t) t = requestAnimationFrame(upd); }, { passive: true });
  upd();
})();

/* はじめての方へ: 大きなロゴの猫が、ときどき手を振る */
(function () {
  var m = document.querySelector('.mm-mark--big'); if (!m) return;
  function wave() { m.classList.remove('is-hello'); void m.offsetWidth; m.classList.add('is-hello'); }
  setTimeout(wave, 500); setInterval(wave, 4200); m.addEventListener('click', wave);
})();

/* その場にいる猫（首をかしげる・ボタンのそばで遊ぶ） */
(function () {
  var pets = document.querySelectorAll('.mm-pet'); if (!pets.length) return;
  var SIT = '<svg viewBox="0 0 70 84"><path class="c-tail" d="M18 79 C6 81 -4 76 -8 64" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4.2"/><path d="M16 81 C9 66 15 46 29 36 C33 30 38 26 42 24 L50 28 C50 40 47 52 47 81 Z"/><ellipse cx="24" cy="70" rx="12" ry="11"/><path d="M39 46 L41 80" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4.5"/><g class="c-arm"><path d="M45 46 L46 63" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4.5"/><g class="c-fore"><path d="M46 63 L47 78" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4.5"/><ellipse cx="48.5" cy="80" rx="4.2" ry="2.6"/></g></g><g class="c-head"><ellipse cx="48" cy="18" rx="10" ry="8.5"/><path class="c-ear2" d="M41 13 L40 1 L48 9 Z"/><path class="c-ear" d="M50 9 L57 1 L57 13 Z"/><path d="M56 17 L61 21 L56 23 Z"/></g></svg>';
  Array.prototype.forEach.call(pets, function (p) {
    p.innerHTML = '<span class="mm-buddy__flip"><span class="mm-buddy__in is-sit">' + SIT + '</span></span>';
    if (p.getAttribute('data-pet') !== 'play') return;
    var inn = p.querySelector('.mm-buddy__in'), side = 1;
    function act(c, ms) { inn.classList.add(c); setTimeout(function () { inn.classList.remove(c); }, ms); }
    function hop() {
      side = -side;
      p.classList.add('is-hop'); p.classList.toggle('is-left', side < 0);
      p.style.left = side > 0 ? '88%' : '12%';
      setTimeout(function () { p.classList.remove('is-hop'); p.classList.toggle('is-left', side > 0); }, 1500);
    }
    var seq = ['is-poke', 'is-stare', 'is-poke', 'hop', 'is-poke', 'is-punch', 'hop'], i = 0;
    setInterval(function () {
      var a = seq[i++ % seq.length];
      if (a === 'hop') hop(); else act(a, a === 'is-punch' ? 950 : (a === 'is-stare' ? 2600 : 1900));
    }, 3300);
  });
})();

/* スクロールで順番にふわっと出す */
(function () {
  var boxes = document.querySelectorAll('[data-mm-reveal]'); if (!boxes.length) return;
  if (!('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
  }, { rootMargin: '0px 0px -12% 0px' });
  Array.prototype.forEach.call(boxes, function (b) {
    Array.prototype.forEach.call(b.children, function (c, n) { c.style.transitionDelay = (n * 0.16) + 's'; });
    b.classList.add('is-ready'); io.observe(b);
  });
})();
