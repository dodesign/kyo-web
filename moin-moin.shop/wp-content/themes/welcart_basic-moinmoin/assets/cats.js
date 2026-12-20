/*
 * 1) 商品ページ：スクロールしてもついてくる「カートに入れる／ほかのお店」の帯
 * 2) ロゴの猫が1匹だけ、ページの中をついてくる
 *    上ではヘッダーのロゴマーク（耳をパタパタ・手を振る）。スクロールすると横向きの猫になって、
 *    区切りの線・写真・帯の上へ飛び降りる。座る・歩く・急に駆け出す・伸び・毛づくろい・匂いをかぐ・文字や写真にちょいちょい・振り向く・
 *    爪とぎ・香箱・しっぽ追い・飛びつき・お昼寝→へそ天。商品ページや棚の日本語・英字見出しにいたずら。しっぽや耳の動きは数秒ごとにランダムに入れ替わる。
 *    マウスやタップには、すりすり・猫パンチ・シャー・逃げる・へそ天。
 *    追いかける前に画面の下から覗くこともある。フッターのロゴが見えたら白いマークに戻る。
 */
(function () {
	var buy = document.querySelector('.mm-buy');
	if (!buy) { return; }
	var btn = buy.querySelector('.skubutton'), img = document.getElementById('mm-main-img');
	var name = buy.querySelector('.mm-buy__name'), price = buy.querySelector('.mm-buy__price');
	var bar = document.createElement('div');
	bar.className = 'mm-buybar';
	var h = '<div class="mm-buybar__in">';
	if (img) { h += '<img class="mm-buybar__img" src="' + img.getAttribute('src') + '" alt="">'; }
	h += '<div class="mm-buybar__txt"><span class="mm-buybar__name"></span><span class="mm-buybar__price"></span></div>';
	h += '<div class="mm-buybar__act">' + (btn ? '<button type="button" class="mm-buybar__cart">カートに入れる</button>' : '<span class="mm-buybar__sold">売り切れ</span>') + '<span class="mm-buybar__shops"></span></div></div>';
	bar.innerHTML = h;
	bar.querySelector('.mm-buybar__name').textContent = name ? name.textContent : '';
	bar.querySelector('.mm-buybar__price').textContent = price ? price.textContent.replace(/\s+/g, ' ').trim() : '';
	var shops = buy.querySelectorAll('.mm-othershop__links a'), box = bar.querySelector('.mm-buybar__shops');
	for (var i = 0; i < shops.length; i++) {
		var a = document.createElement('a');
		a.href = shops[i].href; a.target = '_blank'; a.rel = 'noopener';
		a.textContent = shops[i].textContent.replace('で買う', '').replace('市場', '');
		box.appendChild(a);
	}
	document.body.appendChild(bar);
	var c = bar.querySelector('.mm-buybar__cart');
	if (c) { c.addEventListener('click', function () { btn.click(); }); }
	function upd() {
		var on = buy.getBoundingClientRect().bottom < 40;
		bar.classList.toggle('is-on', on);
		document.body.classList.toggle('mm-has-buybar', on);
	}
	window.addEventListener('scroll', upd, { passive: true });
	window.addEventListener('resize', upd);
	upd();
})();

(function () {
	var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var top = document.querySelector('.mm-logo .mm-mark');
	var foot = document.querySelector('.mm-footer__logo .mm-mark');
	if (still || !top || !foot || !document.body.animate) { return; }

	var K = 'fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width=';
	var HEAD = '<ellipse cx="48" cy="18" rx="10" ry="8.5"/><path class="c-ear2" d="M41 13 L40 1 L48 9 Z"/><path class="c-ear" d="M50 9 L57 1 L57 13 Z"/><path d="M56 17 L61 21 L56 23 Z"/>';
	var SVG = {
		sit: '<svg viewBox="0 0 70 84"><path class="c-tail" d="M18 79 C6 81 -4 76 -8 64" ' + K + '"4.2"/><path d="M16 81 C9 66 15 46 29 36 C33 30 38 26 42 24 L50 28 C50 40 47 52 47 81 Z"/><ellipse cx="24" cy="70" rx="12" ry="11"/><path d="M39 46 L41 80" ' + K + '"4.5"/><g class="c-arm"><path d="M45 46 L46 63" ' + K + '"4.5"/><g class="c-fore"><path d="M46 63 L47 78" ' + K + '"4.5"/><ellipse cx="48.5" cy="80" rx="4.2" ry="2.6"/></g></g><g class="c-head">' + HEAD + '</g></svg>',
		reach: '<svg viewBox="0 0 70 84">'
			+ '<path d="M19 76 Q-8 86 -12 61" ' + K + '"4.8"/>'
			+ '<path d="M12 62 Q7 69 13 78 Q17 84 32 82 L41 82 Q42 76 33 75 L37 61Z"/>'
			+ '<path class="c-far" opacity=".8" ' + K + '"6.5"/><path class="c-body"/>'
			+ '<g class="c-head">' + HEAD + '</g><path class="c-near" ' + K + '"7"/></svg>',
		/* 横姿は同じ骨格で歩行・走行・伸び・跳躍を描く。 */
		walk: '<svg viewBox="0 0 142 72"><g class="c-spine">'
			+ '<path class="c-tail" ' + K + '"5.4"/><g opacity=".82"><path class="c-leg"/><path class="c-leg"/></g>'
			+ '<path class="c-body"/><path class="c-leg"/><path class="c-leg"/>'
			+ '<g class="c-head"><path d="M-14 3 Q-13 -1 -11 -4 L-12 -17 Q-12 -19 -10 -17 L-2 -10 Q1 -11 4 -10 L10 -16 Q11 -17 11 -15 L10 -5 Q12 -3 12 0 L16 3 Q16 5 13 6 Q12 11 3 10 L-7 10Z"/></g>'
			+ '</g></svg>',
		loaf: '<svg viewBox="0 0 88 58">'
			+ '<path class="c-breath" d="M7 48 C-1 33 9 13 31 12 C55 10 77 23 78 42 Q79 57 58 57 H28 Q11 57 7 48Z"/>'
			+ '<g class="c-head"><path d="M43 20 L43 3 Q44 1 46 3 L55 11 Q62 9 67 11 L78 3 Q80 2 79 6 L78 20 C84 39 42 45 43 20Z"/>'
			+ '<path d="M50 23 q3 3 7 0 M65 23 q4 3 7 0" stroke="#FBF1EF" fill="none" stroke-width="2" stroke-linecap="round"/></g></svg>',
		chase: '<svg viewBox="0 0 120 78">'
			+ '<path class="c-tail" ' + K + '"6"/><path class="c-feet" ' + K + '"6"/>'
			+ '<path class="c-body" ' + K + '"31"/>'
			+ '<g class="c-head"><path d="M-13 -3 L-14 -17 L-4 -10 Q0 -12 4 -10 L14 -17 L13 -3 C19 18 -19 18 -13 -3Z"/>'
			+ '<g class="c-eyes" fill="#FBF1EF"><ellipse cx="-6" rx="1.6" ry="2.5"/><ellipse cx="6" rx="1.6" ry="2.5"/></g></g></svg>',

		sleep: '<svg viewBox="0 0 108 46">'
			+ '<path class="c-hang" d="M15 33 C4 36 3 46 7 57 Q10 65 14 64" ' + K + '"5.5"/>'
			+ '<path class="c-breath" d="M13 42 C3 30 14 9 37 7 C57 4 73 10 81 24 Q86 31 84 42 C65 46 25 47 13 42Z"/>'
			+ '<path class="c-lazy-far" opacity=".82" d="M46 34 Q76 30 96 33 C104 33 104 39 99 40 H48Z"/>'
			+ '<path class="c-lazy" d="M43 36 Q64 35 94 39 C102 38 105 45 98 46 H44Z"/>'
			+ '<g class="c-head"><path d="M68 30 C67 15 90 12 94 26 L98 30 Q99 38 84 40 Q69 40 68 30"/>'
			+ '<path class="c-ear2" d="M70 26 L68 10 Q72 10 81 20Z"/><path class="c-ear" d="M81 20 L92 12 L91 27Z"/>'
			+ '<path d="M85 28 q3 3 6 0" fill="none" stroke="#FBF1EF" stroke-width="1.7" stroke-linecap="round"/></g></svg>',
		back: '<svg viewBox="0 0 116 57">'
			+ '<path class="c-hang" d="M19 44 C7 42 1 53 7 66 Q10 72 15 71" ' + K + '"5.4"/>'
			+ '<path class="c-breath" d="M16 44 C8 29 20 15 36 14 C50 12 57 18 67 18 C84 17 94 29 91 44 C88 57 66 56 47 56 Q22 56 16 44Z"/>'
			+ '<path class="c-kick2" d="M22 29 Q12 16 14 10 Q19 4 23 12 L33 22 L37 32Z"/>'
			+ '<path d="M34 23 L32 6 Q33 0 39 4 Q42 6 40 10 L47 23Z"/>'
			+ '<path class="c-kick" d="M65 26 Q68 10 62 8 Q54 7 56 13 L58 15 L55 25Z"/>'
			+ '<path d="M83 30 Q89 13 82 10 Q75 8 75 14 L77 17 L72 25Z"/>'
			+ '<g transform="translate(95 41) rotate(50)"><ellipse rx="14" ry="12"/>'
			+ '<path class="c-ear" d="M-11 -4 L-13 -17 L0 -10Z"/><path class="c-ear2" d="M2 -10 L12 -16 L12 -3Z"/>'
			+ '<path d="M-9 -1 q3 3 6 0 M3 -1 q3 3 6 0" stroke="#FBF1EF" stroke-width="1.8" stroke-linecap="round" fill="none"/></g></svg>',
		hiss: '<svg viewBox="0 0 112 71"><path class="c-tail" d="M20 44 C12 34 12 16 20 4" ' + K + '"8"/><path d="M26 44 L24 68" ' + K + '"4.5"/><path d="M34 44 L34 68" ' + K + '"4.5"/><path d="M80 44 L82 68" ' + K + '"4.5"/><path d="M88 42 L92 68" ' + K + '"4.5"/><path d="M18 48 C18 22 38 6 58 6 C76 6 90 18 94 36 L96 48 L84 50 C76 40 44 38 30 50 Z"/><ellipse cx="98" cy="40" rx="9.5" ry="8"/><path d="M90 36 L84 28 L95 32 Z"/><path d="M98 32 L102 24 L105 34 Z"/><path d="M103 42 L109 44.5 L103 47 Z" fill="#FBF1EF"/></svg>',
		peek: '<svg viewBox="0 0 64 36"><circle cx="32" cy="32" r="17"/><path d="M18 22 L15 4 L29 16 Z"/><path d="M35 16 L49 4 L46 22 Z"/><ellipse cx="9" cy="33" rx="6" ry="4"/><ellipse cx="55" cy="33" rx="6" ry="4"/><ellipse cx="25" cy="29" rx="2.2" ry="3" fill="#FBF1EF"/><ellipse cx="39" cy="29" rx="2.2" ry="3" fill="#FBF1EF"/></svg>'
	};
	/* しっぽ・耳の動きのバリエーション（数秒ごとに入れ替える） */
	var VAR = {
		sit: ['v-pata', 'v-pata v-ears', 'v-thump', 'v-thump', 'v-slow', 'v-slow v-ears', 'v-ears', 'v-tip'],
		sleep: ['v-tail', 'v-tail', 'v-ear', 'v-both', 'v-quiet', 'v-flick'],
		back: ['v-tail', 'v-kick', 'v-both', 'v-quiet']
	};

	var b = document.createElement('span');
	b.className = 'mm-buddy';
	b.setAttribute('aria-hidden', 'true');
	b.innerHTML = '<span class="mm-buddy__flip"><span class="mm-buddy__in"></span></span>';
	document.body.appendChild(b);
	var inn = b.querySelector('.mm-buddy__in');
	var pk = document.createElement('span');
	pk.className = 'mm-peek';
	pk.setAttribute('aria-hidden', 'true');
	pk.innerHTML = SVG.peek;
	document.body.appendChild(pk);
	foot.classList.add('is-away');

	var S = { mode: 'home', pose: '', cls: '', x: 0, y: 0, ledge: null, busy: false, cool: 0, timer: null, naps: [], pending: null, mouse: null, hovering: false, nextMeal: Date.now() + rnd(12000, 35000) };
	var TOPS = '.mm-buybar.is-on,.mm-totop.is-on,.mm-band,.mm-guide,.mm-othershops,.mm-footer,.mm-desc,.mm-buy__notes,.mm-buy .skubutton,.mm-gallery__main,.mm-photos img,.mm-pager,.mm-note,.mm-card__img,.mm-hero__img';
	var BOTS = '.mm-head,.mm-item .mm-desc > h2,.mm-item .mm-desc__body h3,.mm-kw__label';
	var item = document.querySelector('.mm-item');
	var WORDS = '.mm-head .mm-en,.mm-head h2,.mm-head__lead,.mm-explore h2,.mm-explore__label,' +
		'.mm-item .mm-desc > h2,.mm-item .mm-desc__body h3,.mm-item .mm-kw__label';
	var nextWord = 0;

	function rnd(a, c) { return a + Math.random() * (c - a); }
	function clamp(v, a, c) { return Math.max(a, Math.min(c, v)); }
	function sy() { return window.pageYOffset; }
	function vh() { return window.innerHeight; }
	function vw() { return document.documentElement.clientWidth; }
	function tr(p) { return 'translate(' + p.x + 'px,' + p.y + 'px)'; }
	function place(x, y) { S.x = x; S.y = y; b.style.transform = tr(S); }
	function dress() {
		var v = VAR[S.pose];
		inn.className = 'mm-buddy__in is-' + S.pose + (S.cls ? ' ' + S.cls : '') + (v ? ' ' + v[Math.floor(Math.random() * v.length)] : '');
	}
	function pose(p, cls) {
		if (S.pose !== p) { S.pose = p; inn.innerHTML = SVG[p]; }
		S.cls = cls || '';
		dress();
	}
	function dir() { return b.classList.contains('is-left') ? -1 : 1; }
	function face(d) { b.classList.toggle('is-left', d < 0); }
	function stopIdle() {
		clearTimeout(S.timer); S.timer = null;
		for (var i = 0; i < S.naps.length; i++) { clearTimeout(S.naps[i]); }
		S.naps = [];
	}
	function asleep() { return S.pose === 'sleep' || S.pose === 'back'; }
	function hello(el) { el.classList.remove('is-hello'); void el.offsetWidth; el.classList.add('is-hello'); setTimeout(function () { el.classList.remove('is-hello'); }, 1900); }

	/* 足元を y=72 に揃える。距離は SVG の座標、時刻は 0〜1。 */
	var stride = 56, runStride = 104, tau = 2 * Math.PI;
	function ease(t) { t = clamp(t, 0, 1); return t * t * (3 - 2 * t); }
	function mix(a, b, t) { return a + (b - a) * t; }
	function motion(ms, draw, done) {
		draw(0);
		var start;
		function frame(now) {
			if (start === undefined) { start = now; }
			var t = Math.min(1, (now - start) / ms);
			draw(t);
			if (t < 1) { requestAnimationFrame(frame); }
			else { done(); }
		}
		requestAnimationFrame(frame);
	}

	/* 接地中は移動した距離だけ足を引き、離地中だけ手首・かかとを畳んで前へ。 */
	function step(phase, front, running) {
		var length = running ? runStride : stride;
		var stance = running ? .31 : .59, p = phase % 1;
		var swing = clamp((p - stance) / (1 - stance), 0, 1);
		var lift = Math.sin(Math.PI * swing);
		return {
			x: (front ? 92 : 49) + length * (stance / 2 - p + ease(swing)),
			y: 69 - (running ? 13 : front ? 9 : 7) * lift,
			fold: lift
		};
	}

	function leg(x, y, paw, front) {
		var u = paw.x, v = paw.y, dx = u - x, dy = v - y;
		var bend = clamp((dy - 10) / 21, 0, 1);
		var knee = x + dx * .41 + (front ? -4 : 5.5) * bend;
		var ky = y + dy * .4;
		var heel = x + dx * .8 + (front ? 4 * paw.fold : -5.5 * bend);
		var hy = y + dy * (front ? .81 : .69) - 1.5 * paw.fold;
		var thigh = front ? 7 : 11, joint = front ? 4 : 6.2;
		/* 腿から足首に向けて細くし、関節の両側を曲線でつなぐ。 */
		function edge(side) {
			var k = knee + joint * side, h = heel + 2.9 * side;
			return [x + thigh * side, y - 3, k, ky, (k + h) / 2, (ky + hy) / 2, h, hy];
		}
		var l = edge(-1), r = edge(1);
		return ['M', l[0], l[1],
			'Q', l[2], l[3], l[4], l[5], 'Q', l[6], l[7], u - 2.6, v,
			'Q', u - 2.8, v + 3, u, v + 3, 'L', u + 5, v + 3,
			'C', u + 9, v + 3, u + 7, v - 2, u + 2.8, v - 2,
			'Q', r[6], r[7], r[4], r[5], 'Q', r[2], r[3], r[0], r[1], 'Z'].join(' ');
	}

	function sideView() {
		var spine = inn.querySelector('.c-spine');
		var legs = spine.querySelectorAll('.c-leg');
		var tail = spine.querySelector('.c-tail'), body = spine.querySelector('.c-body');
		var head = spine.querySelector('.c-head');
		return function (o) {
			var running = o.run !== undefined, walking = o.phase !== undefined;
			var phase = running ? o.run : o.phase || 0, beat = phase * tau;
			var bow = o.bow || 0, low = o.low || 0, kick = o.kick || 0, reach = o.reach || 0;
			var angle = o.angle || 0, sniff = o.sniff || 0;
			var hip = 48 - bow * 4 - kick * 3 + low * 4;
			var chest = 92 + bow * 4 + kick * 3 - low * 4;
			var a = 34 + low * 17 - bow * 5 + (walking ? 1.4 * Math.cos(2 * beat + 2.4) : 0);
			var b = 35 + low * 15 + bow * 22 + sniff * 10 + (walking ? 1.6 * Math.cos(2 * beat) : 0);
			if (running) {
				/* 後足で蹴って背を伸ばし、前足で受けてから腰を引き寄せる。 */
				var bound = Math.cos(beat - 2.5);
				hip -= 5 * bound;
				chest += 5 * bound;
				a += 3 * Math.sin(beat);
				b -= 3 * Math.sin(beat);
			}
			var tuck = o.tuck || 0;
			hip += (o.wiggle || 0) * 4;
			a -= (o.wiggle || 0) * 3 + tuck * 3;
			var heave = o.heave || 0;
			hip += 4 * heave;
			chest -= 5 * heave;
			var nx = chest + 18 - low * 3, ny = b - 14 + bow * 16 + sniff * 20 + low * 7;
			var arch = (a + b) / 2 - 13 + bow * 7 - tuck * 20 - heave * 21;
			if (running) { arch += 7 * bound - 4; ny += 6; }
			var sway = Math.sin(beat - .7) * 4 + (o.sway || 0);
			var tip = (running ? 25 : 7) + 23 * kick + sway + (walking ? 4 * Math.cos(beat) : 0);
			spine.setAttribute('transform', 'rotate(' + angle + ' 70 35)');
			tail.setAttribute('d', ['M', hip - 9, a - 4,
				'C', hip - 33, a - 5, 24 + sway, tip - 4, 11 + sway, tip,
				'Q', 4 + sway, tip + 1, 5 + sway, tip + 7].join(' '));
			body.setAttribute('d', ['M', hip - 12, a + 4,
				'C', hip - 20, a - 14, hip - 2, a - 19, hip + 10, a - 16,
				'C', hip + 23, arch, chest - 14, b - 17, chest - 3, b - 16,
				'Q', chest + 6, b - 16, nx - 4, ny - 5,
				'L', nx, ny + 7, 'Q', chest + 12, b + 11, chest, b + 13,
				'C', chest - 17, b + 16, hip + 22, a + 5, hip + 11, a + 12,
				'Q', hip - 6, a + 18, hip - 12, a + 4, 'Z'].join(' '));
			head.setAttribute('transform', 'translate(' + nx + ' ' + ny + ') rotate(' +
				(5 + (o.gaze || 0) + 14 * bow + 30 * sniff - angle * .48 + (walking ? 2 * Math.sin(2 * beat) : 0)) + ')');
			for (var i = 0; i < 4; i++) {
				var front = i % 2 === 1, far = i < 2, offset = far ? -4 : 3;
				var paw = walking ? step(phase + (far ? .5 : 0) + (front ? 0 : .2), front) :
					{ x: (front ? 93 + bow * 43 : 48) + offset, y: 69, fold: 0 };
				if (running) {
					paw = step(phase + (front ? .5 : 0) + (far ? .075 : 0), front, true);
				}
				paw.y -= tuck * (front ? 14 : 11);
				paw.fold += tuck;
				if (front) {
					if (o.scratch !== undefined) {
						var stroke = o.scratch + (far ? Math.PI : 0);
						paw.x += bow * (1 + 12 * Math.cos(stroke));
						paw.y -= bow * 7 * Math.max(0, -Math.sin(stroke));
					}
					paw.x += 13 * kick + 24 * reach;
					paw.y -= 16 * kick + 12 * reach + (far ? 3 * reach : 0);
					paw.fold += .5 * kick;
				} else {
					/* 踏み切りでは後ろ脚全体を股関節から後方へ伸ばす。 */
					legs[i].setAttribute('transform', 'rotate(' + (65 * kick) + ' ' + hip + ' ' + a + ')');
					paw.x -= 4 * kick + 10 * reach;
					paw.y -= 19 * reach;
					paw.fold += reach;
					if (o.dig !== undefined) {
						var stroke = clamp(o.dig - Math.floor(o.dig) - (far ? .12 : 0), 0, 1);
						var rake = Math.sin(Math.PI * stroke);
						paw.x -= rake * (far ? 9 : 23);
						paw.y -= rake * (far ? 4 : 10);
					}
				}
				legs[i].setAttribute('d', leg(front ? chest : hip, front ? b : a, paw, front));
			}
		};
	}

	function ledgeOf(el, bottom) {
		var r = el.getBoundingClientRect();
		if (r.width < 50 || r.height === 0) { return null; }
		var left = Math.max(0, r.left), right = Math.min(vw(), r.right);
		if (right - left < 50) { return null; }
		var pad = Math.min(34, (right - left) * 0.35);
		return { el: el, bottom: bottom, fixed: /mm-buybar|mm-totop/.test(el.className), y: (bottom ? r.bottom - 1 : r.top) + sy(), x0: left + window.pageXOffset + pad, x1: right + window.pageXOffset - pad };
	}
	function ledges() {
		var out = [], i, l, a = document.querySelectorAll(TOPS), c = document.querySelectorAll(BOTS);
		for (i = 0; i < a.length; i++) { l = ledgeOf(a[i], false); if (l) { out.push(l); } }
		for (i = 0; i < c.length; i++) { l = ledgeOf(c[i], true); if (l) { out.push(l); } }
		return out;
	}
	function inView() { return S.y > sy() + 80 && S.y < sy() + vh() + 4; }
	function recentMouse() { return S.mouse && Date.now() - S.mouse.t < 5000 ? S.mouse : null; }

	function pick() {
		var all = ledges(), y0 = sy() + 130, y1 = sy() + vh() + 2, c = [], i;
		for (i = 0; i < all.length; i++) { if (all[i].y > y0 && all[i].y < y1 && all[i].el !== (S.ledge && S.ledge.el)) { c.push(all[i]); } }
		if (!c.length) { return null; }
		var m = recentMouse(), ref = m ? m.y : sy() + vh() * 0.55;
		function score(l) {
			var dx = Math.abs(clamp(S.x, l.x0, l.x1) - S.x);
			return Math.abs(l.y - ref) + Math.max(0, dx - Math.abs(l.y - S.y) * .56);
		}
		c.sort(function (p, q) { return score(p) - score(q); });
		var choices = Math.min(3, c.length);
		while (choices > 1 && score(c[choices - 1]) > score(c[0]) + 110) { choices--; }
		var l = c[Math.floor(Math.pow(Math.random(), 2) * choices)];
		var x = m ? clamp(m.x + (Math.random() < 0.5 ? -1 : 1) * rnd(70, 150), l.x0, l.x1) : rnd(l.x0, l.x1);
		/* 段差のある場所では、真上・真下に近い足場を優先する。 */
		var span = Math.max(85, Math.abs(l.y - S.y) * .56);
		x = clamp(clamp(x, S.x - span, S.x + span), l.x0, l.x1);
		return { ledge: l, x: clamp(x, 34, vw() - 34), y: l.y, all: all };
	}

	/* 頂点の高さから重力一定の放物線を作る。前足を出してから腰が追いつく。 */
	function hop(to, cb, mid) {
		S.busy = true;
		stopIdle();
		var x = S.x, y = S.y, dx = to.x - x, dy = to.y - y;
		face(dx >= 0 ? 1 : -1);
		pose('walk', 'is-crouch');
		var draw = sideView(), scale = inn.querySelector('svg').getBoundingClientRect().height / 72;
		var clearance = clamp(42 + Math.abs(dx) * .13, 42, 100);
		var up = Math.sqrt(clearance + Math.max(0, -dy));
		var down = Math.sqrt(clearance + Math.max(0, dy));
		var peak = up / (up + down), duration = clamp((up + down) * 26, 410, 1050);
		var rise = dy < -40 ? 68 : 52, dive = dy > 40 ? 63 : 42;
		/* 体の中心を軸に傾く分、伸ばした前足の接地点を補正する。 */
		function toeOffset(angle, reach) {
			var rad = angle * Math.PI / 180;
			return scale * ((26 + 24 * reach) * Math.sin(rad) + (37 - 12 * reach) * Math.cos(rad) - 37);
		}
		motion(210, function (t) {
			draw({ low: ease(t), sway: -5 * t });
		}, function () {
			pose('walk', 'is-air');
			motion(duration, function (t) {
				var push = ease(t / Math.min(.16, peak * .65));
				var turn = ease((t - peak * .55) / (.38 + peak * .14));
				var land = ease((t - .85) / .15);
				var angle = mix(-rise, dive, turn) * push * (1 - .68 * land);
				var reach = turn * (1 - .62 * land);
				draw({ low: 1 - push, kick: push * (1 - turn), reach: reach, angle: angle });
				var height = t * (dy - (up + down) * (up + down) * (1 - t));
				place(x + dx * t, y + height - toeOffset(angle, reach) * turn);
				if (mid && t >= .5) { mid(); mid = null; }
			}, function () {
				pose('walk', 'is-land');
				motion(260, function (t) {
					var settle = 1 - ease(t / .43);
					var angle = dive * .32 * settle, reach = .38 * settle;
					place(to.x, to.y - toeOffset(angle, reach));
					draw({ low: .86 * Math.sin(Math.PI * Math.sqrt(t)), reach: reach, angle: angle });
				}, cb);
			});
		});
	}

	function follow() {
		var t = pick();
		if (!t) { S.busy = false; pose('sit'); idle(); return; }
		if (S.y < sy() - 60) { place(clamp(S.x, 30, vw() - 30), sy() - 50); }
		if (S.y > sy() + vh() + 60) { place(clamp(S.x, 30, vw() - 30), sy() + vh() + 60); }
		var lo = Math.min(S.y, t.y) + 90, hi = Math.max(S.y, t.y) - 90, mids = [], i;
		for (i = 0; i < t.all.length; i++) {
			var l = t.all[i];
			if (l.y > lo && l.y < hi && l.y > sy() + 60 && l.y < sy() + vh() - 20) { mids.push(l); }
		}
		var steps = [];
		if (mids.length) {
			var halfway = (S.x + t.x) / 2;
			function cost(l) { return Math.abs(l.y - (S.y + t.y) / 2) + Math.abs(clamp(halfway, l.x0, l.x1) - halfway); }
			mids.sort(function (p, q) { return cost(p) - cost(q); });
			var m = mids[0];
			steps.push({ x: clamp(halfway + rnd(-22, 22), m.x0, m.x1), y: m.y });
		}
		steps.push({ x: t.x, y: t.y });
		(function next() {
			var s = steps.shift();
			hop(s, function () {
				if (steps.length) { setTimeout(next, 140); return; }
				S.ledge = t.ledge;
				S.busy = false;
				pose('sit');
				idle();
				check();
			});
		})();
	}

	/* 画面の下から覗いてから、追いかける */
	function peekThenFollow() {
		b.style.opacity = 0;
		var x = recentMouse() ? clamp(S.mouse.x + rnd(-120, 120), 40, vw() - 40) : rnd(vw() * 0.15, vw() * 0.85);
		pk.style.left = x + 'px';
		pk.classList.add('is-up');
		setTimeout(function () {
			pk.classList.remove('is-up');
			setTimeout(function () {
				place(x, sy() + vh() + 50);
				b.style.opacity = 1;
				follow();
			}, 380);
		}, 1900);
	}

	/* その場での過ごし方 */
	function idle() {
		stopIdle();
		S.timer = setTimeout(act, rnd(1600, 3800));
	}
	function during(p, cls, ms) {
		S.busy = true;
		stopIdle();
		pose(p, cls);
		if (p === 'walk') {
			var draw = sideView();
			motion(ms, function (t) {
				draw({ sniff: cls === 'is-sniff' ? Math.sin(Math.PI * t) * (.92 + .08 * Math.cos(10 * Math.PI * t)) : 0, sway: 4 * Math.sin(tau * t) });
			}, finishAction);
		} else { S.timer = setTimeout(finishAction, ms); }
	}
	function nap() {
		stopIdle();
		pose('sleep');
		S.naps.push(setTimeout(function () { pose('back'); }, rnd(5400, 7200)));
		S.naps.push(setTimeout(function () { if (!S.busy) { stretch(); } }, rnd(9500, 13500)));
	}
	function belly(ms) {
		stopIdle();
		pose('back', 'is-wiggle');
		S.naps.push(setTimeout(function () { if (!S.busy) { pose('sit'); idle(); } }, ms));
	}
	/* 棚の上で届く文字の端・順位札・写真の角。ページ側の要素は動かさない。 */
	function curiosity(l) {
		var rect = l.el.getBoundingClientRect(), best = null;
		var scale = (window.matchMedia && window.matchMedia('(max-width:760px)').matches ? 36 : 44) / 84;
		function consider(x, y, d) {
			var height = l.y - (y + sy());
			if (height < -2 || height > 114 * scale) { return; }
			var reach = height < 10 ? 24 : 41;
			var stand = x - d * reach * scale;
			var distance = Math.abs(stand + window.pageXOffset - S.x);
			if (stand < Math.max(rect.left + 10, 29) || stand > Math.min(rect.right - 10, vw() - 29)) { return; }
			if (distance > 118 || (best && distance >= best.distance)) { return; }
			best = { x: stand + window.pageXOffset, distance: distance, dir: d, reach: reach, height: height / scale };
		}
		if (l.bottom) {
			/* ブロックの幅ではなく、改行を含むテキストの描画範囲を使う。 */
			var range = document.createRange();
			l.el.querySelectorAll('h2,.mm-head__lead,.mm-more,.mm-en').forEach(function (el) {
				range.selectNodeContents(el);
				var lines = range.getClientRects();
				for (var i = 0; i < lines.length; i++) {
					var r = lines[i];
					if (r.width < 3) { continue; }
					consider(r.left, r.bottom - 3, 1);
					consider(r.right, r.bottom - 3, -1);
				}
			});
		} else if (l.el.matches('.mm-card__img,.mm-gallery__main,.mm-hero__img')) {
			var rank = l.el.querySelector('.mm-card__rank');
			consider(rank ? rank.getBoundingClientRect().right : rect.left + 2, rect.top, -1);
			consider(rect.right - 2, rect.top, 1);
		}
		return best;
	}

	/* 後ろ脚で立ち、片方の前足だけもう少し高く伸ばす。 */
	function reachUp(target) {
		S.busy = true;
		face(target.dir);
		pose('reach');
		var trunk = inn.querySelector('.c-body'), head = inn.querySelector('.c-head');
		var near = inn.querySelector('.c-near'), far = inn.querySelector('.c-far');
		motion(2450, function (t) {
			var lift = ease((t - .08) / .29) * (1 - ease((t - .74) / .26));
			var extra = ease((t - .47) / .12) * (1 - ease((t - .65) / .1));
			var y = 35 - lift * 22 - extra * 4;
			trunk.setAttribute('d', ['M13 70 C3 46 25', y + 4, 32, y - 10,
				'L46', y - 9, 'C54', y + 21, 33, 45, 36, 71, 'Z'].join(' '));
			head.setAttribute('transform', 'translate(-8 ' + (y - 34) + ') rotate(' + (-14 - 20 * lift) + ' 48 18)');
			var px = mix(42, 35 + target.reach, lift);
			var py = mix(78, 84 - target.height + 9, lift) - extra * 9;
			far.setAttribute('d', ['M34', y + 4, 'Q', px - 8, y + 19, px - 6, py + lift * 12].join(' '));
			near.setAttribute('d', ['M39', y + 4, 'Q', px, y + 16 - lift * 8, px, py].join(' '));
		}, finishAction);
	}

	/* 同じ棚の見えている写真へ。余裕がある時だけ一つ飛ばす。 */
	function crossShelf(l) {
		if (!l || !l.el.matches('.mm-card__img')) { return false; }
		var shelf = l.el.closest('.mm-shelf');
		if (!shelf) { return false; }
		var side = [[], []];
		shelf.querySelectorAll('.mm-card__img').forEach(function (el) {
			if (el === l.el) { return; }
			var other = ledgeOf(el, false);
			if (!other || Math.abs(other.y - l.y) > 4) { return; }
			other.x0 = Math.max(other.x0, 35);
			other.x1 = Math.min(other.x1, vw() - 35);
			if (other.x0 > other.x1) { return; }
			var d = other.x0 > S.x ? 1 : 0;
			var x = d ? other.x0 : other.x1;
			if (Math.abs(x - S.x) <= 420) { side[d].push({ x: x, y: other.y, ledge: other }); }
		});
		var options = side[dir() > 0 ? 1 : 0];
		if (!options.length) { options = side[dir() > 0 ? 0 : 1]; }
		if (!options.length) { return false; }
		options.sort(function (p, q) { return Math.abs(p.x - S.x) - Math.abs(q.x - S.x); });
		var dest = options.length >= 2 && Math.random() < .65 ? options[1] : options[0];
		hop(dest, function () {
			S.ledge = dest.ledge;
			face(-dir());
			during('sit', 'is-stare', 1300);
		});
		return true;
	}

	function pawAt(target, onTap) {
		if (target.height > 57) { reachUp(target); return; }
		face(target.dir);
		S.busy = true;
		pose('sit', 'is-curious');
		var arm = inn.querySelector('.c-arm'), original = arm.innerHTML;
		arm.innerHTML = '<path ' + K + '"5.3"/><ellipse rx="4.3" ry="3.3"/>';
		var path = arm.querySelector('path'), paw = arm.querySelector('ellipse');
		motion(2100, function (t) {
			var lift = ease(t / .24) * (1 - ease((t - .78) / .22));
			var tap = Math.max(0, 1 - Math.abs(t - .36) / .12, 1 - Math.abs(t - .66) / .12);
			var x = mix(48, 35 + target.reach - 7 * (1 - tap), lift);
			var y = mix(80, 84 - target.height - 12 * (1 - ease(tap)), lift);
			path.setAttribute('d', ['M45 46 Q', 46 + 8 * lift, 64 - 6 * lift, x, y].join(' '));
			paw.setAttribute('cx', x);
			paw.setAttribute('cy', y);
			if (onTap) { onTap(t); }
		}, function () {
			arm.innerHTML = original;
			finishAction();
		});
	}

	function investigate(l) {
		var target = curiosity(l);
		if (!target) { return false; }
		if (target.distance < 1) { pawAt(target); return true; }
		walkTo(target.x, function () {
			var current = ledgeOf(l.el, l.bottom);
			var now = current && inView() && curiosity(current);
			if (now && now.distance < 2 && Math.abs(current.y - S.y) < 2) { pawAt(now); }
			else { finishAction(); }
		});
		return true;
	}

	/* お尻を沈めてから数歩で駆け抜け、前脚で止まって見上げる。 */
	function dashTo(x) {
		stopIdle();
		S.busy = true;
		var from = S.x, distance = Math.abs(x - from);
		face(x >= from ? 1 : -1);
		pose('walk', 'is-run');
		var draw = sideView(), cycle = runStride * inn.querySelector('svg').getBoundingClientRect().height / 72;
		motion(180, function (t) {
			draw({ low: .64 * ease(t), sway: 5 * t });
		}, function () {
			motion(100 + distance / cycle * 265, function (t) {
				/* 出だしと止まる直前だけ減速し、足運びは実際の移動量から求める。 */
				var travel = (t < .12 ? t * t / .24 : t > .8 ? .84 - (1 - t) * (1 - t) / .4 : t - .06) / .84;
				draw({ run: travel * distance / cycle, low: .64 * (1 - ease(t / .16)) + .45 * ease((t - .85) / .15) });
				place(mix(from, x, travel), S.y);
			}, function () {
				motion(160, function (t) { draw({ low: .45 * (1 - ease(t)) }); }, function () {
					during('sit', 'is-stare', 1700);
				});
			});
		});
	}

	function dash(l, away) {
		if (!l || l.fixed) { return false; }
		var left = Math.max(l.x0, 35), right = Math.min(l.x1, vw() - 35);
		if (S.x < left || S.x > right) { return false; }
		var d = away || (S.x - left > right - S.x ? -1 : 1);
		var room = d > 0 ? right - S.x : S.x - left;
		if (room < 90) { return false; }
		dashTo(S.x + d * Math.min(room, rnd(130, 280)));
		return true;
	}

	/* 爪とぎは手前と奥を交互に引き、間を置いてもう一度。 */
	function scratch() {
		S.busy = true;
		stopIdle();
		pose('walk', 'is-scratch');
		var draw = sideView();
		motion(3100, function (t) {
			var lean = ease(t / .16) * (1 - ease((t - .86) / .14));
			var strokes = clamp((t - .14) / .33, 0, 1) * 3 + clamp((t - .57) / .29, 0, 1) * 2;
			draw({ bow: .71 * lean, scratch: strokes * tau, sway: 4 * Math.sin(t * tau) });
		}, finishAction);
	}

	/* 小さな円を二周。頭と腰は同じ円を時間差で追い、足は内外で踏み替える。 */
	function chaseTail() {
		S.busy = true;
		stopIdle();
		pose('chase');
		var tail = inn.querySelector('.c-tail'), body = inn.querySelector('.c-body');
		var head = inn.querySelector('.c-head'), eyes = inn.querySelector('.c-eyes');
		var feet = inn.querySelector('.c-feet');
		function point(a, radius, z) {
			return [60 + radius * Math.cos(a), 62 + radius * .34 * Math.sin(a) - z];
		}
		motion(2600, function (t) {
			var turn = 2 * tau * ease(t), h = turn - .4, hip = h - 2.3;
			var stride = turn * 4, bob = 2 * Math.cos(stride);
			var neck = point(h - .32, 28, 26 + bob), rear = point(hip, 28, 27 - bob);
			var nose = point(h, 30, 32 + bob);
			body.setAttribute('d', ['M', rear, 'Q', point(h - 1.3, 48, 31), neck].join(' '));
			tail.setAttribute('d', ['M', rear, 'C', point(hip - .6, 46, 31), point(hip - 1.5, 46, 42),
				point(hip - 2.3, 36, 33 + 6 * Math.sin(3 * turn))].join(' '));
			head.setAttribute('transform', 'translate(' + nose + ') rotate(' + (12 * Math.cos(h)) + ')');
			eyes.setAttribute('opacity', clamp(Math.cos(h) * 3, 0, 1));
			var legs = [];
			for (var i = 0; i < 4; i++) {
				var beat = stride + (i % 2) * Math.PI + (i < 2 ? 0 : 1.6);
				var a = (i < 2 ? hip : h - .32) + .31 * Math.cos(beat);
				legs.push('M', i < 2 ? rear : neck, 'L', point(a, i % 2 ? 35 : 21, 6 * Math.max(0, Math.sin(beat))));
			}
			feet.setAttribute('d', legs.join(' '));
		}, finishAction);
	}

	/* 真上にびくっと跳ぶ。降りるまで同じ位置に戻す。 */
	function startled() {
		stopIdle();
		S.busy = true;
		pose('walk', 'is-surprise');
		var draw = sideView(), x = S.x, y = S.y;
		motion(820, function (t) {
			var p = clamp((t - .12) / .62, 0, 1), air = 4 * p * (1 - p);
			var load = t < .12 ? ease(t / .12) : 1 - ease(p / .2);
			var settle = Math.sin(Math.PI * clamp((t - .74) / .26, 0, 1));
			place(x, y - 46 * air);
			draw({ low: .58 * (load + settle), tuck: air, sway: 6 * air });
		}, finishAction);
	}

	/* 目標を見定めて腰を振る。飛びつく先は元の足場の中に限定。 */
	function stalk(x, cursor, bounds) {
		stopIdle();
		S.busy = true;
		face(x >= S.x ? 1 : -1);
		pose('walk', 'is-stalk');
		var draw = sideView(), from = S.x, y = S.y;
		motion(1380, function (t) {
			var wiggle = Math.sin(4 * tau * t) * ease(t / .3) * (1 - ease((t - .83) / .17));
			var gaze = 0;
			if (cursor) {
				var m = recentMouse();
				if (m) {
					gaze = clamp((m.y - y + 15) * .5, -18, 18);
					if (bounds && t < .8 && Math.abs(m.x - from) > 18) {
						x = clamp(m.x, Math.max(from - 130, bounds.x0), Math.min(from + 130, bounds.x1));
						face(x >= from ? 1 : -1);
					}
				}
			}
			draw({ low: .75 * ease(t / .22), wiggle: wiggle, sway: 6 * wiggle, gaze: gaze });
		}, function () {
			motion(410, function (t) {
				var air = 4 * t * (1 - t);
				place(mix(from, x, ease(t)), y - 18 * air);
				draw({ kick: .6 * air, reach: .55 * air, low: .75 * (1 - air), angle: 14 * (2 * t - 1) * air });
			}, function () {
				motion(320, function (t) { draw({ low: .75 * (1 - ease(t)), sniff: .4 * Math.sin(Math.PI * t) }); }, finishAction);
			});
		});
	}

	function pauseWalk(x) {
		var from = S.x;
		walkTo(mix(from, x, .46), function () {
			pose('sit', 'is-stare');
			S.timer = setTimeout(function () {
				var l = S.ledge && ledgeOf(S.ledge.el, S.ledge.bottom);
				if (l && inView() && x >= l.x0 && x <= l.x1 && Math.abs(l.y - S.y) < 2) { walkTo(x); }
				else { finishAction(); }
			}, 1880);
		});
	}

	function peekGap(x, width) {
		stopIdle();
		S.busy = true;
		var from = S.x, y = S.y;
		pose('walk');
		var draw = sideView();
		motion(340, function (t) {
			draw({ low: ease(t) });
			place(mix(from, x, ease(t)), y);
		}, function () {
			pose('peek');
			var svg = inn.querySelector('svg');
			if (width) {
				place(x, y + 8);
				svg.style.width = Math.min(38, width * 1.6) + 'px';
			}
			motion(2350, function (t) {
				var show = ease(t / .23) * (1 - ease((t - .8) / .2));
				svg.style.transform = 'translateY(' + (100 - 98 * show) + '%)';
			}, function () {
				pose('walk');
				var rise = sideView();
				motion(340, function (t) {
					place(mix(x, from, ease(t)), y);
					rise({ low: 1 - ease(t) });
				}, finishAction);
			});
		});
	}

	function pounceOnLedge(l, mouse) {
		if (!l || l.fixed || S.x < l.x0 || S.x > l.x1) { return false; }
		var d = S.x - l.x0 > l.x1 - S.x ? -1 : 1;
		var x = clamp(mouse ? mouse.x : S.x + d * rnd(55, 98), l.x0, l.x1);
		if (Math.abs(x - S.x) < 36) { return false; }
		stalk(x, !!mouse, l);
		return true;
	}

	function peekBetween(l) {
		if (!l || !l.el.matches('.mm-card__img')) { return false; }
		var shelf = l.el.closest('.mm-shelf');
		if (!shelf) { return false; }
		var r = l.el.getBoundingClientRect(), best = null, gap;
		shelf.querySelectorAll('.mm-card__img').forEach(function (other) {
			if (other === l.el) { return; }
			var q = other.getBoundingClientRect();
			if (q.width < 50 || Math.abs(q.top - r.top) > 4) { return; }
			var left = Math.min(r.right, q.right), right = Math.max(r.left, q.left);
			var x = (left + right) / 2 + window.pageXOffset;
			if (right - left < 8 || right - left > 48 || x < 25 || x > vw() - 25) { return; }
			if (best === null || Math.abs(x - S.x) < Math.abs(best - S.x)) { best = x; gap = right - left; }
		});
		if (best === null || Math.abs(best - S.x) > 140) { return false; }
		var stand = clamp(best, l.x0, l.x1);
		if (Math.abs(S.x - stand) > 8) { walkTo(stand, function () { peekGap(best, gap); }); }
		else { peekGap(best, gap); }
		return true;
	}

	/* 日本語の濁点や異体字を分けない。パンくずは末尾の非リンク部分だけ。 */
	var segmenter = typeof Intl !== 'undefined' && Intl.Segmenter ?
		new Intl.Segmenter('ja', { granularity: 'grapheme' }) : null;
	function wordEdge(el, side, count) {
		if (!el || el.closest('a,button,form,[contenteditable],[aria-hidden="true"]')) { return null; }
		var crumb = el.matches('.mm-crumb');
		var node = crumb ? el.lastChild : el.childNodes.length === 1 ? el.firstChild : null;
		if (!node || node.nodeType !== 3 || (crumb && el.querySelector('.mm-cat-letter'))) { return null; }
		var text = node.textContent;
		if (!text || text.length > 180 || /[¥￥]|[0-9０-９]\s*円/.test(text)) { return null; }
		if (el.matches('.mm-desc__body h3') &&
			/注意|警告|必ず|確認|対象年齢|サイズ|寸法|内容物|仕様|素材|材質|付属|別売|保証|送料|返品|発送|在庫|電池|誤飲|安全|禁止|危険|[0-9０-９]/.test(text)) { return null; }
		/* Segmenter のない端末では複数コード単位の字を含む行を見送る。 */
		if (!segmenter && /[\u0300-\u036f\u3099\u309a\ufe00-\ufe0f\ud800-\udfff]/.test(text)) { return null; }
		var chars = segmenter ? Array.from(segmenter.segment(text)) :
			Array.from(text, function (segment, index) { return { segment: segment, index: index }; });
		if (side > 0) { chars.reverse(); }
		var range = document.createRange(), letters = [];
		for (var i = 0; i < chars.length && letters.length < count; i++) {
			var ch = chars[i], glyph = ch.segment;
			if (/^[\s、。・「」『』（）()!?！？…]$/.test(glyph)) { continue; }
			if (!/^[A-Za-zＡ-Ｚａ-ｚぁ-ゖァ-ヺー一-鿿々]/.test(glyph)) { break; }
			range.setStart(node, ch.index);
			range.setEnd(node, ch.index + glyph.length);
			var rect = range.getBoundingClientRect();
			if (!rect.width || (letters.length && Math.abs(letters[0].rect.bottom - rect.bottom) > 2)) { break; }
			letters.push({ node: node, index: ch.index, glyphText: glyph, rect: rect });
		}
		return letters.length === count ? letters : null;
	}
	/* 元の文字が幅を確保する。見た目だけを動かし、再読込までその場に残す。 */
	function splitWord(el, letters) {
		var node = letters[0].node, text = node.textContent, ink = getComputedStyle(el).color;
		var fragment = document.createDocumentFragment(), start = 0;
		letters.slice().sort(function (a, b) { return a.index - b.index; }).forEach(function (letter) {
			var span = document.createElement('span'), glyph = document.createElement('span');
			fragment.appendChild(document.createTextNode(text.slice(start, letter.index)));
			span.className = 'mm-cat-letter';
			span.textContent = letter.glyphText;
			glyph.setAttribute('aria-hidden', 'true');
			glyph.setAttribute('data-glyph', letter.glyphText);
			glyph.style.color = ink;
			span.appendChild(glyph);
			fragment.appendChild(span);
			letter.glyph = glyph;
			start = letter.index + letter.glyphText.length;
		});
		fragment.appendChild(document.createTextNode(text.slice(start)));
		node.replaceWith(fragment);
	}

	function letterPlay(el, letters, side, kind, zoom) {
		stopIdle();
		S.busy = true;
		splitWord(el, letters);
		face(-side);
		if (kind === 'bat') {
			pawAt({ dir: -side, reach: 41, height: 22 }, function (t) {
				var first = ease((t - .34) / .13), second = ease((t - .64) / .16);
				letters[0].glyph.style.transform = 'translate(' + (side * (3 * first - 7 * second)) + 'px,' +
					(3 * first + 3 * second) + 'px) rotate(' + (side * (32 * first - 109 * second)) + 'deg)';
				letters[1].glyph.style.transform = 'translateY(' + (4 * second) + 'px) rotate(' + (-side * 23 * second) + 'deg)';
			});
			return;
		}
		pose('walk', 'is-' + kind);
		var draw = sideView(), from = S.x, y = S.y;
		if (kind === 'hairball') {
			/* 小さく二度えずいてから、最後に毛玉がぽとりと落ちる。 */
			var ball = document.createElement('span');
			ball.className = 'mm-cat-hairball';
			ball.setAttribute('aria-hidden', 'true');
			letters[0].glyph.parentNode.appendChild(ball);
			motion(3950, function (t) {
				function pulse(start, width) {
					var v = Math.sin(Math.PI * clamp((t - start) / width, 0, 1));
					return v * v;
				}
				var heave = .65 * pulse(.06, .21) + .82 * pulse(.29, .2) + pulse(.51, .23);
				var bend = ease(t / .23) * (1 - ease((t - .8) / .2));
				draw({ heave: heave, sniff: .45 * bend + .46 * heave, sway: 3 * heave });
				var drop = clamp((t - .62) / .125, 0, 1);
				var bounce = pulse(.745, .09);
				ball.style.transform = 'translate(' + (-side * drop * 4) + 'px,' +
					(-9 + 9 * drop * drop - 2 * bounce) + 'px) scale(' + ease(drop * 2.4) + ',' +
					(ease(drop * 3) * (1 + .44 * Math.sin(Math.PI * drop) - .3 * bounce)) + ')';
			}, finishAction);
			return;
		}

		if (kind === 'eat') {
			S.nextMeal = Date.now() + rnd(45000, 90000);
			motion(3350, function (t) {
				var bite = clamp((t - .17) / .61, 0, 1) * 4;
				var dip = Math.sin(Math.PI * bite);
				draw({ sniff: ease(t / .17) * (1 - ease((t - .8) / .2)) * (.71 + .32 * dip * dip), sway: dip * 3 });
				var eaten = 0;
				for (var i = 0; i < 4; i++) { eaten += ease((bite - i - .4) / .38) / 4; }
				letters[0].glyph.style.transform = 'translateX(' + (side * eaten * 4) + 'px) scale(' + (1 - eaten) + ')';
				letters[0].glyph.style.opacity = eaten >= 1 ? '0' : '1';
			}, finishAction);
			return;
		}
		/* 小さな山を置き、後ろ足でかいた文字を放物線に沿って一つずつ重ねる。 */
		face(side);
		var mound = document.createElement('span');
		mound.setAttribute('aria-hidden', 'true');
		mound.className = 'mm-cat-mound';
		letters[0].glyph.parentNode.appendChild(mound);
		var pile = [[-7, 1, -25], [6, 1, 31], [-2, -2, 9], [2, -6, -40], [0, -9, 18]];
		motion(4700, function (t) {
			var dig = clamp((t - .36) / .53, 0, 1) * 5;
			var squat = ease(t / .11) * (1 - ease((t - .2) / .1));
			var advance = ease((t - .21) / .15);
			place(from + side * 24 * advance, y);
			draw({ low: .89 * squat, dig: dig, sway: 6 * Math.sin(tau * dig) });
			mound.style.transform = 'translateX(' + (side * 13) + 'px) scale(' + ease((t - .14) / .08) + ')';
			mound.style.opacity = 1 - ease((dig - 3.6) / 1.1);
			for (var i = 0; i < letters.length; i++) {
				var p = clamp((dig - i) / .95, 0, 1);
				var dx = (letters[0].rect.left - letters[i].rect.left) / zoom + side * (13 + pile[i][0]);
				var dy = pile[i][1] * p - 4 * p * (1 - p) * (21 + i * 3);
				letters[i].glyph.style.transform = 'translate(' + dx * p + 'px,' + dy + 'px) rotate(' +
					(side * (360 + pile[i][2]) * p) + 'deg)';
			}
		}, function () { mound.remove(); finishAction(); });
	}

	function visitWord(atTop) {
		var words = document.querySelectorAll(atTop ? '.mm-item .mm-crumb' : WORDS), best = null;
		var bar = document.querySelector('.mm-buybar.is-on');
		var bottom = bar ? Math.min(vh(), bar.getBoundingClientRect().top) : vh();
		var side = 1, score = Infinity, roll = Math.random();
		/* お腹が空くまでは手で遊ぶ。食べた直後は続けて食べない。 */
		var hungry = Date.now() >= S.nextMeal;
		var kind = roll < .38 && hungry ? 'eat' : roll < .82 ? 'bat' : roll < .93 ? 'bury' : 'hairball';
		if (atTop) { kind = 'bat'; }
		var count = kind === 'bat' ? 2 : kind === 'bury' ? 5 : 1;
		var small = vw() <= 760;
		var reach = kind === 'bat' ? 41 * (small ? 36 : 44) / 84 : (small ? 23 : 27);
		words.forEach(function (el) {
			var rect = el.getBoundingClientRect();
			if (rect.top < (small ? 135 : 110) || rect.bottom > bottom - 20 || !rect.width || getComputedStyle(el).visibility !== 'visible') { return; }
			/* 商品説明を読んでいるときは近くの日本語見出しを優先する。 */
			var priority = el.matches('.mm-desc > h2,.mm-desc__body h3,.mm-kw__label') ? 260 :
				el.matches('.mm-en') ? -140 : 0;
			(atTop ? [1] : [1, -1]).forEach(function (d) {
				var letters = wordEdge(el, d, count);
				if (!letters) { return; }
				var r = letters[0].rect, x = r.left + r.width / 2 + d * reach;
				var distance = Math.abs(S.x - x) * .45 + Math.abs(S.y - sy() - r.bottom) - priority;
				/* 折返しで行の反対側や隣のリンクに重なる場合は使わない。 */
				var hit = document.elementFromPoint(x, r.bottom - 12);
				if (hit && hit.closest('a,button,input,select,textarea,[role="button"]')) { return; }
				if (x < 58 || x > vw() - 58 || distance >= score) { return; }
				score = distance;
				side = d;
				best = { el: el, x: x, y: r.bottom + sy() };
			});
		});
		if (!best) { return false; }
		if (atTop) {
			var home = markPos(top);
			place(home.x, home.y);
			S.mode = 'out';
			top.classList.add('is-away');
			b.style.opacity = 1;
		}
		hop(best, function () {
			S.ledge = ledgeOf(best.el, true);
			var letters = wordEdge(best.el, side, count);
			if (!letters || !inView()) { finishAction(); return; }
			var r = letters[0].rect, x = r.left + r.width / 2 + side * reach;
			if (Math.abs(x - S.x) > 4 || Math.abs(r.bottom + sy() - S.y) > 4) { finishAction(); return; }
			nextWord = Date.now() + (atTop ? rnd(5500, 9500) : rnd(17000, 31000));
			letterPlay(best.el, letters, side, kind, 1);
		});
		return true;
	}

	function act() {
		if (S.busy || S.mode !== 'out') { return; }
		if (S.station && station() === S.station) { stationAct(S.station); return; }
		resync();
		var r = Math.random();
		var l = S.ledge && ledgeOf(S.ledge.el, S.ledge.bottom);
		if (!inView()) { check(); idle(); return; }
		if (S.ledge && (!l || S.x < l.x0 - 26 || S.x > l.x1 + 26)) { follow(); return; }
		if (Date.now() >= nextWord && Math.random() < (item ? .42 : .16) && visitWord()) { return; }
		if (r < .055 && peekBetween(l)) { return; }
		if (r < .15 && crossShelf(l)) { return; }
		if (r >= .15 && r < .19 && pounceOnLedge(l, null)) { return; }
		if (r >= .15 && r < .25 && dash(l)) { return; }
		if (r >= .25 && r < .42 && l && investigate(l)) { return; }
		if (r < .56 && l && l.x1 - l.x0 > 38 && !l.fixed) {
			var x = rnd(l.x0, l.x1);
			if (Math.abs(x - S.x) < 30) { x = (S.x - l.x0 > l.x1 - S.x) ? l.x0 : l.x1; }
			var limit = rnd(48, 120);
			x = clamp(x, S.x - limit, S.x + limit);
			if (Math.abs(x - S.x) > 46 && Math.random() < .4) { pauseWalk(x); }
			else { walkTo(x); }
			return;
		}
		if (r < .56) {
			if (Math.random() < .45) { follow(); return; }
			r = rnd(.56, 1);
		}
		if (r < .60) { stretch(); return; }
		if (r < .65) { scratch(); return; }
		if (r < .69) { during('sit', 'is-groom', 6600); return; }
		if (r < .73) { during('walk', 'is-sniff', 2600); return; }
		if (r < .77) { chaseTail(); return; }
		if (r < .79) { startled(); return; }
		if (r < .83) { face(-dir()); during('sit', 'is-stare', rnd(2700, 4200)); return; }
		if (r < .87) { during('loaf', '', rnd(3500, 5400)); return; }
		if (r < .93) { nap(); return; }
		if (r < .95) { during('sit', 'is-poke', 1900); return; }
		follow();
	}
	function finishAction() {
		S.hovering = false;
		S.busy = false;
		pose('sit');
		resync();
		idle();
		check();
	}
	function stretch() {
		stopIdle();
		S.busy = true;
		pose('walk', 'is-stretch');
		var draw = sideView();
		motion(3100, function (t) {
			var bow = ease(t / .34) * (1 - ease((t - .68) / .32));
			draw({ bow: bow, sway: 4 * Math.sin(t * tau) });
		}, finishAction);
	}
	function walkTo(x, done) {
		S.busy = true;
		face(x >= S.x ? 1 : -1);
		pose('walk');
		var draw = sideView(), from = S.x, distance = Math.abs(x - from);
		var cycle = stride * inn.querySelector('svg').getBoundingClientRect().height / 72;
		motion(distance / cycle * 930, function (t) {
			var moved = distance * t;
			draw({ phase: moved / cycle });
			place(mix(from, x, t), S.y);
		}, done || finishAction);
	}
	function resync() {
		if (S.busy || S.mode !== 'out' || !S.ledge) { return; }
		var l = ledgeOf(S.ledge.el, S.ledge.bottom);
		if (l && Math.abs(l.y - S.y) > 1) { place(clamp(S.x, l.x0, l.x1), l.y); }
	}

	/* ロゴマークへ出入りする */
	function markPos(el) { var r = el.getBoundingClientRect(); return { x: r.left + window.pageXOffset + r.width / 2, y: r.bottom + sy() }; }
	function goMark(el, mode) {
		S.busy = true;
		stopIdle();
		clearTimeout(S.pending); S.pending = null;
		(el === top ? foot : top).classList.add('is-away');
		var to = markPos(el);
		if (!inView()) { place(to.x + (Math.random() < 0.5 ? -170 : 170), mode === 'home' ? sy() + vh() * 0.7 : sy() + 40); }
		if (mode === 'foot') { b.classList.add('is-white'); }
		b.style.opacity = 1;
		hop(to, function () {
			b.classList.remove('is-white');
			S.mode = mode; S.ledge = null; S.busy = false;
			hello(el);
			check();
		}, function () {
			/* 飛んでいる途中から、猫が消えながらマークが出てくる */
			b.style.opacity = 0;
			el.classList.remove('is-away');
		});
	}
	function leaveMark() {
		var el = S.mode === 'home' ? top : foot, white = S.mode === 'foot';
		S.mode = 'out'; S.ledge = null; S.busy = true;
		hello(el);
		setTimeout(function () {
			var p = markPos(el);
			place(p.x, p.y);
			b.classList.toggle('is-white', white);
			setTimeout(function () { b.classList.remove('is-white'); }, 420);
			pose('sit');
			el.classList.add('is-away');
			b.style.opacity = 1;
			setTimeout(follow, 160);
		}, 620);
	}

	/* 決まった場所（data-cat-spot）が画面に入ったら、必ずそこへ行って決まった仕草をする */
	function station() {
		var els = document.querySelectorAll('[data-cat-spot]'), i, r;
		for (i = 0; i < els.length; i++) {
			r = els[i].getBoundingClientRect();
			if (r.width && r.top > 96 && r.bottom < vh() - 24) { return els[i]; }
		}
		return null;
	}
	function stationPos(el) {
		var r = el.getBoundingClientRect(), px = window.pageXOffset;
		if (el.getAttribute('data-cat-spot') === 'play') {
			return { x: r.right + px - 30, y: r.top + sy(), x0: r.left + px + 26, x1: r.right + px - 26, d: -1 };
		}
		var right = r.right + 26 < vw() - 20;
		return { x: right ? r.right + px + 24 : r.left + px - 24, y: r.bottom + sy() + 3, d: right ? -1 : 1 };
	}
	function goStation(el) {
		var to = stationPos(el);
		S.busy = true;
		stopIdle();
		clearTimeout(S.pending); S.pending = null;
		if (S.y < sy() - 60) { place(clamp(S.x, 30, vw() - 30), sy() - 50); }
		if (S.y > sy() + vh() + 60) { place(clamp(S.x, 30, vw() - 30), sy() + vh() + 60); }
		b.style.opacity = 1;
		hop(to, function () {
			S.ledge = null; S.busy = false; S.stn = 0;
			stationAct(el);
		});
	}
	function stationAct(el) {
		var to = stationPos(el), kind = el.getAttribute('data-cat-spot');
		if (kind !== 'play') {
			if (Math.abs(S.x - to.x) > 2 || Math.abs(S.y - to.y) > 2) { place(to.x, to.y); }
			face(to.d);
			pose('sit', 'is-tilt');
			idle();
			return;
		}
		if (Math.abs(S.y - to.y) > 2) { place(clamp(S.x, to.x0, to.x1), to.y); }
		var mid = (to.x0 + to.x1) / 2, side = S.x > mid ? 1 : -1, n = (S.stn = (S.stn || 0) + 1) % 5;
		if (n === 1 || n === 3) { pawAt({ dir: -side, reach: 30, height: 3 }); return; }
		if (n === 2) { face(-side); during('sit', 'is-stare', 2400); return; }
		if (n === 4) { walkTo(side > 0 ? to.x0 : to.x1); return; }
		face(-side); during('sit', 'is-poke', 1900);
	}

	function want() {
		if (sy() < 60) { return 'home'; }
		return foot.getBoundingClientRect().top < vh() - 40 ? 'foot' : 'out';
	}
	function check() {
		if (S.busy) { return; }
		var w = want();
		if (w !== 'out') { if (S.mode !== w) { goMark(w === 'home' ? top : foot, w); } return; }
		if (S.mode !== 'out') { leaveMark(); return; }
		var st = station();
		if (st && S.station !== st) { S.station = st; goStation(st); return; }
		if (!st && S.station) { S.station = null; if (S.cls === 'is-tilt') { pose('sit'); } }
		if (inView() || S.pending) { return; }
		var slow = asleep();
		S.pending = setTimeout(function () {
			S.pending = null;
			if (S.busy || want() !== 'out' || inView()) { check(); return; }
			S.busy = true;
			stopIdle();
			if (slow) { pose('sit'); setTimeout(follow, 500); }
			else if (Math.random() < 0.28) { peekThenFollow(); }
			else { follow(); }
		}, slow ? rnd(1600, 3200) : rnd(350, 1000));
	}

	/* 寝ているときに構われた：耳だけ動かす／しっぽだけ動かす／急に起きる／へそ天になる */
	function drowsy(wake, roll) {
		var r = Math.random();
		if (r < wake) { during('sit', 'is-startle', 1400); return; }
		if (r < wake + roll && S.pose === 'sleep') { belly(7000); return; }
		var base = S.cls.replace(/\s*r-\w+/g, '');
		pose(S.pose, base + (Math.random() < 0.55 ? ' r-ear' : ' r-tail'));
		S.naps.push(setTimeout(function () { if (asleep()) { pose(S.pose, base); } }, 2200));
	}

	/* マウスが近づいたとき */
	function hover(dx) {
		if (asleep()) { drowsy(0.2, 0); return; }
		face(dx >= 0 ? 1 : -1);
		var r = Math.random();
		if (r < 0.45) { during('sit', 'is-punch', 950); }
		else if (r < 0.65) { during('hiss', '', 1000); }
		else { during('sit', 'is-stare', 1500); }
	}
	/* タップ・クリックされたとき */
	function tap(dx) {
		var r = Math.random();
		if (asleep()) { drowsy(0.22, 0.25); return; }
		face(dx >= 0 ? 1 : -1);
		if (r < .10) { startled(); }
		else if (r < 0.26) { during('walk', 'is-rub', 2200); }
		else if (r < 0.48) { during('sit', 'is-punch', 950); }
		else if (r < 0.62) { during('hiss', '', 1100); }
		else if (r < 0.82) {
			var l = S.ledge && ledgeOf(S.ledge.el, S.ledge.bottom);
			if (!dash(l, dx > 0 ? -1 : 1)) { S.busy = true; stopIdle(); follow(); }
		}
		else { belly(6000); }
	}
	function near(e, d) { var dx = e.pageX - S.x, dy = e.pageY - (S.y - 20); return dx * dx + dy * dy < d * d ? (dx || 1) : 0; }
	document.addEventListener('mousemove', function (e) {
		S.mouse = { x: e.pageX, y: e.pageY, t: Date.now() };
		if (S.mode !== 'out' || S.busy || Date.now() < S.cool) { return; }
		var dx = near(e, 135);
		if (dx && Math.abs(dx) > 70 && !asleep() && S.ledge && Date.now() >= (S.nextHunt || 0)) {
			var l = ledgeOf(S.ledge.el, S.ledge.bottom);
			S.nextHunt = Date.now() + 2200;
			if (Math.random() < .36 && pounceOnLedge(l, S.mouse)) { S.cool = Date.now() + 4100; return; }
		}
		dx = near(e, 70);
		if (dx) { S.cool = Date.now() + 2600; hover(dx); S.hovering = S.busy; }
	}, { passive: true });
	document.addEventListener('pointerdown', function (e) {
		/* 近づいた直後のクリックは短いマウス反応より優先する。 */
		if (S.mode !== 'out' || (S.busy && !S.hovering)) { return; }
		var dx = near(e, 62);
		if (dx) {
			S.cool = Date.now() + 2600;
			if (S.hovering) { stopIdle(); S.hovering = false; S.busy = false; }
			tap(dx);
		}
	}, { passive: true });
	top.addEventListener('mouseenter', function () { if (S.mode === 'home') { hello(top); } });

	var raf = null;
	window.addEventListener('scroll', function () {
		if (raf) { return; }
		raf = requestAnimationFrame(function () { raf = null; if (S.ledge && S.ledge.fixed) { resync(); } check(); });
	}, { passive: true });
	window.addEventListener('resize', function () { resync(); check(); });
	setInterval(function () { resync(); check(); }, 900);
	/* しっぽ・耳の動きを数秒ごとに入れ替える */
	setInterval(function () { if (!S.busy && S.mode === 'out' && VAR[S.pose] && Math.random() < 0.7) { dress(); } }, 3800);
	setTimeout(function () { if (S.mode === 'home') { hello(top); } }, 900);
	/* 商品を最上部で眺めている時にも、一度だけパンくずの文字を叩いてロゴへ戻る。 */
	if (item) {
		setTimeout(function () {
			if (!document.hidden && !S.busy && S.mode === 'home' && sy() < 60) { visitWord(true); }
		}, rnd(8500, 14500));
	}
	check();
})();
