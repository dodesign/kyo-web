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
  if (form) {  /* 開くボタンの無いページ（お問い合わせ）でも送信できるようにする ask-v2 */
    var msg = form.querySelector('.mm-ask__msg');
    if (open) open.addEventListener('click', function () {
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

  /* トップのスライド。次の写真の準備ができるまでは今の一枚を残す。 */
  var wrap = document.querySelector('.mm-heroes');
  if (wrap && wrap.querySelector('.mm-heroes__controls')) {
    var slides = wrap.querySelectorAll('.mm-hero'), dots = wrap.querySelectorAll('.mm-heroes__dots button');
    var pause = wrap.querySelector('.mm-heroes__pause'), cur = 0, target = 0, timer = null;
    var paused = still, over = false, visible = true, hx = null, hy;
    function stop() { clearTimeout(timer); }
    function play() {
      stop();
      if (paused || over || hx !== null || !visible || document.hidden || wrap.querySelector('.mm-hero:focus')) return;
      timer = setTimeout(function () { to(cur + 1); }, 6500);
    }
    function setPaused(value) {
      paused = value;
      pause.classList.toggle('is-paused', value);
      pause.setAttribute('aria-label', value ? '自動再生を始める' : '自動再生を止める');
      play();
    }
    function to(n) {
      stop();
      target = (n + slides.length) % slides.length;
      var next = target, img = slides[next].querySelector('img');
      function show() {
        if (next !== target) return;
        if (cur === next) { play(); return; }
        slides[cur].classList.remove('is-on');
        dots[cur].setAttribute('aria-current', 'false');
        cur = next;
        slides[cur].classList.add('is-on');
        dots[cur].setAttribute('aria-current', 'true');
        play();
      }
      if (next === cur || img.naturalWidth) { show(); return; }
      img.onload = show;
      img.onerror = function () {
        if (target !== next) return;
        if ((next + 1) % slides.length === cur) { target = cur; play(); }
        else to(next + 1);
      };
      img.src = img.getAttribute('data-src') || img.src;
    }
    each('.mm-heroes__dots button', function (dot, i) {
      dot.addEventListener('click', function () { to(i); });
    }, wrap);
    pause.addEventListener('click', function () { setPaused(!paused); });
    wrap.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { over = true; stop(); } });
    wrap.addEventListener('pointerleave', function () { over = false; play(); });
    wrap.addEventListener('focusin', function (e) { if (e.target.matches('.mm-hero')) stop(); });
    wrap.addEventListener('focusout', function () { setTimeout(play, 0); });
    wrap.addEventListener('touchstart', function (e) { hx = e.touches[0].clientX; hy = e.touches[0].clientY; stop(); }, { passive: true });
    wrap.addEventListener('touchend', function (e) {
      var dx = e.changedTouches[0].clientX - hx, dy = e.changedTouches[0].clientY - hy;
      hx = null;
      if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.4) to(target + (dx < 0 ? 1 : -1));
      else play();
    }, { passive: true });
    wrap.addEventListener('touchcancel', function () { hx = null; play(); }, { passive: true });
    document.addEventListener('visibilitychange', play);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) { visible = entries[0].isIntersecting; play(); }).observe(wrap);
    }
    wrap.querySelector('.mm-heroes__controls').hidden = false;
    setPaused(still);
  }

  /* ゆっくり流れる棚。触っても止まらない（指で横に動かすことはできる） flow-v3 */
  each('.mm-flow', function (flow) {
    var track = flow.querySelector('.mm-shelf'); if (!track || track.children.length < 4) return;
    var n = track.children.length;
    for (var i = 0; i < n; i++) { var c = track.children[i].cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.tabIndex = -1; track.appendChild(c); }
    if (still) return;
    var hold = false, pos = 0, last = 0, resume = null, touching = false;
    var pause = function () { hold = true; if (resume) clearTimeout(resume); };
    var later = function () { if (resume) clearTimeout(resume); resume = setTimeout(function () { var h = track.children[n].offsetLeft - track.children[0].offsetLeft; if (flow.scrollLeft >= h) { flow.scrollLeft -= h; } hold = false; pos = flow.scrollLeft; }, 250); };
    /* マウスを乗せても止めない。指で動かしている間だけ手を離し、離したらすぐまた流れる */
    flow.addEventListener('touchstart', function () { touching = true; pause(); }, { passive: true }); flow.addEventListener('touchend', function () { touching = false; later(); }, { passive: true }); flow.addEventListener('touchcancel', function () { touching = false; later(); }, { passive: true });
    flow.addEventListener('wheel', function () { pause(); later(); }, { passive: true });
    (function tick(t) {
      var half = track.children[n].offsetLeft - track.children[0].offsetLeft;
      if (!hold && half > flow.clientWidth) {
        pos += last ? Math.min(40, t - last) * 0.035 : 0;
        if (pos >= half) pos -= half;
        flow.scrollLeft = pos;
      } else if (!touching && flow.scrollLeft >= half) { flow.scrollLeft -= half; }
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
