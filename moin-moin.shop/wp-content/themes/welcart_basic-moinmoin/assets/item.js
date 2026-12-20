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
