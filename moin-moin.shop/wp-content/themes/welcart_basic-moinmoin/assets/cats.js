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
	var PROFILE = '<path d="M-14 3 Q-13 -1 -11 -4 L-12 -17 Q-12 -19 -10 -17 L-2 -10 Q1 -11 4 -10 L10 -16 Q11 -17 11 -15 L10 -5 Q12 -3 12 0 L16 3 Q16 5 13 6 Q12 11 3 10 L-7 10Z"/>';
	var sleepyFace = '<path d="M-14 -3L-14 -17L-4 -10Q0 -11 5 -10L15 -17L14 -2C17 16 -18 16 -14 -3Z"/>' +
		'<g fill="#fff4df"><ellipse cx="-6" cy="0" rx="1.8" ry="2.6"/><ellipse cx="6" cy="0" rx="1.8" ry="2.6"/></g>';
	var SIT_BASE = '<svg viewBox="0 0 70 84"><path class="c-tail" d="M18 79 C6 81 -4 76 -8 64" ' + K + '"4.2"/><path d="M16 81 C9 66 15 46 29 36 C33 30 38 26 42 24 L50 28 C50 40 47 52 47 81 Z"/><ellipse cx="24" cy="70" rx="12" ry="11"/><path d="M39 46 L41 80" ' + K + '"4.5"/>';
	var SVG = {
		wash: SIT_BASE
			+ '<path class="c-neck" ' + K + '"18"/>'
			+ '<g class="c-head"><g class="c-front" opacity="0"><ellipse rx="11" ry="9"/><path d="M-10 0L-9 -15L0 -6L9 -15L10 0Z"/></g>'
			+ '<g class="c-side"><path class="c-tongue" fill="none" stroke="#d98385" stroke-linecap="round" stroke-width="3.3"/>'
			+ '<g transform="scale(.83 .83)">' + PROFILE + '</g><ellipse class="c-eye" cx="5.5" cy="0" rx="2" ry="2.7" fill="#fff4df" opacity="0"/><path class="c-lid" d="M2 0q3 3 6 0" stroke="#FBF1EF" stroke-width="1.6" stroke-linecap="round" fill="none"/></g></g>'
			+ '<path class="c-wrist" ' + K + '"5.4"/><ellipse class="c-pad" rx="4.5" ry="3.3"/></svg>',

		sit: SIT_BASE + '<g class="c-arm"><path d="M45 46 L46 63" ' + K + '"4.5"/><g class="c-fore"><path d="M46 63 L47 78" ' + K + '"4.5"/><ellipse cx="48.5" cy="80" rx="4.2" ry="2.6"/></g></g><g class="c-head">' + HEAD + '</g></svg>',
		reach: '<svg viewBox="0 0 70 84">'
			+ '<path d="M19 76 Q-8 86 -12 61" ' + K + '"4.8"/>'
			+ '<path d="M12 62 Q7 69 13 78 Q17 84 32 82 L41 82 Q42 76 33 75 L37 61Z"/>'
			+ '<path class="c-far" opacity=".8" ' + K + '"6.5"/><path class="c-body"/>'
			+ '<g class="c-head">' + HEAD + '</g><path class="c-near" ' + K + '"7"/></svg>',
		/* 横姿は同じ骨格で歩行・走行・伸び・跳躍を描く。 */
		walk: '<svg viewBox="0 0 142 72"><g class="c-spine">'
			+ '<path class="c-tail" ' + K + '"5.4"/><g opacity=".82"><path class="c-leg"/><path class="c-leg"/></g>'
			+ '<path class="c-body"/><path class="c-leg"/><path class="c-leg"/>'
			+ '<g class="c-head">' + PROFILE + '<path class="c-smile" d="M2 0q3 3 6 0" stroke="#FBF1EF" stroke-width="1.8" fill="none" stroke-linecap="round" opacity="0"/></g>'
			+ '</g></svg>',
		curl: '<svg viewBox="0 0 100 62">'
			+ '<path class="c-breath" d="M9 41C5 20 20 5 42 5C63 4 76 15 82 32Q92 55 64 58H32Q12 58 9 41Z"/>'
			+ '<g class="c-nest"><path d="M55 32L55 13Q55 11 58 14L67 24Q72 23 77 24L86 35Q86 51 70 51Q54 49 55 32Z"/>'
			+ '<path class="c-ear" d="M76 25L91 13Q93 12 92 16L86 35Z"/>'
			+ '<path d="M60 35q3 3 7 0M74 35q3 3 7 0" stroke="#FBF1EF" stroke-width="1.9" stroke-linecap="round" fill="none"/></g>'
			+ '<path class="c-wrap" d="M15 33C4 50 26 57 47 57Q79 59 89 45Q92 40 87 38" ' + K + '"8"/></svg>',

		loaf: '<svg viewBox="0 0 88 58">'
			+ '<path class="c-breath" d="M7 48 C-1 33 9 13 31 12 C55 10 77 23 78 42 Q79 57 58 57 H28 Q11 57 7 48Z"/>'
			+ '<g class="c-head"><path d="M43 20 L43 3 Q44 1 46 3 L55 11 Q62 9 67 11 L78 3 Q80 2 79 6 L78 20 C84 39 42 45 43 20Z"/>'
			+ '<path d="M50 23 q3 3 7 0 M65 23 q4 3 7 0" stroke="#FBF1EF" fill="none" stroke-width="2" stroke-linecap="round"/></g></svg>',
		chase: '<svg viewBox="0 0 142 80">'
			+ '<path class="c-tail" ' + K + '"5.4"/><g opacity=".82"><path class="c-leg"/><path class="c-leg"/></g>'
			+ '<path class="c-body"/><path class="c-neck" ' + K + '"19"/><ellipse class="c-haunch" rx="14.5" ry="15.5"/><ellipse class="c-chest" rx="12" ry="13"/>'
			+ '<path class="c-leg"/><path class="c-leg"/><g class="c-head"><g class="c-side">' + PROFILE + '</g>'
			+ '<g class="c-front">' + sleepyFace + '</g></g></svg>',
		sleep: '<svg viewBox="0 0 108 46">'
			+ '<path class="c-hang" d="M15 33 C4 36 3 46 7 57 Q10 65 14 64" ' + K + '"5.5"/>'
			+ '<path class="c-breath" d="M13 42 C3 30 14 9 37 7 C57 4 73 10 81 24 Q86 31 84 42 C65 46 25 47 13 42Z"/>'
			+ '<path class="c-lazy-far" opacity=".82" d="M46 34 Q76 30 96 33 C104 33 104 39 99 40 H48Z"/>'
			+ '<path class="c-lazy" d="M43 36 Q64 35 94 39 C102 38 105 45 98 46 H44Z"/>'
			+ '<g class="c-head"><path d="M68 30 C67 15 90 12 94 26 L98 30 Q99 38 84 40 Q69 40 68 30"/>'
			+ '<path class="c-ear2" d="M70 26 L68 10 Q72 10 81 20Z"/><path class="c-ear" d="M81 20 L92 12 L91 27Z"/>'
			+ '<path d="M85 28 q3 3 6 0" fill="none" stroke="#FBF1EF" stroke-width="1.7" stroke-linecap="round"/></g></svg>',
		back: '<svg viewBox="0 0 137 61">'
			+ '<path class="c-hang" d="M37 46C13 39 15 62 4 65Q-2 66 -3 61" ' + K + '"5.5"/>'
			+ '<path opacity=".82" d="M44 38Q32 28 30 18L15 12Q10 12 9 8Q9 4 15 5L34 10Q38 11 41 17L56 30Z"/>'
			+ '<path class="c-kick" d="M89 37Q108 19 99 8L89 2Q83 -2 81 3Q80 6 86 8L92 13L80 28Z"/>'
			+ '<path class="c-breath" d="M24 45C18 32 26 17 42 17C53 17 57 22 67 22C78 22 83 16 94 22Q101 27 107 38L117 44L113 56C102 60 90 61 74 60C52 59 32 65 24 45Z"/>'
			+ '<path class="c-kick2" d="M30 39Q32 25 45 16L39 9Q34 10 32 6Q30 2 36 1L43 1Q47 1 50 7L56 16C60 23 53 35 43 41Z"/>'
			+ '<path d="M85 35Q76 28 77 19L69 15Q64 17 62 13Q61 8 68 8L80 10Q84 10 85 15L94 30Z"/>'
			+ '<g transform="translate(119 45) rotate(61)"><path d="M-13 -3 L-13 -16 Q-12 -18 -10 -16 L-4 -10 Q0 -11 5 -10 L12 -16 Q14 -17 13 -13 L12 -3 C17 16 -17 15 -13 -3Z"/>'
			+ '<path d="M-9 -1q2.5 3 5 0M3 -1q2.5 3 5 0" stroke="#FBF1EF" stroke-width="1.7" stroke-linecap="round" fill="none"/></g></svg>',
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
	var links = !!document.querySelector('.mm-links-page .mm-links');
	var PRODUCT = '.mm-card__name,.mm-lcard__name,.mm-lcard__say,.mm-buy__name';
	WORDS += ',' + PRODUCT;
	if (links) {
		TOPS += ',.mm-links__btns a,.mm-links__foot';
		BOTS += ',.mm-links section h2,.mm-links__sub';
		WORDS += ',.mm-links section h2,.mm-links__sub,.mm-links__lead';
	}
	var nextWord = 0, nextSlip = 0, generation = 0;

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
		if (S.pose !== p) {
			// 足元を固定したまま、前の姿勢のシルエットを短く残す。
			if (S.pose && inn.animate && p !== 'held' && S.pose !== 'held') {
				var previous = inn.cloneNode(true);
				previous.classList.add('mm-outgoing');
				inn.parentNode.appendChild(previous);
				var ms = p === 'curl' || p === 'sleep' || p === 'back' || p === 'loaf' || p === 'slip' ? 260 : 145;
				var fade = previous.animate([{ opacity: .96 }, { opacity: 0 }], { duration: ms, easing: 'ease-out' });
				fade.onfinish = function () { previous.remove(); };
				inn.animate([{ opacity: .16, translate: '0 2px' }, { opacity: 1, translate: '0 0' }], { duration: ms, easing: 'ease-out' });
			}
			S.pose = p;
			inn.innerHTML = SVG[p];
		}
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
	function asleep() { return S.pose === 'sleep' || S.pose === 'back' || S.pose === 'curl'; }
	function hello(el) { el.classList.remove('is-hello'); void el.offsetWidth; el.classList.add('is-hello'); setTimeout(function () { el.classList.remove('is-hello'); }, 1900); }

	/* 足元を y=72 に揃える。距離は SVG の座標、時刻は 0〜1。 */
	var stride = 56, runStride = 104, tau = 2 * Math.PI;
	function ease(t) { t = clamp(t, 0, 1); return t * t * (3 - 2 * t); }
	function mix(a, b, t) { return a + (b - a) * t; }
	function motion(ms, draw, done) {
		var current = generation, start;
		draw(0);
		function frame(now) {
			if (current !== generation) { return; }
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

	function leg(x, y, paw, front, facing) {
		if (facing === undefined) { facing = 1; }
		var u = paw.x, v = paw.y, dx = u - x, dy = v - y;
		var bend = clamp((dy - 10) / 21, 0, 1);
		var knee = x + dx * .41 + (front ? -4 : 5.5) * bend * facing;
		var ky = y + dy * .4;
		var heel = x + dx * .8 + (front ? 4 * paw.fold : -5.5 * bend) * facing;
		var hy = y + dy * (front ? .81 : .69) - 1.5 * paw.fold;
		var thigh = front ? 7 : 11, joint = front ? 4 : 6.2;
		/* 腿から足首に向けて細くし、関節の両側を曲線でつなぐ。 */
		function edge(side) {
			var k = knee + joint * side, h = heel + 2.9 * side;
			return [x + thigh * side, y - 3, k, ky, (k + h) / 2, (ky + hy) / 2, h, hy];
		}
		var l = edge(-1), r = edge(1), tip = u + 2.4 * facing;
		return ['M', l[0], l[1],
			'Q', l[2], l[3], l[4], l[5], 'Q', l[6], l[7], u - 2.6, v,
			'C', tip - 6, v + 1, tip - 5, v + 3, tip, v + 3,
			'C', tip + 6, v + 3, tip + 6, v, u + 2.8, v - 2,
			'Q', r[6], r[7], r[4], r[5], 'Q', r[2], r[3], r[0], r[1], 'Z'].join(' ');
	}

	function sideView() {
		var spine = inn.querySelector('.c-spine');
		var legs = spine.querySelectorAll('.c-leg');
		var tail = spine.querySelector('.c-tail'), body = spine.querySelector('.c-body');
		var head = spine.querySelector('.c-head');
		// その場の半回転。顔を先に向け、肩、腰、しっぽが順に追いつく。
		function turn(t) {
			function axis(start, span) { return Math.cos(Math.PI * ease((t - start) / span)); }
			var d = axis(.08, .81), side = Math.sqrt(1 - d * d);
			var rear = 71 - 23 * axis(.16, .81), front = 71 + 21 * d;
			var look = axis(0, .71), nx = front + 18 * look, ny = 21 - 6 * side;
			var left = Math.min(rear, front), right = Math.max(rear, front);
			var trail = axis(.23, .77), end = rear - 46 * trail;
			var drop = 30 * side;
			path(tail, ['M', rear, 31, 'C', rear - 30 * trail, 32, end + 16 * trail, 1 + drop,
				end + 6 * trail, 5 + drop, 'Q', end, 6 + drop, end, 12 + drop]);
			path(body, ['M', left, 18, 'Q', left - 15, 18, left - 14, 35,
				'Q', left - 13, 54, left + 4, 47, 'Q', 71, 43, right, 48,
				'Q', right + 14, 48, right + 13, 32, 'Q', right + 12, 15, right, 18,
				'Q', 71, 21 - 8 * side, left, 18, 'Z']);
			for (var i = 0; i < 4; i++) {
				var fore = i % 2, far = i < 2, joint = fore ? front : rear;
				var step = clamp((t - (fore ? 0 : .17) - (far ? .18 : 0)) / .65, 0, 1);
				var lift = Math.sin(Math.PI * step * 2);
				var x = 71 + ((fore ? 22 : -23) + (far ? -4 : 3)) * Math.cos(Math.PI * ease(step));
				var paw = { x: x + (far ? -7 : 7) * side, y: 69 - 8 * Math.abs(lift), fold: Math.abs(lift) };
				legs[i].setAttribute('d', leg(joint, 35, paw, fore, d));
			}
			head.setAttribute('transform', 'translate(' + nx + ' ' + ny + ') rotate(' +
				(look * 5) + ') scale(' + (look < 0 ? -1 : 1) + ' 1)');
		}
		return function (o) {
			if (o.turn !== undefined) { turn(o.turn); return; }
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
			var rub = o.rub;
			if (rub) {
				hip -= 3 * rub.lean - 6 * rub.flank;
				a -= 6 * rub.lean - 5 * rub.flank;
				chest += 6 * rub.shoulder + 3 * rub.lean;
				b += 9 * rub.lean + 6 * rub.shoulder;
				nx += 7 * rub.lean + 5 * rub.cheek - 5 * rub.shoulder;
				ny = mix(ny, 66 - rub.level, rub.lean) - 6 * rub.cheek;
			}
			if (o.knead) { b += 2 * Math.abs(o.knead); ny += 4 * Math.abs(o.knead); }
			var arch = (a + b) / 2 - 13 + bow * 7 - tuck * 20 - heave * 21;
			if (rub) { arch -= 8 * rub.shoulder + 10 * rub.flank; }
			if (running) { arch += 7 * bound - 4; ny += 6; }
			var sway = Math.sin(beat - .7) * 4 + (o.sway || 0);
			var tip = (running ? 25 : 7) + 23 * kick + sway + (walking ? 4 * Math.cos(beat) : 0);
			spine.setAttribute('transform', 'rotate(' + angle + ' 70 35)');
			tail.setAttribute('d', ['M', hip - 9, a - 4,
				'C', hip - 33, a - 5, 24 + sway, tip - 4, 11 + sway, tip,
				'Q', 4 + sway, tip + 1, 5 + sway, tip + 7].join(' '));
			if (rub) {
				var up = ease(rub.t / .27) * (1 - ease((rub.t - .79) / .21));
				var curl = Math.sin(rub.t * tau * 1.6) * 4 * up;
				path(tail, ['M', hip - 9, a - 4,
					'C', hip - 33 + 29 * up, a - 5 - 16 * up, 24 + sway + 12 * up, tip - 4 - 13 * up,
					11 + sway + 16 * up + curl, tip - 16 * up,
					'Q', 4 + sway + 15 * up + curl, tip + 1 - 15 * up, 5 + sway + 14 * up + curl, tip + 7 - 14 * up]);
			}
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
				if (rub && rub.step) {
					// 四肢を順に踏み替え、接地中は胴が進んだ分だけ足を引く。
					var start = (front ? .43 : .52) + (far ? 0 : .14);
					var swing = clamp((rub.t - start) / .33, 0, 1);
					paw.x += rub.step * (ease(swing) - rub.slide);
					paw.fold = Math.sin(Math.PI * swing);
					paw.y -= paw.fold * 8;
				}
				if (o.shuffle) {
					var strideTime = clamp((o.shuffle.t - (far ? 0 : .24)) / .76, 0, 1);
					paw.x += o.shuffle.distance * (ease(strideTime) - ease(o.shuffle.t));
					paw.y -= Math.sin(Math.PI * strideTime) * (front ? 7 : 5);
				}
				paw.y -= tuck * (front ? 14 : 11);
				paw.fold += tuck;
				if (front) {
					if (o.knead) {
						var press = Math.max(0, far ? o.knead : -o.knead);
						paw.x += press * 5 + (far ? -3 : 3);
						paw.y -= press * 13;
						paw.fold += press;
					}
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
					if (o.rake && far === o.rake.far) {
						// 字の手前に足を出し、地面を後ろへ蹴ってから持ち上げて戻す。
						var t = o.rake.phase;
						var plant = ease(t / .24), sweep = ease((t - .32) / .22), recover = ease((t - .55) / .33);
						paw.x = mix(paw.x, 52 + 9 * (1 - ease((t - .22) / .10)) - 24 * sweep, plant * (1 - recover));
						paw.y -= 6 * Math.sin(Math.PI * plant) + 13 * sweep * (1 - recover);
						paw.fold = sweep * (1 - recover);
					}
				}
				legs[i].setAttribute('d', leg(front ? chest : hip, front ? b : a, paw, front));
			}
		};
	}

	/* 抱っこ中は胸元が支点。腰、後ろ足、しっぽを別々に遅らせる。 */
	SVG.held = '<svg viewBox="-48 -38 96 140">' +
		'<path class="c-string" ' + K + '"5"/><path class="c-hind" ' + K + '"7"/>' +
		'<path class="c-trunk"/><path class="c-arms" ' + K + '"6.5"/>' +
		'<g class="c-face">' + sleepyFace + '</g></svg>';
	SVG.slip = '<svg viewBox="-65 -48 130 48">' +
		'<path class="c-string" ' + K + '"5"/><path class="c-hind" ' + K + '"7"/>' +
		'<path class="c-trunk" ' + K + '"29"/><ellipse class="c-rump" rx="19" ry="16"/>' +
		'<path class="c-arms" ' + K + '"6"/><g class="c-face">' + sleepyFace +
		'<path class="c-lids" d="M-9 0q3 3 6 0M3 0q3 3 6 0" stroke="#fff4df" stroke-width="1.8" fill="none"/></g></svg>';

	function joints() {
		function part(name) { return inn.querySelector('.c-' + name); }
		return { head: part('face'), body: part('trunk'), arms: part('arms'), hind: part('hind'), tail: part('string') };
	}
	function path(el, points) { el.setAttribute('d', points.join(' ')); }
	function rotateAt(el, x, y, a) {
		el.setAttribute('transform', 'translate(' + x + ' ' + y + ') rotate(' + a + ')');
	}
	function hang(j, t, swing, lift) {
		var x = 17 * swing + 2 * Math.sin(3 * t);
		var y = 32 + 29 * lift + 1.6 * Math.sin(4 * t);
		var flick = 10 * Math.sin(5 * t) + 9 * swing;
		rotateAt(j.head, -2 * swing, -15, -8 * swing + 4 * Math.sin(3 * t));
		path(j.body, ['M-9 -14 Q-17 1 -12 12 C-9 28', x - 22, y, x - 11, y + 6,
			'Q', x, y + 13, x + 11, y + 6, 'C', x + 22, y, 9, 28, 12, 12, 'Q17 1 9 -14Z']);
		path(j.hind, ['M', x - 8, y, 'q-4 10', -3 + flick * .36, 23 + 2 * Math.cos(t * 5),
			'M', x + 8, y, 'q4 10', 3 + flick * .4, 23 - 2 * Math.cos(t * 5)]);
		path(j.arms, ['M-11 1 Q-18 11', -16 + 3 * swing, 26 + 2 * Math.sin(4 * t),
			'M11 1 Q18 11', 16 + 4 * swing, 26 - 2 * Math.sin(4 * t)]);
		path(j.tail, ['M', x, y, 'C', x + 18, y + 15, x + 18 + flick, y + 42, x + 33 + flick, y + 25]);
		j.head.querySelector('g').setAttribute('transform', 'scale(1 ' + (1 - .91 * Math.pow(Math.max(0, -Math.cos(t * 2.9)), 55)) + ')');
	}

	/* 胴の半分だけが棚から垂れる。反対側を残し、目を開けてからよじ登る。 */
	function slip(l, headFirst) {
		if (!l || l.bottom || l.fixed || !l.el.matches('.mm-card__img,.mm-hero__img,.mm-gallery__main,.mm-links__btns a,.mm-photos img')) { return false; }
		var rect = l.el.getBoundingClientRect(), edge = [];
		var shelf = l.el.closest('.mm-shelf');
		var bounds = shelf && shelf.getBoundingClientRect();
		if (rect.width < 90 || rect.top < 75 || rect.top > vh() - 65) { return false; }
		if (rect.left > 42 && (!bounds || rect.left >= bounds.left - 1)) { edge.push(-1); }
		if (rect.right < vw() - 42 && (!bounds || rect.right <= bounds.right + 1)) { edge.push(1); }
		if (!edge.length) { return false; }
		var side = edge.length === 1 ? edge[0] : S.x < (rect.left + rect.right) / 2 ? -1 : 1;
		var rim = (side > 0 ? rect.right : rect.left) + window.pageXOffset;
		var start = rim - side * 32;
		if (Math.abs(start - S.x) > 155) { return false; }
		function flop() {
			stopIdle();
			S.busy = true;
			face(headFirst ? side : -side);
			pose('slip');
			var j = joints(), rump = inn.querySelector('.c-rump');
			var lids = inn.querySelector('.c-lids'), eyes = j.head.querySelector('g');
			var phase = headFirst ? 1 : -1;
			motion(5350, function (t) {
				var slide = ease((t - .13) / .28) * (1 - ease((t - .77) / .22));
				var droop = ease((t - .29) / .26) * (1 - ease((t - .74) / .17));
				var wobble = Math.sin(6 * tau * t) * droop;
				var f = headFirst ? droop : 0, h = headFirst ? 0 : droop;
				var a = -19 + 4 * h, z = -16 + 37 * h;
				var u = 15 - 2 * f, v = -15 + 34 * f;
				var wake = ease((t - .63) / .024);
				place(start + side * slide * 29, l.y);
				rotateAt(rump, a, z, -h * 55);
				path(j.body, ['M', a, z, 'C', a + 3 * (1 - h), -20, u - 3 * (1 - f), -20, u, v]);
				path(j.hind, ['M', a, z, 'q-9 2', -11 + h * wobble, 12 + h * 13,
					'M', a - 4, z, 'q-16 5', -20 + h * wobble, 11 + h * 10]);
				path(j.arms, ['M', u, v, 'q11 3', 31 - 27 * f, 12 + 21 * f + f * 3 * wobble,
					'M', u, v, 'q15 0', 27 - 13 * f, 9 + 19 * f - f * 2 * wobble]);
				path(j.tail, ['M', a - 9, z, 'q-28 1', -21 + 6 * Math.sin(3 * tau * t), 16 + 12 * h, 't', 11, 4]);
				rotateAt(j.head, u + 14 - f * 4, v - 1 + f * 10 - 4 * wake, 15 + 68 * f + phase * wobble * 4 - wake * 13);
				lids.setAttribute('opacity', 1 - wake);
				eyes.setAttribute('opacity', wake);
			}, function () { during('sit', 'is-tilt', 950); });
		}
		if (Math.abs(start - S.x) > 6) { walkTo(start, flop); } else { flop(); }
		return true;
	}

	function knead() {
		S.busy = true;
		stopIdle();
		pose('walk', 'is-kneading');
		var draw = sideView();
		motion(2520, function (t) {
			var weight = ease(t / .17) * (1 - ease((t - .84) / .16));
			var rhythm = Math.sin(3 * tau * t) * weight;
			draw({ low: .32 * weight, knead: rhythm, bow: .14 * weight, sway: 5 * rhythm, gaze: 10 * weight });
		}, settle);
	}


	function ledgeOf(el, bottom) {
		var r = el.getBoundingClientRect();
		if (r.width < 50 || r.height === 0) { return null; }
		var left = Math.max(0, r.left), right = Math.min(vw(), r.right);
		if (el.closest && el.matches('.mm-card__img')) {
			var rail = el.closest('.mm-shelf--scroll,.mm-flow');
			if (rail) {
				var limit = rail.getBoundingClientRect();
				left = Math.max(left, limit.left);
				right = Math.min(right, limit.right);
			}
		}
		if (right - left < 50) { return null; }
		// PCの猫ベッドは左右の縁ではなく、中央のクッションに着地する。
		if (el.classList.contains('mm-totop') && r.width >= 90) {
			if (!el.classList.contains('is-on')) { return null; }
			var center = (left + right) / 2 + window.pageXOffset;
			return { el: el, bottom: false, fixed: true, bed: true, y: r.top + sy() + 8, x0: center - 4, x1: center + 4 };
		}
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

	// 動いている写真の同じ一点を、着地する前から追いかける。
	var nextRide = 0;
	function board(to, placed) {
		if (!links || !to.ledge || !to.ledge.el.matches('.mm-card__img')) { return false; }
		var photo = to.ledge.el, rail = photo.closest('.mm-rail .mm-shelf--scroll');
		if (!rail) { return false; }
		var offset = to.x - photo.getBoundingClientRect().left - window.pageXOffset;
		var left, right, atEdge, detached = false, current = generation;
		function track() {
			var r = photo.getBoundingClientRect(), box = rail.getBoundingClientRect();
			left = Math.max(0, box.left) + window.pageXOffset;
			right = Math.min(vw(), box.right) + window.pageXOffset;
			var x = r.left + window.pageXOffset + offset;
			// 高速スワイプや並べ替えで写真が反対端に飛んでも、猫まで瞬間移動させない。
			if (Math.abs(x - to.x) > 80) { detached = true; }
			atEdge = x < left + 57 || x > right - 43 || detached;
			to.x = clamp(detached ? to.x : x, left + 32, right - 32);
			to.y = r.top + sy();
		}
		function exit() {
			S.riding = false;
			S.ledge = null;
			nextRide = Date.now() + rnd(30000, 52000);
			var section = rail.closest('section'), below = section.nextElementSibling;
			var landing = below && below.querySelector('h2') || document.querySelector('.mm-links__foot');
			var dest = landing && ledgeOf(landing, false);
			if (!dest || dest.y <= S.y + 35 || dest.y > sy() + vh() - 8) {
				dest = ledgeOf(section.querySelector('h2'), true);
			}
			if (!dest || dest.y < sy() + 56 || dest.y > sy() + vh() - 6) { follow(); return; }
			var away = S.x < (left + right) / 2 ? 1 : -1;
			var end = clamp(S.x + away * rnd(105, 168), dest.x0, dest.x1);
			var draw;
			// 先に耳がピクッと立ち、振り向いて後ろ足で踏み切る。
			pose('sit', 'is-startle');
			motion(420, function (t) {
				track();
				place(to.x, to.y);
				if (t < .33 || dir() === away) { return; }
				if (!draw) { pose('walk'); draw = sideView(); }
				draw({ turn: (t - .33) / .67 });
			}, function () {
				hop({ x: end, y: dest.y, launch: to }, function () {
					S.ledge = dest;
					face(-away);
					during('sit', 'is-curious', 1050);
				});
			});
		}
		function ride() {
			S.ledge = to.ledge;
			S.riding = true;
			face(-1);
			pose('sit', 'is-stare');
			var lastMove = performance.now(), prev = to.x;
			function frame(now) {
				if (generation !== current) { return; }
				track();
				place(to.x, to.y);
				if (Math.abs(to.x - prev) > 1) { lastMove = now; prev = to.x; }
				if (!inView()) {
					S.riding = false;
					S.ledge = null;
					finishAction();
					return;
				}
				if (atEdge || !S.riding || now - lastMove > 3600) { exit(); return; }
				requestAnimationFrame(frame);
			}
			requestAnimationFrame(frame);
		}
		to.track = track;
		if (placed) { landHere(to, ride); } else { hop(to, ride); }
		return true;
	}

	// 左端まで数秒の位置にある一枚を選ぶ。食後の砂かけは先に済ませる。
	function catchRide() {
		var best, cost = Infinity;
		document.querySelectorAll('.mm-rail .mm-shelf--scroll').forEach(function (rail) {
			var box = rail.getBoundingClientRect();
			if (box.top < 120 || box.top > vh() - 28 || rail.closest('section').querySelector('.mm-rail-toggle.is-paused')) { return; }
			var target = box.left + Math.min(box.width * .52, 207);
			rail.querySelectorAll('.mm-card__img').forEach(function (photo) {
				var l = ledgeOf(photo, false);
				if (!l) { return; }
				var x = clamp(target + window.pageXOffset, l.x0, l.x1);
				if (x - window.pageXOffset < box.left + 122) { return; }
				var score = Math.abs(l.y - S.y) + Math.abs(x - window.pageXOffset - target);
				if (score < cost) { cost = score; best = { ledge: l, x: x, y: l.y }; }
			});
		});
		return best && board(best);
	}

	/* 頂点の高さから重力一定の放物線を作る。前足を出してから腰が追いつく。 */
	function hop(to, cb, mid) {
		if (S.ledge && S.ledge.bed) { S.ledge = null; }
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
		motion(to.launch ? 145 : 210, function (t) {
			if (to.launch) {
				to.launch.track();
				x = to.launch.x;
				place(x, y);
			}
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
				if (to.track) { to.track(); }
				var height = t * (to.y - y - (up + down) * (up + down) * (1 - t));
				place(mix(x, to.x, t), y + height - toeOffset(angle, reach) * turn);
				if (mid && t >= .5) { mid(); mid = null; }
			}, function () {
				pose('walk', 'is-land');
				motion(260, function (t) {
					var settle = 1 - ease(t / .43);
					var angle = dive * .32 * settle, reach = .38 * settle;
					if (to.track) { to.track(); }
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
			steps.push({ x: clamp(halfway + rnd(-22, 22), m.x0, m.x1), y: m.y, ledge: m });
		}
		steps.push({ x: t.x, y: t.y, ledge: t.ledge });
		(function next() {
			var s = steps.shift();
			if (!steps.length && board(s)) { return; }
			hop(s, function () {
				if (steps.length) { S.timer = setTimeout(next, 140); return; }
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
		showBuddy(false);
		var x = recentMouse() ? clamp(S.mouse.x + rnd(-120, 120), 40, vw() - 40) : rnd(vw() * 0.15, vw() * 0.85);
		pk.style.left = x + 'px';
		pk.classList.add('is-up');
		setTimeout(function () {
			pk.classList.remove('is-up');
			setTimeout(function () {
				place(x, sy() + vh() + 50);
				showBuddy(true);
				follow();
			}, 380);
		}, 1900);
	}

	/* その場での過ごし方 */
	function idle() {
		stopIdle();
		S.timer = setTimeout(act, links ? rnd(550, 1350) : rnd(1600, 3800));
	}
	/* 頬から顎を二度こすり、そのまま肩、脇腹の順に沿わせて通り抜ける。 */
	function nuzzle(letter) {
		S.busy = true;
		stopIdle();
		pose('walk', 'is-rub');
		var draw = sideView(), from = S.x, direction = dir();
		var scale = inn.querySelector('svg').getBoundingClientRect().height / 72;
		var space = direction > 0 ? vw() - 34 - from : from - 34;
		if (S.ledge && S.ledge.fixed) { space = 0; }
		var step = clamp(space / scale, 0, letter ? 53 : 29);
		var level = letter ? clamp((letter.rect.bottom - letter.rect.top) / scale * .52, 16, 36) : 33;
		var eye = inn.querySelector('.c-smile');
		motion(letter ? 3440 : 2900, function (t) {
			var lean = ease(t / .19) * (1 - ease((t - .61) / .26));
			var cheek = ease((t - .15) / .14) * (1 - ease((t - .3) / .12)) +
				ease((t - .39) / .16) * (1 - ease((t - .56) / .19));
			var shoulder = ease((t - .49) / .2) * (1 - ease((t - .71) / .18));
			var flank = ease((t - .65) / .15) * (1 - ease((t - .82) / .18));
			var slide = ease((t - .43) / .56);
			place(from + direction * step * slide, S.y);
			eye.setAttribute('opacity', lean);
			draw({ rub: { t: t, lean: lean, cheek: cheek, shoulder: shoulder, flank: flank,
				step: step, slide: slide, level: level }, gaze: 14 * lean - 54 * cheek - 15 * shoulder });
			if (letter) {
				var push = .8 * cheek + .54 * shoulder + .35 * flank;
				letter.glyph.style.transform = 'translate(' + direction * push * 4 + 'px,' +
					(-3 * cheek) + 'px) rotate(' + direction * (push * 16 + 6 * slide) + 'deg)';
			}
		}, finishAction);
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
	/* 前足をなめて耳から頬へ。背中をなめる時は肩を残して首を返す。 */
	function groom(back, distracted) {
		stopIdle();
		S.busy = true;
		pose('wash', back ? 'is-lick' : 'is-groom');
		var head = inn.querySelector('.c-head'), tongue = inn.querySelector('.c-tongue');
		var neck = inn.querySelector('.c-neck'), arm = inn.querySelector('.c-wrist'), paw = inn.querySelector('.c-pad');
		var profile = inn.querySelector('.c-side'), front = inn.querySelector('.c-front');
		var count = back ? 5 : 2, duration = back ? 4550 : 5900;
		// 洗っている時刻だけ止め、首と視線を先に動かす。戻ったら同じ位置から再開。
		var pause = distracted ? rnd(1750, 2680) : 0, at = duration * (back ? .418 : .22);
		var eye = inn.querySelector('.c-eye'), lid = inn.querySelector('.c-lid');
		motion(duration + pause, function (t) {
			var time = t * (duration + pause), elapsed = clamp(time - at, 0, pause);
			var look = ease(elapsed / 190) * ease((pause - elapsed) / 390);
			var blink = 1 - .96 * ease((elapsed - 1220) / 70) * ease((1380 - elapsed) / 80);
			var progress = (time - elapsed) / duration;
			var u = back ? progress : progress * 2 % 1;
			var lean = ease(u / .19) * (1 - ease((u - .83) / .17));
			var cycle = clamp((u - .17) / (back ? .62 : .3), 0, 1) * count;
			var dip = .5 - .5 * Math.cos(tau * cycle);
			var lick = Math.pow(dip, 1.6);
			var wash = back ? 0 : ease((u - .45) / .12) * (1 - ease((u - .78) / .11));
			var rub = wash * (.5 + .5 * Math.cos(tau * (u - .57) / .155));
			var turn = back ? ease((lean - .12) / .65) : 0;
			var x = 48 + (back ? -16 : 6) * lean - (back ? 1.5 : 0) * dip - 4 * wash;
			var y = 18 + (back ? 8 : 6) * lean + 3 * dip - 4 * rub;
			var a = back ? -lean * 23 - dip * 8 : 20 * lean + 9 * dip - 24 * rub;
			x = mix(x, back ? 33 : 51, look);
			y = mix(y, 15.5, look);
			a = mix(a, (back ? 1 : -1) * (15 + 7 * ease((elapsed - 610) / 230)), look);
			eye.setAttribute('opacity', look);
			eye.setAttribute('ry', 2.7 * blink);
			lid.setAttribute('opacity', 1 - look * blink);
			path(neck, ['M36 43 Q41 32', x, y]);
			rotateAt(head, x, y, a);
			profile.setAttribute('transform', 'scale(' + (turn > .5 ? -1 : 1) + ' 1)');
			var facing = ease(Math.abs(turn * 2 - 1));
			profile.setAttribute('opacity', facing);
			front.setAttribute('opacity', 1 - facing);
			tongue.setAttribute('opacity', lick);
			path(tongue, ['M12 6 q2 3', back ? 1 : -2, 2 + 5 * lick]);
			var reach = back ? 0 : lean;
			var px = 48.5 + 10 * reach + 4 * wash - 6 * rub, py = 80 - 39 * reach - 9 * wash - 20 * rub;
			var ex = 46 + 17 * reach - 2 * rub, ey = 63 - 13 * reach - 13 * wash - 12 * rub;
			path(arm, ['M45 46 Q', ex - 2, ey + 4, ex, ey, 'Q', ex + 1, (ey + py) / 2, px, py]);
			rotateAt(paw, px, py, -28 * reach + 80 * rub);
		}, settle);
	}
	function loaf() {
		during('loaf', '', rnd(5200, 8100));
	}
	function settle() {
		var rest = Math.random();
		if (inView() && rest < .42) { loaf(); }
		else if (inView() && rest > .85) { curlUp(); }
		else { finishAction(); }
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
			if (distance > 140 || (best && distance >= best.distance)) { return; }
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

	/* 今の足場と近くの棚から、立ち上がると届く高さにある文字を探す。 */
	var nextReach = 0;
	function highTouch(l) {
		var scale = (window.matchMedia && window.matchMedia('(max-width:760px)').matches ? 36 : 44) / 84;
		var y = sy(), shelves = ledges().filter(function (s) {
			return !s.fixed && s.y > y + 84 && s.y < y + vh() - 10 &&
				Math.abs(s.y - S.y) < 330 && !s.el.closest('.mm-flow,.mm-rail .mm-shelf--scroll');
		});
		if (l && !l.fixed && !l.el.closest('.mm-flow')) { shelves.unshift(l); }
		if (!shelves.length) { return false; }
		var range = document.createRange(), best = null, cost = Infinity;
		document.querySelectorAll(WORDS + ',.mm-head .mm-more,.mm-crumb,.mm-links__btns a').forEach(function (el) {
			var box = el.getBoundingClientRect();
			if (!box.width || box.right < 0 || box.left > vw() || box.top < 64 || box.bottom > vh() ||
				Math.abs(box.bottom + y - S.y) > 390 || getComputedStyle(el).visibility !== 'visible') { return; }
			var nearby = shelves.filter(function (s) {
				return s.y - y >= box.top + 57 * scale && s.y - y <= box.bottom + 114 * scale &&
					s.x1 + 26 >= box.left && s.x0 - 26 <= box.right;
			});
			if (!nearby.length) { return; }
			Array.prototype.forEach.call(el.childNodes, function (node) {
				if (node.nodeType !== 3 || !node.textContent.trim()) { return; }
				range.selectNodeContents(node);
				Array.prototype.forEach.call(range.getClientRects(), function (r) {
					if (r.width < 5 || r.bottom > box.bottom + 1 || r.top < box.top - 1) { return; }
					var py = r.top + r.height * .58;
					nearby.forEach(function (s) {
						var height = (s.y - y - py) / scale;
						if (height < 58 || height > 114) { return; }
						[1, -1].forEach(function (d) {
							var dx = 39 * scale * d;
							var px = clamp(S.x + dx, r.left + 3, r.right - 3);
							var x = clamp(px - dx, s.x0, s.x1);
							px = x + dx;
							if (px < r.left || px > r.right || px < 12 || px > vw() - 12) { return; }
							var score = Math.abs(x - S.x) + Math.abs(s.y - S.y) + (s === l ? 0 : 60) + Math.abs(height - 97) * .5;
							if (score >= cost || score > 480) { return; }
							var hit = document.elementFromPoint(px, py);
							if (!hit || !el.contains(hit)) { return; }
							cost = score;
							best = { x: x, y: s.y, dir: d, reach: 39, height: height, shelf: s, text: el, px: px };
						});
					});
				});
			});
		});
		if (!best) { return false; }
		function stand() {
			S.ledge = best.shelf;
			var hit = document.elementFromPoint(best.px, S.y - sy() - best.height * scale);
			if (!inView() || !hit || (!best.text.contains(hit) && hit !== grip)) { finishAction(); return; }
			reachUp(best);
		}
		stopIdle();
		if (best.shelf !== l || Math.abs(best.x - S.x) > 108) { hop(best, stand); }
		else if (Math.abs(best.x - S.x) > 2) { walkTo(best.x, stand); }
		else { stand(); }
		return true;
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
			var extra = ease((t - .38) / .10) * (1 - ease((t - .49) / .09)) +
				ease((t - .57) / .09) * (1 - ease((t - .68) / .09));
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
		if (board(dest)) { return true; }
		hop(dest, function () {
			S.ledge = dest.ledge;
			face(-dir());
			during('sit', 'is-stare', 1300);
		});
		return true;
	}

	function pawAt(target, onTap, done) {
		if (target.height > 57) { reachUp(target); return; }
		face(target.dir);
		S.busy = true;
		pose('sit', 'is-curious');
		var arm = inn.querySelector('.c-arm'), original = arm.innerHTML;
		arm.innerHTML = '<path ' + K + '"5.3"/><ellipse rx="4.3" ry="3.3"/>';
		var path = arm.querySelector('path'), paw = arm.querySelector('ellipse');
		motion(target.strong ? 1350 : 2100, function (t) {
			if (target.strong) { t *= .66; }
			var lift = ease(t / .24) * (1 - ease((t - .78) / .22));
			var tap = Math.max(0, 1 - Math.abs(t - .36) / .12, 1 - Math.abs(t - .66) / .12);
			var x = mix(48, 35 + target.reach - 7 * (1 - tap), lift);
			var y = mix(80, 84 - target.height - 12 * (1 - ease(tap)), lift);
			if (target.strong) {
				var wind = ease((t - .41) / .14) * (1 - ease((t - .57) / .09));
				x -= 17 * wind; y -= 15 * wind;
			}
			path.setAttribute('d', ['M45 46 Q', 46 + 8 * lift, 64 - 6 * lift, x, y].join(' '));
			paw.setAttribute('cx', x);
			paw.setAttribute('cy', y);
			if (onTap) { onTap(t); }
		}, function () {
			arm.innerHTML = original;
			if (done) { done(); } else { finishAction(); }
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
	function dashTo(x, done, quick) {
		stopIdle();
		S.busy = true;
		var from = S.x, distance = Math.abs(x - from);
		face(x >= from ? 1 : -1);
		pose('walk', 'is-run');
		var draw = sideView(), cycle = runStride * inn.querySelector('svg').getBoundingClientRect().height / 72;
		var crouch = quick ? .36 : .64;
		motion(quick ? 55 : 180, function (t) {
			draw({ low: mix(quick ? .22 : 0, crouch, ease(t)), sway: 5 * t });
		}, function () {
			motion(100 + distance / cycle * 265, function (t) {
				/* 出だしと止まる直前だけ減速し、足運びは実際の移動量から求める。 */
				var travel = (t < .12 ? t * t / .24 : t > .8 ? .84 - (1 - t) * (1 - t) / .4 : t - .06) / .84;
				draw({ run: travel * distance / cycle, low: crouch * (1 - ease(t / .16)) + .45 * ease((t - .85) / .15) });
				place(mix(from, x, travel), S.y);
			}, function () {
				motion(160, function (t) { draw({ low: .45 * (1 - ease(t)) }); }, function () {
					if (done) { done(); } else { during('sit', 'is-stare', 1700); }
				});
			});
		});
	}

	/* 散歩の途中で急に走る。短い足場や、行き先が決まっている歩行はそのまま。 */
	var nextRush = 0;
	function walkThenRun(l) {
		if (!l || l.fixed || S.x < l.x0 || S.x > l.x1) { return false; }
		var left = S.x - l.x0, right = l.x1 - S.x;
		if (Math.max(left, right) < 103) { return false; }
		var d = left >= 103 && right >= 103 ? (Math.random() < .5 ? -1 : 1) : (left > right ? -1 : 1);
		var room = d > 0 ? right : left;
		var steps = rnd(22, Math.min(61, room - 75));
		var end = S.x + d * rnd(steps + 74, Math.min(room, steps + 248));
		var quick = Math.random() < .62;
		nextRush = Date.now() + rnd(11500, 25500);
		walkTo(S.x + d * steps, function () {
			var now = ledgeOf(l.el, l.bottom);
			if (!now || !inView() || Math.abs(now.y - S.y) > 5 || end < now.x0 || end > now.x1) {
				finishAction();
				return;
			}
			dashTo(end, function () {
				var r = Math.random();
				if (r < .32) { face(-d); during('sit', 'is-stare', rnd(970, 1850)); }
				else if (r < .54) { during('walk', 'is-sniff', 1650); }
				else { finishAction(); }
			}, quick);
		});
		return true;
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

	/* 小走りでしっぽの先を狙う。円周上の肩と腰を別々に投影し、内側の足は小さく踏む。 */
	function chaseTail() { circle(false); }
	function curlUp() { circle(true); }
	function circle(nesting) {
		S.busy = true;
		stopIdle();
		pose('chase');
		var tail = inn.querySelector('.c-tail'), body = inn.querySelector('.c-body');
		var head = inn.querySelector('.c-head'), faceSide = inn.querySelector('.c-side');
		var frontFace = inn.querySelector('.c-front'), legs = inn.querySelectorAll('.c-leg');
		var throat = inn.querySelector('.c-neck'), hip = inn.querySelector('.c-haunch'), chest = inn.querySelector('.c-chest');
		function point(a, radius, height) {
			return [71 + radius * Math.sin(a), 68 - radius * .24 * Math.cos(a) - height];
		}
		motion(nesting ? 3240 : 3390, function (t) {
			var spin = clamp((t - .07) / (nesting ? .70 : .84), 0, 1);
			var turn = (spin - Math.sin(tau * spin) * .56 / tau) * tau * (nesting ? 1 : 2);
			var tuck = nesting ? ease((t - .72) / .28) : 0;
			var stride = turn * 4, bounce = Math.cos(stride * 2);
			var bend = ease(t / .19) * (1 - ease((t - .84) / .16));
			var arc = .71 + .24 * bend, radius = 32 - 5 * bend - 6 * tuck;
			var a = turn - arc, c = turn + arc, h = c + .54;
			var rear = point(a, radius, 30 + 2 * bounce), neck = point(c, radius, 29 - 2 * bounce);
			var middle = point(turn, radius + 8, 33);
			var nose = point(h, radius + 3, 41 - 3 * bend - bounce + 12 * Math.max(0, -Math.sin(h)));
			if (tuck) {
				// 先に腰が沈み、胸と顎が少し遅れて前足に乗る。
				rear[1] = mix(rear[1], 61, tuck);
				middle[1] = mix(middle[1], 57, tuck);
				neck[1] = mix(neck[1], 64, tuck * tuck);
				nose[1] = mix(nose[1], 57, tuck * tuck);
			}
			var dx = Math.cos(turn), dirX = Math.cos(h);
			var flick = 5 * Math.sin(4 * tau * t) + 9 * (1 + Math.cos(turn));
			var fall = nesting ? 12 + 42 * ease((t - .52) / .44) : 0;
			path(tail, ['M', rear, 'C', point(a - .7, radius + 9, 38 - fall * .55), point(a - 1.5, radius + 9, 66 + flick - fall),
				point(a - 2.2, radius, 52 + flick - fall), 'Q', point(a - 2.55, radius, 43 - fall * .8), point(a - 2.66, radius - 3, 49 - fall * .85)]);
			// 背中の丸みと、お腹から後ろ腿へつながるくびれ。
			path(body, ['M', rear[0] - 14 * dx, rear[1] + 3,
				'C', rear[0] - 17 * dx, rear[1] - 18, rear[0], rear[1] - 19, middle[0], middle[1] - 13,
				'Q', neck[0], neck[1] - 15, nose[0], nose[1] - 7,
				'L', nose[0] + 4 * dirX, nose[1] + 6, 'Q', neck[0] + 9 * dx, neck[1] + 14, neck[0], neck[1] + 13,
				'Q', middle[0], middle[1] + 10, rear[0] + 8 * dx, rear[1] + 13, 'Q', rear[0] - 12 * dx, rear[1] + 19, rear[0] - 14 * dx, rear[1] + 3, 'Z']);
			path(throat, ['M', neck, 'L', nose]);
			rotateAt(hip, rear[0], rear[1], 0);
			rotateAt(chest, neck[0], neck[1], 0);
			for (var i = 0; i < 4; i++) {
				var front = i % 2, inside = i < 2, at = front ? c : a;
				var p = (turn * 4 / tau + (inside ? .5 : 0) + (front ? .25 : 0)) % 1;
				var lift = Math.sin(Math.PI * clamp((p - .52) / .48, 0, 1));
				var ground = at + (.26 - p + ease((p - .52) / .48)) * tau / 4;
				var toe = point(ground, radius + (inside ? -7 : 7), 3 + 11 * lift);
				var joint = front ? neck : rear;
				toe[0] = mix(toe[0], joint[0], tuck);
				toe[1] = mix(toe[1], 74, tuck);
				var legPath = leg(joint[0], joint[1], { x: toe[0], y: toe[1], fold: lift }, front, Math.cos(at));
				legs[i].setAttribute('d', legPath);
			}
			rotateAt(head, nose[0], nose[1], 9 * dirX);
			faceSide.setAttribute('transform', 'scale(' + (dirX < 0 ? -1 : 1) + ' 1)');
			var profile = ease((Math.abs(dirX) - .12) / .44) * (1 - tuck);
			faceSide.setAttribute('opacity', profile);
			frontFace.setAttribute('opacity', 1 - profile);
			frontFace.querySelector('g').setAttribute('opacity', Math.sin(h) > 0 ? 1 - tuck : 0);
		}, function () {
			if (!nesting || !inView()) { finishAction(); return; }
			S.busy = false;
			pose('curl');
			S.naps.push(setTimeout(stretch, links && play.rounds ? rnd(9500, 14500) : rnd(6700, 10200)));
		});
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
	function letterCenter(letter) {
		return letter.rect.left + letter.rect.width / 2;
	}
	// 左を向いて進める範囲で、右から左に並んだ隣り合う字だけを拾う。
	function diggingRow(row) {
		var best = [], group = [];
		for (var i = 0; i < row.length; i++) {
			var x = letterCenter(row[i]);
			if (x < 48 || x > vw() - 39) { continue; }
			if (group.length) {
				var gap = letterCenter(group[group.length - 1]) - x;
				if (gap <= 0 || gap > 24 || letterCenter(group[0]) - x > 58) { group = []; }
			}
			group.push(row[i]);
			if (group.length > best.length) { best = group; }
			if (group.length === 5) { break; }
		}
		return best;
	}

	/* links は未使用の文字だけを拾う。既に動いた字の中身、アイコン、リンクの子要素は読まない。 */
	function remainingLetters(el, side, count, start, product) {
		var chars = [], range = document.createRange();
		if (/[¥￥]|[0-9０-９]\s*円/.test(el.textContent)) { return null; }
		Array.prototype.forEach.call(el.childNodes, function (node) {
			if (node.nodeType !== 3 || !node.textContent) { return; }
			var text = node.textContent;
			if (!segmenter && /[\u0300-\u036f\u3099\u309a\ufe00-\ufe0f\ud800-\udfff]/.test(text)) { return; }
			var units = segmenter ? Array.from(segmenter.segment(text)) :
				Array.from(text, function (segment, index) { return { segment: segment, index: index }; });
			units.forEach(function (ch) {
				if (/^[A-Za-zＡ-Ｚａ-ｚぁ-ゖァ-ヺー一-鿿々]/.test(ch.segment)) {
					chars.push({ node: node, index: ch.index, glyphText: ch.segment });
				}
			});
		});
		if (side > 0) { chars.reverse(); }
		// 途中に穴のあいた行でも、同じ行に残る字を両端や中央から選び直す。
		var box = el.getBoundingClientRect(), row = [], best = [];
		function consider() {
			if (count === 5) { row = diggingRow(row); }
			if (row.length > best.length) { best = row; }
			row = [];
		}
		for (var i = 0; i < chars.length; i++) {
			var ch = chars[i];
			range.setStart(ch.node, ch.index);
			range.setEnd(ch.node, ch.index + ch.glyphText.length);
			var r = range.getBoundingClientRect();
			if (!r.width || r.left < 3 || r.right > vw() - 3 || r.bottom < 81 ||
				(product && (r.top < box.top - 1 || r.bottom > box.bottom + 1))) { continue; }
			if (row.length && Math.abs(row[0].rect.bottom - r.bottom) > 2) { consider(); }
			ch.rect = r;
			row.push(ch);
		}
		consider();
		if (best.length < (count === 5 ? 3 : count)) { return null; }
		var offset = Math.floor(Math.max(0, best.length - count) * (start || 0));
		return best.slice(offset, offset + count);
	}

	function wordEdge(el, side, count, start) {
		var product = el && el.matches(PRODUCT);
		if (!el || el.closest('button,form,[contenteditable],[aria-hidden="true"]') || (!product && el.closest('a'))) { return null; }
		var crumb = el.matches('.mm-crumb');
		if (links) { return remainingLetters(el, side, count, start, product); }
		if ((crumb || product) && el.querySelector('.mm-cat-letter')) { return null; }
		var node = crumb ? el.lastChild : el.childNodes.length === 1 ? el.firstChild : null;
		if (!node || node.nodeType !== 3) { return null; }

		var text = node.textContent;
		if (!text || text.length > (product ? 400 : 180) || /[¥￥]|[0-9０-９]\s*円/.test(text)) { return null; }
		if (el.matches('.mm-desc__body h3') &&
			/注意|警告|必ず|確認|対象年齢|サイズ|寸法|内容物|仕様|素材|材質|付属|別売|保証|送料|返品|発送|在庫|電池|誤飲|安全|禁止|危険|[0-9０-９]/.test(text)) { return null; }
		/* Segmenter のない端末では複数コード単位の字を含む行を見送る。 */
		if (!segmenter && /[\u0300-\u036f\u3099\u309a\ufe00-\ufe0f\ud800-\udfff]/.test(text)) { return null; }
		var chars = segmenter ? Array.from(segmenter.segment(text)) :
			Array.from(text, function (segment, index) { return { segment: segment, index: index }; });
		if (side > 0) { chars.reverse(); }
		var range = document.createRange(), letters = [];
		var rectBox = product ? el.getBoundingClientRect() : null;
		for (var i = 0; i < chars.length && letters.length < count; i++) {
			var ch = chars[i], glyph = ch.segment;
			if (/^[\s、。・「」『』（）()!?！？…]$/.test(glyph)) { continue; }
			if (!/^[A-Za-zＡ-Ｚａ-ｚぁ-ゖァ-ヺー一-鿿々]/.test(glyph)) {
				if (!letters.length && product) { continue; }
				break;
			}
			range.setStart(node, ch.index);
			range.setEnd(node, ch.index + glyph.length);
			var rect = range.getBoundingClientRect();
			if (product && (!rect.width || rect.bottom > rectBox.bottom + 1 ||
				rect.top < rectBox.top - 1 || rect.left < 4 || rect.right > vw() - 4)) {
				if (letters.length) { break; }
				continue;
			}
			if (!rect.width || (letters.length && Math.abs(letters[0].rect.bottom - rect.bottom) > 2)) { break; }
			letters.push({ node: node, index: ch.index, glyphText: glyph, rect: rect });
		}
		if (count === 5) {
			var group = diggingRow(letters);
			return group.length >= 3 ? group : null;
		}
		return letters.length === count ? letters : null;
	}
	/* 元の文字が幅を確保する。見た目だけを動かし、再読込までその場に残す。 */
	function splitWord(el, letters) {
		var ink = getComputedStyle(el).color, groups = new Map();
		letters.forEach(function (letter) {
			if (!groups.has(letter.node)) { groups.set(letter.node, []); }
			groups.get(letter.node).push(letter);
		});
		groups.forEach(function (group, node) { splitNode(node, group, ink); });
	}
	function splitNode(node, letters, ink) {
		var text = node.textContent;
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

	/* 文字の外側に走れる余白がある場合だけ、二発目で一字を飛ばす。 */
	function chaseLetter(el, letters, side) {
		var lane = S.ledge;
		if (!lane || lane.fixed || lane.el !== el || el.matches(PRODUCT) ||
			el.closest('a,.mm-flow,.mm-shelf--scroll') || /^(hidden|clip|auto|scroll)$/.test(getComputedStyle(el).overflowX)) { return false; }
		var room = side > 0 ? lane.x1 - S.x : S.x - lane.x0;
		if (room < 65) { return false; }
		var from = S.x, to = from + side * Math.min(room, rnd(105, 182));
		var origin = letters[0].rect.left + letters[0].rect.width / 2 + window.pageXOffset;
		var dx = to + side * 19 - origin;
		var ink = letters[0].glyph;
		function fly() {
			// 文字を目で追ってから体を返す。
			pose('sit', 'is-stare');
			motion(1050, function (t) {
				// 最初のひと跳ねのあと、小さく二度バウンドして止まる。
				var u = t < .58 ? t / .58 : t < .85 ? (t - .58) / .27 : (t - .85) / .15;
				var h = t < .58 ? 44 : t < .85 ? 14 : 4;
				var p = t * (1.55 - .55 * t);
				ink.style.transform = 'translate(' + mix(2 * side, dx, p) + 'px,' + (3 - 4 * h * u * (1 - u)) +
					'px) rotate(' + (side * (16 + 683 * p)) + 'deg)';
			}, function () { ink.style.transform = 'translate(' + dx + 'px,3px) rotate(' + (-21 * side) + 'deg)'; });
			S.timer = setTimeout(function () {
				var l = ledgeOf(el, true);
				if (!l || !inView() || Math.abs(l.y - lane.y) > 3 || to < l.x0 || to > l.x1) { finishAction(); return; }
				dashTo(to, function () {
					during('walk', 'is-sniff', 1680);
				});
			}, 160);
		}
		pawAt({ dir: -side, reach: 41, height: 22, strong: true }, function (t) {
			var first = ease((t - .33) / .13);
			ink.style.transform = 'translate(' + side * 2 * first + 'px,' + 3 * first + 'px) rotate(' + side * 16 * first + 'deg)';
			letters[1].glyph.style.transform = 'rotate(' + (-side * 19 * ease((t - .60) / .06)) + 'deg)';
		}, fly);
		return true;
	}

	/* 文字を警戒。鼻先が文字に重ならないよう一歩引き、背を丸めてから手を出す。 */
	function hissAtWord(side, done) {
		var from = S.x, y = S.y;
		var back = clamp(from + side * 11, 28, vw() - 28);
		face(-side);
		pose('sit', 'is-curious');
		S.timer = setTimeout(function () {
			pose('hiss', 'is-warning');
			motion(1230, function (t) {
				var recoil = ease(t / .16) * (1 - ease((t - .74) / .26));
				place(mix(from, back, recoil), y);
			}, function () {
				if (inView()) { done(); } else { finishAction(); }
			});
		}, 510);
	}

	function letterPlay(el, letters, side, kind, zoom, strong) {
		stopIdle();
		S.busy = true;
		splitWord(el, letters);
		face(kind === 'bury' ? -1 : -side);
		if (kind === 'rub') { nuzzle(letters[0]); return; }
		if (kind === 'bat') {
			if (strong && chaseLetter(el, letters, side)) { return; }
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
			}, function () {
				if (links) { play.fur = true; }
				finishAction();
			});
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
			}, function () {
				if (links) { play.meals++; }
				finishAction();
			});
			return;
		}
		// 左向き。山はお尻の下に残し、猫が次の字まで歩いてから一字ずつ右へかく。
		var scale = inn.querySelector('svg').getBoundingClientRect().height / 72;
		var centers = letters.map(letterCenter), base = centers[0], moundX = 17;
		var mound = document.createElement('span');
		mound.setAttribute('aria-hidden', 'true');
		mound.className = 'mm-cat-mound';
		mound.style.marginLeft = '0';
		S.mound = mound;
		letters[0].glyph.parentNode.appendChild(mound);
		var pile = [[0, 4, -18], [4, 4, 35], [-4, 3, -31], [2, -1, -12], [-2, -3, 24]];
		// 手前に少し出た二文字を、匂いを確かめてからもう一度寄せる。
		var loose = letters.length - 2;
		function stack(i, p, push) {
			var offset = i < loose ? pile[i][0] : mix(-(18 + 7 * (i - loose)) * scale / zoom, pile[i][0], push);
			var dx = (base - centers[i]) / zoom + moundX + offset;
			var dy = pile[i][1] * p - 4 * p * (1 - p) * (4 + dx * .115) - 16 * push * (1 - push);
			var angle = ((i % 2 ? -360 : 360) + pile[i][2]) * p;
			if (i >= loose) { angle += (i === loose ? -29 : 36) * (1 - push) * p; }
			letters[i].glyph.style.transform = 'translate(' + dx * p + 'px,' + dy + 'px) rotate(' + angle + 'deg)';
		}
		function checkPile() {
			var start = S.x, target = base + window.pageXOffset + moundX * zoom;
			var nose = target - 48 * scale, distance = nose - start;
			var approach = clamp(distance * 13, 280, 870);
			var sniffAt = 440 + approach, turnAt = sniffAt + 1360, rakeAt = turnAt + 490;
			var duration = rakeAt + 2 * 405 + 220;
			motion(duration, function (t) {
				var ms = t * duration;
				if (ms < 440) {
					draw({ turn: ms / 440 });
				} else if (ms < sniffAt) {
					face(1);
					var walk = ease((ms - 440) / approach);
					place(start + distance * walk, y);
					draw({ phase: distance * walk / (stride * scale), gaze: walk * 14 });
				} else if (ms < turnAt) {
					face(1);
					place(nose, y);
					// いったん鼻を下ろし、間をあけて短く二度クンクン。
					var time = ms - sniffAt;
					var lean = ease(time / 345) * (1 - ease((time - 940) / 330));
					var sniff = Math.sin(Math.PI * clamp((time - 325) / 250, 0, 1)) +
						Math.sin(Math.PI * clamp((time - 655) / 270, 0, 1));
					draw({ sniff: .80 * lean + .22 * sniff, low: .12 * lean,
						gaze: 14 * (1 - lean) * (1 - ease(time / 340)) + 8 * sniff, sway: 5 * Math.sin(tau * time / 1360) });
				} else if (ms < rakeAt) {
					face(1);
					var turn = (ms - turnAt) / 490;
					place(mix(nose, target - 37 * scale, ease(turn)), y);
					draw({ turn: turn });
				} else {
					face(-1);
					var kicks = clamp((ms - rakeAt) / 405, 0, 2), second = kicks >= 1;
					var phase = kicks - (second ? 1 : 0);
					var step = clamp((kicks - .60) / .40, 0, 1);
					place(target - (37 + 7 * ease(step)) * scale, y);
					draw({ rake: { far: second, phase: phase }, shuffle: { t: step, distance: 7 },
						low: .16 * Math.sin(Math.PI * phase), sway: 6 * Math.sin(Math.PI * phase) });
					for (var i = 0; i < 2; i++) {
						stack(loose + i, 1, ease((kicks - i - .32) / .48));
					}
				}
			}, function () {
				if (links) { afterDigging(); } else { finishAction(); }
			});
		}
		var beat = links ? 640 : 555, lead = links ? 1720 : 1410;
		var duration = lead + beat * letters.length + 220;
		motion(duration, function (t) {
			var ms = t * duration, dig = clamp((ms - lead) / beat, 0, letters.length);
			var index = Math.min(Math.floor(dig), letters.length - 1), phase = dig - index;
			var squat = ease(ms / 490) * (1 - ease((ms - lead * .51) / 370));
			// 横姿の中心は71、蹴り出す足先は52。左右反転した足先を字の中心に合わせる。
			var stop = centers[index] + window.pageXOffset - 19 * scale;
			var walking = ms < lead;
			var step = walking ? clamp((ms - lead * .65) / (lead * .35), 0, 1) : clamp((phase - .60) / .40, 0, 1);
			var distance = walking ? from - stop : centers[index] - centers[Math.min(index + 1, centers.length - 1)];
			place((walking ? from : stop) - distance * ease(step), y);
			var weight = Math.sin(Math.PI * clamp((phase - .10) / .53, 0, 1));
			draw({ low: .89 * squat + .13 * weight, sway: 4 * weight,
				rake: { far: index % 2 === 1, phase: phase },
				shuffle: { t: step, distance: distance / scale } });
			mound.style.transform = 'translateX(calc(-50% + ' + moundX + 'px)) scale(' + ease((ms - lead * .34) / 325) + ')';
			mound.style.opacity = 1 - ease((dig - letters.length + 1.05) / .92);
			for (var i = 0; i < letters.length; i++) {
				var p = clamp((dig - i - .32) / .64, 0, 1);
				if (!p) { break; }
				stack(i, p, 0);
			}
		}, function () {
			mound.remove();
			S.mound = null;
			checkPile();
		});
	}

	/* リンクスでは実際に飲み込んだ分だけを数える。初回は二口、その後は二〜三口。 */
	var play = { turns: 0, meals: 0, full: 2, rounds: 0, last: null, lastKind: '', fur: false };
	function linksAction(roll) {
		if (!play.turns) { return 'bat'; }
		if (play.meals >= play.full) { return 'bury'; }
		if (!play.fur && play.meals && roll < .64) { return 'hairball'; }
		if (!play.fur && play.rounds && !play.meals && roll < .23) { return 'hairball'; }
		if (!play.rounds || play.lastKind === 'bat' || roll < .69) { return 'eat'; }
		return 'bat';
	}
	function afterDigging() {
		play.meals = 0;
		play.fur = false;
		play.full = Math.random() < .55 ? 2 : 3;
		play.rounds++;
		var lane = S.ledge && ledgeOf(S.ledge.el, true);
		if (!inView()) { finishAction(); return; }
		function rest() {
			if (!inView()) { finishAction(); return; }
			// 複数行の上段で遊んだら、下段の足場までひと跳びしてから丸くなる。
			if (lane && Math.abs(lane.y - S.y) > 6) {
				hop({ x: clamp(S.x, lane.x0, lane.x1), y: lane.y, ledge: lane }, curlUp);
			} else { curlUp(); }
		}
		if (!lane || lane.x1 - lane.x0 < 80) { rest(); return; }
		var end = S.x > (lane.x0 + lane.x1) / 2 ? lane.x0 : lane.x1;
		var dest = clamp(end, S.x - 245, S.x + 245);
		dashTo(dest, function () {
			if (!inView()) { finishAction(); return; }
			var current = ledgeOf(lane.el, true);
			if (!current || Math.abs(current.y - lane.y) > 6) { finishAction(); return; }
			// 一度走り抜け、反対向きにもうひとっ走りしてから寝床を決める。
			if (Math.random() < .32) { rest(); }
			else { dashTo(mix(dest, (current.x0 + current.x1) / 2, rnd(.58, .96)), rest); }
		});
	}

	function visitWord(atTop, fallback) {
		var words = document.querySelectorAll(atTop ? '.mm-item .mm-crumb,.mm-item h1.mm-buy__name' : WORDS), best = null;
		var bar = document.querySelector('.mm-buybar.is-on');
		var bottom = bar ? Math.min(vh(), bar.getBoundingClientRect().top) : vh();
		var side = 1, score = Infinity, roll = Math.random();
		/* お腹が空くまでは手で遊ぶ。食べた直後は続けて食べない。 */
		var hungry = Date.now() >= S.nextMeal;
		var kind = roll < .38 && hungry ? 'eat' : roll < .82 ? 'bat' : roll < .93 ? 'bury' : 'hairball';
		if (atTop) { kind = 'bat'; }
		if (links) { kind = fallback || linksAction(roll); }
		var opening = links && !play.turns;
		if (!opening && !fallback && kind === 'bat' && Math.random() < .24) { kind = 'rub'; }
		var start = links && !opening && kind !== 'bury' ? Math.random() * .88 : 0;
		var count = kind === 'bat' ? 2 : kind === 'bury' ? 5 : 1;
		var small = vw() <= 760;
		var reach = kind === 'bury' ? 2 : kind === 'bat' ? 41 * (small ? 36 : 44) / 84 : (small ? 23 : 27);
		words.forEach(function (el) {
			var rect = el.getBoundingClientRect();
			var product = el.matches(PRODUCT);
			if (rect.right < 0 || rect.left > vw() || rect.top < (links ? 52 : small ? 135 : 110) || rect.bottom > bottom - 20 || !rect.width || getComputedStyle(el).visibility !== 'visible') { return; }
			/* 商品説明を読んでいるときは近くの日本語見出しを優先する。 */
			var priority = links && el.matches('.mm-links h2,.mm-links__sub,.mm-links__lead') ? 480 :
				product ? (links ? -60 : 180) : el.matches('.mm-desc > h2,.mm-desc__body h3,.mm-kw__label') ? 260 :
				el.matches('.mm-en') ? -140 : 0;
			(kind === 'bury' || (atTop && !product) ? [1] : [1, -1]).forEach(function (d) {
				var letters = wordEdge(el, d, count, start);
				if (!letters) { return; }
				var r = letters[0].rect, x = r.left + r.width / 2 + d * reach;
				var distance = Math.abs(S.x - x) * .45 + Math.abs(S.y - sy() - r.bottom) - priority;
				if (links) {
					// 同じ端に居続けず、反対側や別の見出しにも遊びに行く。
					if (play.last === el) { distance += 640; }
					if (opening && !product && (d > 0 ? rect.right - x : x - rect.left) >= 100) { distance -= 330; }
					distance += rnd(0, 86);
				}
				/* 折返しで行の反対側や隣のリンクに重なる場合は使わない。 */
				var hit = document.elementFromPoint(x, r.bottom - 12);
				var link = hit && hit.closest('a,button,input,select,textarea,[role="button"]');
				if (link && (!product || link !== el.closest('a'))) { return; }
				if (product) {
					var visible = document.elementFromPoint(r.left + r.width / 2, r.bottom - 5);
					if (!visible || !el.contains(visible)) { return; }
					// links の商品名へは、今いる棚から前足が届く時だけ。
					if (links && (Math.abs(S.y - sy() - r.bottom) > 42 || Math.abs(x - S.x) > 76)) { return; }
				}
				var margin = links || product || kind === 'bury' ? 34 : 58;
				if (x < margin || x > vw() - margin || distance >= score) { return; }
				score = distance;
				side = d;
				best = { el: el, x: x, y: r.bottom + sy() };
			});
		});
		if (!best) {
			// 横一列に字が足りない時も、次の棚へ移るまで残りの一字で遊べる。
			if (links && !fallback && (kind === 'bury' || kind === 'bat')) {
				return visitWord(false, play.meals >= play.full && !play.fur ? 'hairball' : 'eat');
			}
			return false;
		}
		if (atTop) {
			var home = markPos(top);
			place(home.x, home.y);
			S.mode = 'out';
			top.classList.add('is-away');
			showBuddy(true);
		}
		hop(best, function () {
			S.ledge = ledgeOf(best.el, true);
			var letters = wordEdge(best.el, side, count, start);
			if (!letters || !inView()) { finishAction(); return; }
			var r = letters[0].rect, x = r.left + r.width / 2 + side * reach;
			var tolerance = links && !best.el.matches(PRODUCT) ? 12 : 4;
			function playHere(warned) {
				// 威嚇の間の折り返しや横スクロールを確認。スクロールバー程度のずれは足元で補正。
				var current = warned ? wordEdge(best.el, side, count, start) : letters;
				if (!current || !inView() || current[0].node !== letters[0].node ||
					Math.abs(current[0].rect.left - r.left) > tolerance ||
					Math.abs(current[0].rect.bottom - r.bottom) > 4) { finishAction(); return; }
				if (links) {
					place(current[0].rect.left + current[0].rect.width / 2 + side * reach, current[0].rect.bottom + sy());
					play.turns++;
					play.last = best.el;
					play.lastKind = kind;
				}
				nextWord = Date.now() + (links ? rnd(1900, 3500) : atTop ? rnd(5500, 9500) : rnd(17000, 31000));
				letterPlay(best.el, current, side, kind, 1, !atTop && kind === 'bat' && (opening || Math.random() < .48));
			}
			if (Math.abs(x - S.x) > tolerance || Math.abs(r.bottom + sy() - S.y) > 4) { finishAction(); return; }
			if (kind === 'bat' && (opening || Math.random() < .46)) {
				hissAtWord(side, function () { playHere(true); });
			} else { playHere(false); }
		});
		return true;
	}

	function act() {
		if (S.busy || S.mode !== 'out') { return; }
		if (hand) { idle(); return; }
		if (S.station && station() === S.station) { stationAct(S.station); return; }
		resync();
		var r = Math.random();
		var l = S.ledge && ledgeOf(S.ledge.el, S.ledge.bottom);
		if (!inView()) { check(); idle(); return; }
		if (links && play.turns && play.meals < play.full && Date.now() >= nextRide) {
			nextRide = Date.now() + 6500;
			if (catchRide()) { return; }
		}
		// 満腹時は砂かけを優先。背伸びが続かないよう、成功後は少し間を空ける。
		if ((!links || (play.turns && play.meals < play.full)) && Date.now() >= nextReach &&
			Math.random() < (links ? .32 : .44)) {
			nextReach = Date.now() + 3800;
			if (highTouch(l)) { nextReach = Date.now() + rnd(14000, 24000); return; }
		}
		if (Date.now() >= nextRush && (!links || (play.rounds && play.meals < play.full)) &&
			Math.random() < .24 && walkThenRun(l)) { return; }
		// 左端を触ると足が棚の外に来るので、リンクスでは次の文字を先に探す。
		if (links && Date.now() >= nextWord && (!play.rounds || play.meals >= play.full || Math.random() < .83) && visitWord()) { return; }
		if (S.ledge && (!l || S.x < l.x0 - 26 || S.x > l.x1 + 26)) { follow(); return; }
		if (!links && Date.now() >= nextWord && Math.random() < (item ? .42 : .26) && visitWord()) { return; }
		if (l && l.bed && r < .15) { curlUp(); return; }
		if (Date.now() >= nextSlip && Math.random() < (links ? .32 : .12) && slip(l, Math.random() < .5)) {
			nextSlip = Date.now() + rnd(21000, 38000);
			return;
		}
		if (r < .055 && !l) { knead(); return; }
		if (r < .055 && peekBetween(l)) { return; }
		if (r < .15 && crossShelf(l)) { return; }
		if (r >= .15 && r < .19 && pounceOnLedge(l, null)) { return; }
		if (r >= .15 && r < .25 && dash(l)) { return; }
		if (r >= .25 && r < .46 && l && investigate(l)) { return; }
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
		if (r < .72) { groom(Math.random() < .54, Math.random() < .46); return; }
		if (r < .75) { during('walk', 'is-sniff', 2600); return; }
		if (r < .79) { chaseTail(); return; }
		if (r < .81) { startled(); return; }
		if (r < .84) { face(-dir()); during('sit', 'is-stare', rnd(2700, 4200)); return; }
		if (r < .92) { loaf(); return; }
		if (r < .945) { knead(); return; }
		if (r < .98) {
			if (Math.random() < .58) { curlUp(); } else { nap(); }
			return;
		}
		if (r < .99) { during('sit', 'is-poke', 1900); return; }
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
		motion(Math.max(190, distance / cycle * 930), function (t) {
			// 起き上がりと止まり際だけ加減速し、歩幅は移動距離と同期。
			var ramp = .13;
			var moved = distance * (t < ramp ? t * t / (2 * ramp) :
				t > 1 - ramp ? 1 - ramp - (1 - t) * (1 - t) / (2 * ramp) : t - ramp / 2) / (1 - ramp);
			draw({ phase: moved / cycle, low: .28 * (1 - ease(t / ramp)) + .22 * ease((t - 1 + ramp) / ramp) });
			place(t === 1 ? x : from + (x < from ? -moved : moved), S.y);
		}, done || finishAction);
	}
	function resync() {
		if (!S.ledge || S.mode !== 'out' || (S.busy && !S.ledge.bed)) { return; }
		var l = ledgeOf(S.ledge.el, S.ledge.bottom);
		if (!l) { return; }
		if (l.bed || S.ledge.bed) { S.ledge = l; }
		if (Math.abs(l.y - S.y) > 1 || (l.bed && (S.x < l.x0 || S.x > l.x1))) {
			place(clamp(S.x, l.x0, l.x1), l.y);
		}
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
		showBuddy(true);
		hop(to, function () {
			b.classList.remove('is-white');
			S.mode = mode; S.ledge = null; S.busy = false;
			hello(el);
			check();
		}, function () {
			/* 飛んでいる途中から、猫が消えながらマークが出てくる */
			showBuddy(false);
			el.classList.remove('is-away');
		});
	}
	function leaveMark() {
		var el = S.mode === 'home' ? top : foot, white = S.mode === 'foot';
		S.mode = 'out'; S.ledge = null; S.busy = true;
		hello(el);
		S.timer = setTimeout(function () {
			var p = markPos(el);
			place(p.x, p.y);
			b.classList.toggle('is-white', white);
			setTimeout(function () { b.classList.remove('is-white'); }, 420);
			pose('sit');
			el.classList.add('is-away');
			showBuddy(true);
			S.timer = setTimeout(function () {
				if (!links || play.turns || !visitWord()) { follow(); }
			}, 160);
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
		showBuddy(true);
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
		if (Math.random() < .45) { loaf(); return; }
		face(-side); during('sit', 'is-poke', 1900);
	}

	function want() {
		if (links) { return 'out'; }
		if (S.freeAt !== undefined) {
			if (Math.abs(sy() - S.freeAt) < 55) { return 'out'; }
			S.freeAt = undefined;
		}
		if (sy() < 60) { return 'home'; }
		return foot.getBoundingClientRect().top < vh() - 40 ? 'foot' : 'out';
	}
	function check() {
		if (S.busy || hand) { return; }
		var w = want();
		if (w !== 'out') { if (S.mode !== w) { goMark(w === 'home' ? top : foot, w); } return; }
		if (S.mode !== 'out') { leaveMark(); return; }
		var st = Date.now() < S.settleUntil ? null : station();
		if (st && S.station !== st) { S.station = st; goStation(st); return; }
		if (!st && S.station) { S.station = null; if (S.cls === 'is-tilt') { pose('sit'); } }
		if (S.ledge && S.ledge.bed && !S.ledge.el.classList.contains('is-on')) {
			S.ledge = null;
			stopIdle();
			follow();
			return;
		}
		if (inView() || S.pending) { return; }
		var slow = asleep();
		S.pending = setTimeout(function () {
			S.pending = null;
			if (S.busy || want() !== 'out' || inView()) { check(); return; }
			S.busy = true;
			stopIdle();
			if (slow) { pose('sit'); S.timer = setTimeout(follow, 500); }
			else if (Math.random() < 0.28) { peekThenFollow(); }
			else { follow(); }
		}, slow ? rnd(1600, 3200) : rnd(350, 1000));
	}

	/* 寝ているときに構われた：耳だけ動かす／しっぽだけ動かす／急に起きる／へそ天になる */
	function drowsy(wake, roll) {
		var r = Math.random();
		if (r < wake) { during('sit', 'is-startle', 1400); return; }
		if (r < wake + roll && (S.pose === 'sleep' || S.pose === 'curl')) { belly(7000); return; }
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
		else if (r < 0.26) { nuzzle(); }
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
		if (hand || aimed || S.mode !== 'out' || S.busy || Date.now() < S.cool) { return; }
		var dx = near(e, 135);
		if (dx && Math.abs(dx) > 70 && !asleep() && S.ledge && Date.now() >= (S.nextHunt || 0)) {
			var l = ledgeOf(S.ledge.el, S.ledge.bottom);
			S.nextHunt = Date.now() + 2200;
			if (Math.random() < .36 && pounceOnLedge(l, S.mouse)) { S.cool = Date.now() + 4100; return; }
		}
		dx = near(e, 70);
		if (dx) { S.cool = Date.now() + 2600; hover(dx); S.hovering = S.busy; }
	}, { passive: true });
	/* つかめる範囲は猫だけ。移動中の棚、画面外、購入欄の下は着地先にしない。 */
	var grip = document.createElement('span'), hand = null, aimed = false, aimTimer;
	grip.className = 'mm-buddy__grip';
	grip.title = 'ドラッグで抱っこ。クリックしてから空いている場所をクリックしても移動できます';
	b.appendChild(grip);
	function showBuddy(show) {
		b.style.opacity = show ? 1 : 0;
		b.classList.toggle('is-here', show);
	}
	function disarm() {
		clearTimeout(aimTimer);
		aimed = false;
		b.classList.remove('is-aiming');
	}
	function interrupt() {
		// 前の着地やお昼寝のタイマーに連れ戻されないようにする。
		generation++;
		stopIdle();
		clearTimeout(S.pending);
		S.pending = null;
		S.riding = false;
		S.station = S.ledge = null;
		S.busy = true;
		S.hovering = false;
		S.mode = 'out';
		S.pose = '';
		if (S.mound) { S.mound.remove(); S.mound = null; }
		top.classList.add('is-away');
		foot.classList.add('is-away');
		pk.classList.remove('is-up');
		b.classList.remove('is-white');
		showBuddy(true);
	}
	function nearest(x, y) {
		var best = null, cost = Infinity, bottom = vh() - 6;
		var bar = document.querySelector('.mm-buybar.is-on');
		if (bar) { bottom = Math.min(bottom, bar.getBoundingClientRect().top - 2); }
		ledges().forEach(function (l) {
			if (l.y < sy() + 58 || l.y > sy() + bottom || l.el.closest('.mm-flow') ||
				getComputedStyle(l.el).visibility !== 'visible') { return; }
			var px = clamp(x, l.x0, l.x1), dx = x - px, dy = y - l.y;
			var score = dx * dx + dy * dy;
			if (score < cost) { best = { x: px, y: l.y, ledge: l }; cost = score; }
		});
		return best || { x: clamp(x, 38, vw() - 38), y: sy() + Math.max(55, bottom - 12), ledge: null };
	}
	function putDown(x, y) {
		var to = nearest(x, y);
		S.freeAt = sy();
		S.settleUntil = Date.now() + 7600;
		S.cool = Date.now() + 1600;
		var placed = Math.hypot(to.x - S.x, to.y - S.y) < 24;
		if (board(to, placed)) { return; }
		function landed() {
			S.ledge = to.ledge;
			if (!inView()) { finishAction(); return; }
			if (Math.random() < .58) { knead(); }
			else { loaf(); }
		}
		if (placed) { landHere(to, landed); } else { hop(to, landed); }
	}
	function landHere(to, done) {
		var start = { x: S.x, y: S.y };
		pose('walk', 'is-land');
		var draw = sideView();
		motion(320, function (t) {
			if (to.track) { to.track(); }
			place(mix(start.x, to.x, ease(t)), mix(start.y, to.y, ease(t)));
			draw({ low: .7 * Math.sin(Math.PI * t) });
		}, done);
	}
	function carry(h) {
		if (hand !== h || h.held) { return; }
		h.held = true;
		disarm();
		interrupt();
		face(1);
		pose('held');
		b.classList.add('is-carried');
		var j = joints(), start, last, drift = 0, previous = h.x;
		function swing(now) {
			if (hand !== h) { return; }
			if (start === undefined) { start = last = now; }
			var dt = Math.min(.06, (now - last) / 1000), t = (now - start) / 1000;
			drift = clamp(drift * Math.exp(-dt * 6) - (h.x - previous) * .035, -1, 1);
			previous = h.x; last = now;
			place(h.x, h.y);
			hang(j, t, drift + .13 * Math.sin(t * 5), ease(t / .35) + .1 * Math.sin(t * 16) * Math.exp(-t * 3));
			requestAnimationFrame(swing);
		}
		swing(performance.now());
	}
	function grab(e) {
		if (hand || e.button !== 0 || !e.isPrimary) { return; }
		var target = e.currentTarget;
		if (target !== grip && target.classList.contains('is-away')) { return; }
		var h = hand = { id: e.pointerId, target: target, x: e.pageX, y: e.pageY, x0: e.pageX, y0: e.pageY };
		if (target === grip) { e.preventDefault(); }
		target.setPointerCapture(e.pointerId);
		h.timer = setTimeout(function () { carry(h); }, 210);
	}
	function move(e) {
		var h = hand;
		if (!h || h.id !== e.pointerId) { return; }
		h.x = clamp(e.pageX, 23, vw() - 23);
		h.y = clamp(e.pageY, sy() + 21, sy() + vh() - 10);
		if (Math.hypot(e.pageX - h.x0, e.pageY - h.y0) >= 5) { carry(h); }
	}
	function release(e) {
		var h = hand;
		if (!h || (e.pointerId !== undefined && h.id !== e.pointerId)) { return; }
		clearTimeout(h.timer);
		hand = null;
		if (h.held) {
			b.classList.remove('is-carried');
			// ロゴを引っ張ったとき、離した指でホームリンクを開かない。
			if (h.target !== grip) { blockMarkClick = Date.now() + 450; }
			var x = e.type === 'pointerup' ? e.pageX : h.x;
			var y = e.type === 'pointerup' ? e.pageY : h.y;
			place(clamp(x, 25, vw() - 25), clamp(y + 36, sy() + 36, sy() + vh() - 5));
			putDown(x, y);
		} else if (h.target === grip && e.type === 'pointerup' && S.mode === 'out') {
			S.cool = Date.now() + 2400;
			if (S.riding) { S.riding = false; }
			if (!S.busy || S.hovering) {
				if (S.hovering) { stopIdle(); S.busy = S.hovering = false; }
				tap(e.pageX - S.x);
			}
			if (e.pointerType === 'mouse') {
				disarm(); aimed = true;
				b.classList.add('is-aiming');
				aimTimer = setTimeout(disarm, 6000);
			}
		}
	}
	var blockMarkClick = 0;
	[grip, top, foot].forEach(function (el) {
		el.classList.add('mm-grabbable');
		el.addEventListener('pointerdown', grab);
		el.addEventListener('lostpointercapture', release);
		el.addEventListener('dragstart', function (e) { e.preventDefault(); });
		el.addEventListener('click', function (e) {
			if (el === grip || (e.detail && Date.now() < blockMarkClick)) { e.preventDefault(); e.stopPropagation(); }
		});
	});
	document.addEventListener('pointermove', move, { passive: true });
	document.addEventListener('pointerup', release);
	document.addEventListener('pointercancel', release);
	window.addEventListener('blur', function () { release({ type: 'blur' }); disarm(); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { disarm(); release(e); } });
	document.addEventListener('pointerdown', function (e) {
		if (hand || !aimed || e.button !== 0) { return; }
		disarm();
		if (e.target.closest('a,button,form,input,select,textarea,label,summary,[role="button"],[contenteditable]')) { return; }
		interrupt();
		putDown(e.pageX, e.pageY);
	});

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
	if (links) {
		// ロゴに少し顔を出してから、スクロール前でも自由に歩く。
		S.timer = setTimeout(check, 800);
	} else { check(); }
})();
