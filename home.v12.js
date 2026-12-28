/*!
 * CtrlS homepage interactions (front-page.php), v12
 *   v12: Stories section on phones - no jump when the pin starts (anticipatePin) and no re-layout when the mobile
 *        address bar shows/hides (ignoreMobileResize). Same animation and timings.
 *   v11: Solutions tabs work exactly like the data-centers-in-india city tabs: no auto-advance, first tab's bar full,
 *        click -> bar grows to full (CSS .4s), panel image + text rise in. (Replaces the v10 timed fill.)
 *   v10: Solutions tabs - clicking (or arrow keys) plays the same green bar fill on the chosen tab, then it stays full
 *        (auto-advance stops once the visitor takes over, as before).
 *   v9: Footprint - AI flagship campuses carousel (#hvFlag): auto-advances every 5s with a progress bar per slide,
 *       arrows + bars to navigate, pauses on hover/focus and when the tab is hidden; no autoplay with reduced motion.
 *   v8: hero - "Replay intro" button (#replayIntro) restarts only the hero intro animation, without reloading the page.
 *   v7: stories section - the zoomed video's end position is corrected for the tighter heading line spacing set in
 *       front-page.php (phones 4.4rem, portrait tablets 8rem), calculated from the real number of heading lines,
 *       so it lands exactly where the original design put it at every screen width.
 *   v6: phones - zoomed stories video end position -7.8rem (heading line-height reduced to 4.4rem in front-page.php)
 *   v5: Certifications & awards carousel (#hvAwards) replaces the badge grid; "Stories of leaders" section
 *       (.top-section, restored from the old homepage) animation; India map without connecting lines works as-is.
 *   v4: body.hv-scrolled for the news ticker; v3: no hero intro on mobile; v2: tabs switch on click only.
 * Upload to: /var/www/html/assets/js/home.v12.js  ->  https://<assets-domain>/js/home.v12.js
 * Load only on the homepage, after the site bundle:
 *   <script src="<?= $assets_url ?>/js/home.v12.js" defer></script>
 * Uses window.gsap from the site bundle (DrKwdYhPzAyg.js) when it is available.
 * The stories section loads GSAP + ScrollTrigger from lnFyu4_TL5bX.js in the SAME /js/ folder (already on the CDN).
 * Change the file name (home.v12.js …) for every update: the CDN caches /js/ files for a year.
 */
(function () {
    if (!document.getElementById('hero') && !document.getElementById('hvSolTabs')) { return; }
    /* Folder this file is served from (used to load the shared GSAP chunk for the stories section) */
    var jsBase = (document.currentScript && document.currentScript.src) ? document.currentScript.src.replace(/[^\/]*$/, '') : '';
    var reduce = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    function $id(id) { return document.getElementById(id); }

    /* News ticker: mark the page as scrolled (only real scrolling, never menu hover) so the CSS can slide the ticker away */
    function hvScrolled() { document.body.classList.toggle('hv-scrolled', (window.scrollY || window.pageYOffset || 0) > 0); }
    window.addEventListener('scroll', hvScrolled, { passive: true });
    hvScrolled();
    function each(list, fn) { Array.prototype.forEach.call(list || [], fn); }
    function run(name, fn) { try { fn(); } catch (err) { if (window.console) { console.error('[home] ' + name, err); } } }
    function onceVisible(el, cb, threshold) {
        if (!el) { return; }
        if (!('IntersectionObserver' in window)) { cb(el); return; }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) { io.unobserve(e.target); cb(e.target); } });
        }, { threshold: threshold || 0.3 });
        io.observe(el);
    }
    function watchVisible(el, cb) {
        if (!el) { return; }
        if (!('IntersectionObserver' in window)) { cb(true); return; }
        new IntersectionObserver(function (entries) { entries.forEach(function (e) { cb(e.isIntersecting); }); }).observe(el);
    }
    function countText(el) {
        var raw = el.textContent, m = raw.match(/^([^\d]*)([\d,]+(?:\.\d+)?)([\s\S]*)$/);
        if (!m || /^[A-Za-z]/.test(m[3]) || reduce) { return; }
        var target = parseFloat(m[2].replace(/,/g, '')), dec = (m[2].split('.')[1] || '').length, comma = m[2].indexOf(',') > -1, t0 = performance.now(), d = 1400;
        (function step(t) {
            var p = Math.min(1, Math.max(0, (t - t0) / d)), e = 1 - Math.pow(1 - p, 3), v = (target * e).toFixed(dec);
            if (comma) { v = Number(v).toLocaleString('en-IN'); }
            el.textContent = m[1] + v + m[3];
            if (p < 1) { requestAnimationFrame(step); } else { el.textContent = raw; }
        })(t0);
    }
    function hvTabs(tabs, onSel) {
        function sel(i, focus) {
            each(tabs, function (t, j) { t.setAttribute('aria-selected', j === i ? 'true' : 'false'); t.tabIndex = j === i ? 0 : -1; });
            if (focus) { tabs[i].focus(); }
            onSel(i);
        }
        each(tabs, function (t, i) {
            t.addEventListener('click', function () { sel(i); });
            t.addEventListener('keydown', function (e) {
                var n = tabs.length;
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { e.preventDefault(); sel((i + 1) % n, true); }
                if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); sel((i - 1 + n) % n, true); }
            });
        });
        return sel;
    }
    var api = {};

    /* ---------- tooltips: tap to open on touch screens ---------- */
    run('hints', function () {
        each(document.querySelectorAll('.hv-hint'), function (h) {
            h.addEventListener('click', function (e) { e.stopPropagation(); h.classList.toggle('open'); });
        });
    });

    /* ---------- card spotlight follows the pointer ---------- */
    run('spot', function () {
        if (reduce) { return; }
        each(document.querySelectorAll('.hv-spot'), function (el) {
            el.addEventListener('pointermove', function (e) {
                var r = el.getBoundingClientRect();
                el.style.setProperty('--x', (e.clientX - r.left) + 'px');
                el.style.setProperty('--y', (e.clientY - r.top) + 'px');
            });
        });
    });

    /* ---------- icons draw themselves ---------- */
    run('draw', function () {
        each(document.querySelectorAll('.hv-draw'), function (svg) {
            each(svg.querySelectorAll('path,rect,circle,line,polygon'), function (n) { n.setAttribute('pathLength', '1'); });
            if (!svg.closest('.hv-rung')) { onceVisible(svg, function () { svg.classList.add('go'); }, 0.5); }
        });
    });

    /* ---------- 01 hero ---------- */
    run('hero', function () {
        var hero = $id('hero');
        if (!hero) { return; }
        function countUp(el) {
            var v = +el.getAttribute('data-v');
            if (reduce) { el.textContent = v; return; }
            var start = performance.now(), d = 1600;
            (function step(t) {
                var p = Math.min(1, Math.max(0, (t - start) / d)), e = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(v * e);
                if (p < 1) { requestAnimationFrame(step); }
            })(start);
        }
        (function splitHeadline() {
            var h = $id('heroH1'), i = 0;
            if (!h) { return; }
            (function split(node) {
                each(Array.prototype.slice.call(node.childNodes), function (n) {
                    if (n.nodeType === 1) { split(n); return; }
                    if (n.nodeType !== 3) { return; }
                    var frag = document.createDocumentFragment();
                    n.textContent.split(/(\s+)/).forEach(function (w) {
                        if (!w) { return; }
                        if (/^\s+$/.test(w)) { frag.appendChild(document.createTextNode(w)); return; }
                        var s = document.createElement('span');
                        s.className = 'w';
                        s.style.animationDelay = (i++ * 0.08) + 's';
                        s.textContent = w;
                        frag.appendChild(s);
                    });
                    node.replaceChild(frag, n);
                });
            })(h);
        })();

        each(hero.querySelectorAll('[data-go]'), function (st) {
            function go() {
                if (api.selectSeven) { api.selectSeven(st.getAttribute('data-go')); }
                var target = $id('seven');
                if (target) { target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth' }); }
            }
            st.addEventListener('click', function (e) { if (e.target.closest('.hv-hint')) { return; } go(); });
            st.addEventListener('keydown', function (e) { if (e.key === 'Enter') { go(); } });
        });

        var isReady = false;
        function ready() {
            if (isReady) { return; }
            isReady = true;
            hero.classList.remove('intro');
            each(hero.querySelectorAll('.home-hero-cnt'), countUp);
        }

        var c = $id('hall');
        var x = c && c.getContext ? c.getContext('2d') : null;
        if (!x) { ready(); return; }

        var W, H, dpr = Math.min(2, window.devicePixelRatio || 1), tiles = [];
        var COLS = 28, ROWS = 14, T1 = 2.4, T2 = 4.6, T3 = 7.0, READY = 6.8;
        var MX = 0, MY = 0, tx = 0, ty = 0, vis = true;
        function ease(t) { return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; }
        function cl(v) { return Math.max(0, Math.min(1, v)); }
        function VP() { return [W * (0.68 + MX * 0.05), H * (0.46 + MY * 0.05), Math.min(W, H) * 0.9]; }
        function build() {
            tiles = [];
            var gw = Math.min(W * 0.44, 720), cell = gw / COLS, gx = W * 0.74 - gw / 2, gy = H * 0.5 - cell * ROWS / 2;
            var RACKS = 10, rw = gw / RACKS * 0.62, rgap = gw / RACKS, units = Math.ceil(COLS * ROWS / RACKS), uh = (cell * ROWS * 1.25) / units, i = 0;
            for (var r = 0; r < ROWS; r++) {
                for (var col = 0; col < COLS; col++) {
                    var k = i++, rack = k % RACKS, u = Math.floor(k / RACKS);
                    tiles.push({
                        g: [gx + col * cell + cell / 2, gy + r * cell + cell / 2, cell * 0.78],
                        r: [gx + rack * rgap + rgap / 2, gy - cell * ROWS * 0.12 + u * uh + uh / 2, rw, uh * 0.82],
                        side: rack < RACKS / 2 ? -1 : 1, z: 1.6 + (rack % (RACKS / 2)) * 3.4 + (u % 3) * 0.9, h: -1.05 + (u / units) * 2.0,
                        lit: Math.random() * 1.8, ph: Math.random() * 6.28, hue: Math.random() < 0.8 ? '70,185,70' : '91,199,145'
                    });
                }
            }
        }
        function size() { W = c.clientWidth; H = c.clientHeight; c.width = W * dpr; c.height = H * dpr; x.setTransform(dpr, 0, 0, dpr, 0, 0); build(); }
        size();
        window.addEventListener('resize', size);

        var seen = false;
        try { seen = sessionStorage.getItem('ctrlsIntro') === '1'; sessionStorage.setItem('ctrlsIntro', '1'); } catch (e) { seen = false; }
        var t0 = performance.now();
        var mobile = !!(window.matchMedia && window.matchMedia('(max-width: 767px)').matches);
        if (reduce || seen || mobile) { t0 -= 9000; } /* mobile: skip the intro, show the hero straight away */
        $id('skipIntro').addEventListener('click', function () { t0 = performance.now() - 9000; });
        /* Replay intro: put the hero back into its intro state and restart the timeline (this section only, no reload).
           The headline word animation restarts by itself when #heroFinal is shown again; ready() re-runs the count-up. */
        var replay = $id('replayIntro');
        if (replay) {
            replay.addEventListener('click', function () {
                isReady = false;
                hero.classList.add('intro');
                lines.forEach(function (l) { if (l[0]) { l[0].classList.remove('on', 'off'); } });
                t0 = performance.now();
                var skip = $id('skipIntro');
                if (skip) { skip.focus(); }
            });
        }
        watchVisible(hero, function (v) { vis = v; });
        if (!reduce) {
            hero.addEventListener('pointermove', function (e) {
                var r = hero.getBoundingClientRect();
                tx = (e.clientX - r.left) / r.width - 0.5;
                ty = (e.clientY - r.top) / r.height - 0.5;
            });
        }
        var lines = [['il1', 0.3, 2.3], ['il2', 2.5, 4.5], ['il3', 4.7, 6.6]].map(function (a) { return [$id(a[0]), a[1], a[2]]; });
        function corridor(a) {
            var vp = VP(), vx = vp[0], vy = vp[1], F = vp[2];
            function P(X, Y, Z) { return [vx + X * F / Z, vy + Y * F / Z]; }
            for (var z = 30; z >= 1.2; z -= 1.1) {
                [-1, 1].forEach(function (s) {
                    var p1 = P(s * 1.4, -1.2, z), p2 = P(s * 1.4, 1, z), p3 = P(s * 1.4, -1.2, z + 1.1), p4 = P(s * 1.4, 1, z + 1.1);
                    var al = Math.max(0, 0.62 - z / 42) * a;
                    x.fillStyle = 'rgba(2,64,89,' + (al * 0.6) + ')';
                    x.strokeStyle = 'rgba(91,199,145,' + Math.min(0.85, al * 1.25) + ')';
                    x.lineWidth = 1.3;
                    x.beginPath(); x.moveTo(p1[0], p1[1]); x.lineTo(p3[0], p3[1]); x.lineTo(p4[0], p4[1]); x.lineTo(p2[0], p2[1]); x.closePath(); x.fill(); x.stroke();
                    var m1 = P(s * 1.4, -0.1, z), m2 = P(s * 1.4, -0.1, z + 1.1);
                    x.strokeStyle = 'rgba(91,199,145,' + (al * 0.45) + ')';
                    x.beginPath(); x.moveTo(m1[0], m1[1]); x.lineTo(m2[0], m2[1]); x.stroke();
                    x.lineWidth = 1;
                });
            }
            for (var k = -3; k <= 3; k++) {
                var q1 = P(k * 0.4, 1, 1.2), q2 = P(k * 0.4, 1, 30);
                x.strokeStyle = 'rgba(91,199,145,' + (0.08 * a) + ')';
                x.beginPath(); x.moveTo(q1[0], q1[1]); x.lineTo(q2[0], q2[1]); x.stroke();
            }
        }
        function frame(now) {
            requestAnimationFrame(frame);
            if (!vis) { return; }
            if (!reduce) { MX += (tx - MX) * 0.05; MY += (ty - MY) * 0.05; }
            var t = (now - t0) / 1000;
            x.clearRect(0, 0, W, H);
            lines.forEach(function (l) { if (!l[0]) { return; } l[0].classList.toggle('on', t >= l[1] && t < l[2]); l[0].classList.toggle('off', t >= l[2]); });
            if (t >= READY) { ready(); }
            var pC = ease(cl((t - T1) / (T2 - T1 - 0.4))), pH = ease(cl((t - T2) / (T3 - T2)));
            if (pH > 0) { corridor(pH); }
            var vp = VP(), vx = vp[0], vy = vp[1], F = vp[2];
            tiles.forEach(function (o) {
                var on = t >= o.lit, blink = (Math.sin(t * 3 + o.ph) + 1) / 2, px, py, w, h, al;
                if (pH <= 0) {
                    px = o.g[0] + (o.r[0] - o.g[0]) * pC; py = o.g[1] + (o.r[1] - o.g[1]) * pC;
                    w = o.g[2] + (o.r[2] - o.g[2]) * pC; h = o.g[2] + (o.r[3] - o.g[2]) * pC;
                    al = on ? (0.35 + 0.65 * (pC > 0 ? 1 : blink * 0.7 + 0.3)) : 0.08;
                } else {
                    var cx = vx + o.side * 1.39 * F / o.z, cy = vy + o.h * F / o.z, led = Math.max(1.4, 9 / o.z);
                    px = o.r[0] + (cx - o.r[0]) * pH; py = o.r[1] + (cy - o.r[1]) * pH;
                    w = o.r[2] + (led - o.r[2]) * pH; h = o.r[3] + (led - o.r[3]) * pH;
                    al = (0.4 + 0.6 * blink) * Math.max(0.2, 1 - o.z / 30 * 0.6);
                }
                x.fillStyle = 'rgba(' + o.hue + ',' + al + ')';
                x.fillRect(px - w / 2, py - h / 2, w, h);
                if (pH <= 0 && pC < 0.05 && !on) { x.strokeStyle = 'rgba(91,199,145,.12)'; x.strokeRect(px - w / 2, py - h / 2, w, h); }
            });
        }
        requestAnimationFrame(frame);
    });

    /* ---------- 02 trust + 08 stories: count-up numbers ---------- */
    run('counts', function () {
        onceVisible($id('hvTrustGrid'), function (g) { each(g.querySelectorAll('.hv-count'), countText); });
        onceVisible($id('hvCases'), function (g) { each(g.querySelectorAll('.hv-count'), countText); });
    });

    /* ---------- 04 solutions: tabs, same behaviour as the data-centers-in-india city tabs ---------- */
    run('solutions', function () {
        var box = $id('hvSolTabs');
        if (!box) { return; }
        /* The active tab's green bar is full (CSS); a newly selected tab's bar grows to full with the CSS .4s transition. */
        var tabs = box.querySelectorAll('[role=tab]'), panels = box.querySelectorAll('.hv-panel');
        /* Entrance, same as the data-centers-in-india city tabs: image rises 40px, then text pieces rise one by one, 1.5s each. */
        function reveal(p) {
            var g = window.gsap;
            if (reduce) { return; }
            if (!g) { p.classList.remove('hv-fade'); void p.offsetWidth; p.classList.add('hv-fade'); return; }
            each(p.querySelectorAll('img'), function (el, k) { g.fromTo(el, { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 1.5, delay: 0.1 + 0.05 * k, ease: 'power2.out', overwrite: true }); });
            each(p.querySelectorAll('h3, .hv-sq li, .hv-btn, figcaption'), function (el, k) { g.fromTo(el, { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 1.5, delay: 0.2 + 0.15 * k, ease: 'power2.out', overwrite: true }); });
        }
        hvTabs(tabs, function (i) {
            each(panels, function (p, j) { p.classList.toggle('on', j === i); });
            reveal(panels[i]);
            var list = tabs[i].parentElement;
            if (list && list.scrollWidth > list.clientWidth && list.scrollTo) { list.scrollTo({ left: tabs[i].offsetLeft - 23, behavior: 'smooth' }); }
        });
    });

    /* ---------- 05 deployment: steps light up with scroll ---------- */
    run('ladder', function () {
        var L = $id('hvLadder');
        if (!L) { return; }
        var rungs = L.querySelectorAll('.hv-rung'), ticking = false;
        function update() {
            ticking = false;
            var r = L.getBoundingClientRect(), p = (window.innerHeight * 0.85 - r.top) / (window.innerHeight * 0.55);
            each(rungs, function (g, i) {
                var on = reduce || p > i * 0.25;
                g.classList.toggle('lit', on);
                if (on) { g.querySelector('.hv-rico').classList.add('go'); }
            });
        }
        window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
        update();
        onceVisible($id('hvSpeedRow'), function (el) { el.classList.add('in'); });
    });

    /* ---------- 07 campuses: AI flagship carousel ---------- */
    run('flagships', function () {
        var car = $id('hvFlag');
        if (!car) { return; }
        var track = car.querySelector('.hv-ftrack'), slides = car.querySelectorAll('.hv-fslide'), dots = car.querySelectorAll('.hv-fdots button');
        var n = slides.length, cur = 0, timer = null, D = 5000, hover = false, focusIn = false;
        if (!track || n < 2) { return; }
        car.style.setProperty('--hvdur', (reduce ? 0 : D / 1000) + 's');
        function go(i) {
            cur = (i + n) % n;
            track.style.transform = 'translateX(' + (-100 * cur) + '%)';
            each(slides, function (s, j) {
                if (j === cur) { s.removeAttribute('aria-hidden'); s.removeAttribute('tabindex'); } else { s.setAttribute('aria-hidden', 'true'); s.setAttribute('tabindex', '-1'); }
            });
            each(dots, function (d, j) {
                d.classList.toggle('done', j < cur);
                d.removeAttribute('aria-current');
                void d.offsetWidth; /* restart the progress bar animation */
                if (j === cur) { d.setAttribute('aria-current', 'true'); }
            });
        }
        function stop() { if (timer) { clearInterval(timer); timer = null; } }
        function play() {
            stop();
            if (reduce || hover || focusIn || document.hidden) { return; }
            timer = setInterval(function () { go(cur + 1); }, D);
        }
        /* Paused state: freeze the bar at full so it restarts cleanly on resume */
        function restart() { go(cur); play(); }
        each(dots, function (d, j) { d.addEventListener('click', function () { go(j); play(); }); });
        var prev = car.querySelector('.hv-fprev'), next = car.querySelector('.hv-fnext');
        if (prev) { prev.addEventListener('click', function () { go(cur - 1); play(); }); }
        if (next) { next.addEventListener('click', function () { go(cur + 1); play(); }); }
        car.addEventListener('mouseenter', function () { hover = true; stop(); });
        car.addEventListener('mouseleave', function () { hover = false; restart(); });
        car.addEventListener('focusin', function () { focusIn = true; stop(); });
        car.addEventListener('focusout', function (e) { if (!car.contains(e.relatedTarget)) { focusIn = false; restart(); } });
        document.addEventListener('visibilitychange', function () { if (document.hidden) { stop(); } else { restart(); } });
        go(0);
        /* start when the carousel scrolls into view, so the first slide is not skipped unseen */
        onceVisible(car, function () { restart(); }, 0.3);
    });

    /* ---------- 07 campuses: map ---------- */
    run('map', function () {
        var svg = $id('hvMap'), box = $id('hvMapBox');
        if (!svg) { return; }
        var nodes = svg.querySelectorAll('.hv-mnode'), mlines = svg.querySelectorAll('.hv-mline'), panels = document.querySelectorAll('.hv-cityp');
        function show(c) {
            each(nodes, function (n) { n.classList.toggle('sel', n.getAttribute('data-c') === c); });
            each(panels, function (p) { p.hidden = p.getAttribute('data-city') !== c; });
        }
        each(nodes, function (n) {
            var c = n.getAttribute('data-c');
            ['mouseenter', 'focus', 'click'].forEach(function (ev) { n.addEventListener(ev, function () { show(c); }); });
            n.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); show(c); } });
            n.addEventListener('mouseenter', function () { each(mlines, function (l) { l.classList.toggle('hl', l.getAttribute('data-a') === c || l.getAttribute('data-b') === c); }); });
            n.addEventListener('mouseleave', function () { each(mlines, function (l) { l.classList.remove('hl'); }); });
        });
        var on = false, vis = false, pulses = [], pg = $id('hvMapPulses');
        if (mlines.length && pg) {
            for (var i = 0; i < 7; i++) {
                var dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                dot.setAttribute('r', '2.4');
                dot.style.opacity = 0;
                pg.appendChild(dot);
                pulses.push({ el: dot, line: mlines[(i * 3) % mlines.length], t: Math.random() });
            }
        }
        onceVisible(svg, function () { box.classList.add('map-on'); on = true; });
        watchVisible(svg, function (v) { vis = v; });
        if (reduce || !pulses.length) { return; }
        (function loop() {
            if (on && vis) {
                pulses.forEach(function (p) {
                    p.t += 0.006;
                    if (p.t > 1) { p.t = 0; p.line = mlines[Math.floor(Math.random() * mlines.length)]; }
                    var l = p.line, x1 = l.x1.baseVal.value, y1 = l.y1.baseVal.value;
                    p.el.setAttribute('cx', x1 + (l.x2.baseVal.value - x1) * p.t);
                    p.el.setAttribute('cy', y1 + (l.y2.baseVal.value - y1) * p.t);
                    p.el.style.opacity = Math.sin(p.t * Math.PI) * 0.9;
                });
            }
            requestAnimationFrame(loop);
        })();
    });

    /* ---------- 06 seven things ---------- */
    run('seven', function () {
        var tabs = document.querySelectorAll('#hvSevTabs [role=tab]');
        if (!tabs.length) { return; }
        var sel = hvTabs(tabs, function (i) { each(tabs, function (t, j) { var p = $id(t.getAttribute('aria-controls')); if (p) { p.hidden = j !== i; } }); });
        api.selectSeven = function (key) { each(tabs, function (t, i) { if (t.getAttribute('data-k') === key) { sel(i); } }); };
    });

    /* ---------- 06 check the difference: AI-ready / Rated-4 tabs ---------- */
    run('cdiff', function () {
        var tA = $id('hvCtAI'), tR = $id('hvCtR4'), pA = $id('hvPAI'), pR = $id('hvPR4');
        if (!tA || !tR) { return; }
        function sel(ai, focus) {
            tA.classList.toggle('on', ai); tR.classList.toggle('on', !ai);
            tA.setAttribute('aria-selected', ai ? 'true' : 'false'); tR.setAttribute('aria-selected', ai ? 'false' : 'true');
            tA.tabIndex = ai ? 0 : -1; tR.tabIndex = ai ? -1 : 0;
            pA.hidden = !ai; pR.hidden = ai;
            if (focus) { (ai ? tA : tR).focus(); }
            if (!ai) { var d = $id('hvDrill'); if (d) { d.classList.remove('invite'); void d.offsetWidth; d.classList.add('invite'); } }
        }
        tA.addEventListener('click', function () { sel(true); });
        tR.addEventListener('click', function () { sel(false); });
        [tA, tR].forEach(function (t) {
            t.addEventListener('keydown', function (e) { if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') { e.preventDefault(); sel(t !== tA, true); } });
        });
    });

    /* ---------- 06 AI-ready: will your workload fit? ---------- */
    run('ai', function () {
        var kw = $id('hvAiKw');
        if (!kw) { return; }
        var MAX = 250, AIR = 35, TYP = 15;
        var WL = [
            { k: 'Enterprise apps', v: 10, d: 'Databases, ERP and business software on everyday servers.' },
            { k: 'AI inference', v: 40, d: 'Trained AI models answering users in real time.' },
            { k: 'AI training', v: 120, d: 'GPU clusters learning from data, running flat out for days.' },
            { k: 'Next-gen GPU rack', v: 140, d: 'The latest GPU systems, such as NVIDIA GB200 NVL72.' },
            { k: 'CtrlS maximum', v: 250, d: 'The highest rack density CtrlS AI halls support.' }
        ];
        var IC = {
            air: '<circle cx="32" cy="32" r="22"/><circle cx="32" cy="32" r="4"/><path d="M32 28c0-10 6-16 12-14M36 32c10 0 16 6 14 12M32 36c0 10-6 16-12 14M28 32c-10 0-16-6-14-12"/>',
            liquid: '<path d="M32 8S16 28 16 40a16 16 0 0032 0C48 28 32 8 32 8z"/><path d="M24 42a8 8 0 008 8"/>',
            chip: '<rect x="18" y="18" width="28" height="28"/><path d="M8 26h10M8 38h10M46 26h10M46 38h10M32 8v10M32 46v10M26 30c2-3 4-3 6 0s4 3 6 0"/>',
            imm: '<path d="M10 24v28h44V24"/><path d="M10 34c6-4 12 4 18 0s12 4 18 0 8 2 8 2"/><rect x="24" y="12" width="16" height="30"/>'
        };
        var B = [[5, AIR, 'Air cooling', '#024059'], [AIR, 70, 'Liquid needed', 'rgba(2,104,115,.55)'], [70, 160, 'Direct-to-chip liquid', '#026873'], [160, MAX, 'Liquid + immersion', '#004641']];
        function pc(v) { return ((v - 5) / (MAX - 5)) * 100; }
        $id('hvAiTrack').innerHTML = B.map(function (b) { return '<div class="hv-ai-band" style="width:' + (pc(b[1]) - pc(b[0])) + '%;background:' + b[3] + '"><span class="font-secondary-bold">' + b[2] + '</span></div>'; }).join('');
        $id('hvAiMark').style.left = pc(AIR) + '%';
        var units = '';
        for (var u = 0; u < 10; u++) { units += '<div class="hv-ai-unit"><i></i><i></i><i></i></div>'; }
        $id('hvAiRack').innerHTML = units;
        var chips = $id('hvAiChips');
        chips.innerHTML = WL.map(function (w, i) { return '<button type="button" class="hv-ai-chip font-secondary-bold" data-i="' + i + '">' + w.k + ' · ' + w.v + ' kW</button>'; }).join('');
        function near(v) { var b = null; WL.forEach(function (w) { if (Math.abs(w.v - v) <= 6 && (!b || Math.abs(w.v - v) < Math.abs(b.v - v))) { b = w; } }); return b; }
        function render(v) {
            $id('hvAiKwv').textContent = v;
            $id('hvAiFill').style.width = pc(v) + '%';
            var onCount = Math.max(1, Math.round(v / MAX * 10));
            each(document.querySelectorAll('.hv-ai-unit'), function (el, i) { el.classList.toggle('on', i < onCount); });
            var w = near(v);
            $id('hvAiWl').textContent = w ? w.k : 'Custom load';
            $id('hvAiWd').textContent = w ? w.d : 'Drag to compare any density.';
            each(chips.querySelectorAll('.hv-ai-chip'), function (c) { c.classList.toggle('on', !!w && +c.getAttribute('data-i') === WL.indexOf(w)); });
            var ic, ch, cp;
            if (v <= AIR) { ic = 'air'; ch = 'Air cooling is enough'; cp = 'Fans and cold aisles can carry this heat away.'; }
            else if (v <= 70) { ic = 'liquid'; ch = 'Beyond air: liquid cooling needed'; cp = 'Air cooling reaches its limit at around 30–35 kW per rack.'; }
            else if (v <= 160) { ic = 'chip'; ch = 'Direct-to-chip liquid cooling'; cp = 'Coolant runs straight to the GPUs to carry the heat away.'; }
            else { ic = 'imm'; ch = 'Direct-to-chip and immersion cooling'; cp = 'At the highest densities, servers can sit fully in cooling liquid.'; }
            $id('hvAiCico').innerHTML = IC[ic];
            $id('hvAiCh').textContent = ch;
            $id('hvAiCp').textContent = cp;
            $id('hvAiRT').className = 'hv-ai-res ' + (v <= TYP ? 'ok' : (v <= AIR ? 'warn' : 'no'));
            $id('hvAiVT').textContent = v <= TYP ? '✓ Fits' : (v <= AIR ? '⚠ At its limit' : '✗ Can\'t host this');
            $id('hvAiPT').textContent = v <= TYP ? 'Built for 5–15 kW per rack.' : (v <= AIR ? 'Above its 5–15 kW design, near the air-cooling ceiling.' : 'Air-cooled halls can\'t remove this much heat without a full redesign.');
            $id('hvAiVC').textContent = '✓ Fits';
            $id('hvAiPC').textContent = v <= AIR ? 'Hosted in Rated-4 halls, with room to grow.' : 'Supported up to 250 kW per rack, with liquid and immersion cooling.';
        }
        kw.addEventListener('input', function () { render(+kw.value); });
        var raf = 0;
        function go(v) {
            cancelAnimationFrame(raf);
            var s0 = +kw.value, start = performance.now();
            (function st(t) {
                var p = Math.min(1, Math.max(0, (t - start) / 500)), e = 1 - Math.pow(1 - p, 3), c = Math.round(s0 + (v - s0) * e);
                kw.value = c; render(c);
                if (p < 1 && !reduce) { raf = requestAnimationFrame(st); } else { kw.value = v; render(v); }
            })(start);
        }
        chips.addEventListener('click', function (e) { var b = e.target.closest('.hv-ai-chip'); if (b) { go(WL[+b.getAttribute('data-i')].v); } });
        render(10);
    });

    /* ---------- 06 Rated-4: power failure simulator ---------- */
    run('lab', function () {
        var drill = $id('hvDrill');
        if (!drill) { return; }
        var LI = {
            city: '<path d="M32 4L18 60M32 4l14 56M21 46h22M24 32h16M27 20h10M10 16h44"/>',
            gen: '<rect x="8" y="18" width="48" height="30"/><circle cx="24" cy="33" r="8"/><path d="M40 27h10M40 33h10M40 39h10M14 48v6M50 48v6"/>',
            bat: '<rect x="8" y="20" width="42" height="26"/><path d="M50 27h6v12h-6M18 33h8M22 29v8M34 33h8"/>',
            pdu: '<rect x="6" y="22" width="52" height="18"/><circle cx="18" cy="31" r="3"/><circle cx="32" cy="31" r="3"/><circle cx="46" cy="31" r="3"/><path d="M32 40v16"/>',
            srv: '<rect x="16" y="6" width="32" height="52"/><path d="M16 19h32M16 32h32M16 45h32"/><circle cx="22" cy="12" r="1.5"/><circle cx="22" cy="25" r="1.5"/><circle cx="22" cy="38" r="1.5"/><circle cx="22" cy="51" r="1.5"/>'
        };
        var LBL = { city: 'City power', gen: 'Backup generator', bat: 'Battery backup', spare: 'Spare battery', pdu: 'Power distribution' };
        var TIP = { bat: 'Also called a UPS. Keeps servers running in the seconds before generators start.', pdu: 'Also called a PDU. Splits power out to each server rack.' };
        function hint(t) { return ' <span class="hv-hint" tabindex="0" role="button" aria-label="What does this mean?">i<span class="hv-tip" role="tooltip">' + t + '</span></span>'; }
        var SIDES = {
            A: { t: 'CtrlS Rated-4 datacenter', h: 'Two independent power paths', ht: 'Called 2N: the whole power system is duplicated, so either path can carry the full load on its own.', paths: ['1', '2'], dt: '≈26 min', dth: 'Based on 99.995% design availability.' },
            B: { t: 'Typical Tier III datacenter', h: 'One active power path, with one spare battery', ht: 'Called N+1: one extra unit for some parts. Tier III keeps a second route on standby for planned maintenance, but it does not carry the load alongside the first, so a sudden failure on the active path can stop the servers.', paths: [''], dt: '≈1.6 hrs', dth: 'Based on 99.982% design availability, the Tier III standard.' }
        };
        var F = { A: {}, B: {} }, T = [];
        function size(o) { return Object.keys(o).length; }
        function stages(side, id) { return side === 'A' ? ['city', 'gen', 'bat', 'pdu'].map(function (k) { return k + id; }) : ['city', 'gen', 'bat', 'spare', 'pdu']; }
        function base(k) { return k.replace(/\d/g, ''); }
        function upPath(side, id) {
            var f = F[side];
            function g(k) { return !f[k]; }
            if (side === 'A') { return (g('city' + id) || g('gen' + id)) && g('bat' + id) && g('pdu' + id); }
            return (g('city') || g('gen')) && (g('bat') || g('spare')) && g('pdu');
        }
        function serversUp(side) { return SIDES[side].paths.some(function (id) { return upPath(side, id); }); }
        function isActive(side, k) {
            var f = F[side], b = base(k), id = k.replace(/\D/g, '');
            if (b === 'gen') { return !!f['city' + id] && !f[k]; }
            if (b === 'spare') { return !!f.bat && !f.spare; }
            if (side === 'A' && id === '2') { return !!(f.bat1 || f.pdu1); }
            return false;
        }
        function renderSide(side) {
            var S = SIDES[side], up = serversUp(side), started = size(F.A) + size(F.B) > 0;
            var html = '<h4 class="font-primary font-bold">' + S.t + '</h4><p class="sub font-secondary">' + S.h + hint(S.ht) + '</p><div class="hv-paths">';
            S.paths.forEach(function (id) {
                html += '<div class="hv-prow"><span class="pl font-secondary-bold">' + (id ? 'PATH ' + id : 'ONE PATH') + '</span>';
                stages(side, id).forEach(function (k) {
                    var b = base(k);
                    html += '<div class="hv-stage' + (F[side][k] ? ' off' : '') + (isActive(side, k) ? ' active' : '') + '"><svg viewBox="0 0 64 64" aria-hidden="true">' + (LI[b] || LI.bat) + '</svg><span class="font-secondary-bold">' + LBL[b] + (side === 'A' && id === '1' && TIP[b] ? hint(TIP[b]) : '') + '</span></div>';
                });
                html += '</div>';
            });
            html += '</div><div class="hv-srv font-secondary-bold' + (up ? (started ? ' on' : '') : ' down') + '"><svg viewBox="0 0 64 64" aria-hidden="true">' + LI.srv + '</svg>' + (up ? (started ? 'Servers stay on ✓' : 'Your servers: running') : 'Servers go down ✗') + '</div>';
            html += '<p class="hv-dfact font-secondary"><b class="font-primary">' + S.dt + '</b>expected downtime a year, by design' + hint(S.dth) + '</p>';
            $id('hvSide' + side).innerHTML = html;
            each($id('hvSide' + side).querySelectorAll('.hv-hint'), function (h) { h.addEventListener('click', function (e) { e.stopPropagation(); h.classList.toggle('open'); }); });
        }
        function renderLab() { renderSide('A'); renderSide('B'); }
        var RESULT = 'That\'s the Rated-4 difference: no single failure can take your servers down.';
        var STEPS = [
            ['city1', 'city', 'Step 1 of 3 · City power cuts out. Backup generators start automatically, so both datacenters keep running.'],
            ['bat1', 'bat', 'Step 2 of 3 · A battery backup fails. CtrlS moves everything to its second power path. The typical datacenter switches to its one spare battery. Both still running.'],
            ['pdu1', 'pdu', 'Step 3 of 3 · A power distribution unit fails. CtrlS still has a complete second path, so its servers stay on. The typical datacenter has no second path, so its servers go down.']
        ];
        var cap = $id('hvCap');
        function resetLab() { T.forEach(clearTimeout); T = []; F.A = {}; F.B = {}; cap.textContent = ''; renderLab(); }
        $id('hvReset').addEventListener('click', resetLab);
        drill.addEventListener('click', function () {
            drill.classList.remove('invite');
            resetLab();
            STEPS.forEach(function (s, i) {
                T.push(setTimeout(function () { F.A[s[0]] = true; F.B[s[1]] = true; cap.textContent = s[2]; renderLab(); }, 600 + i * 2600));
            });
            T.push(setTimeout(function () { cap.innerHTML = '<b class="font-secondary-bold" style="color:#46B946">' + RESULT + '</b>'; }, 600 + 3 * 2600 + 800));
        });
        renderLab();
    });

    /* ---------- 08 stories of leaders (old homepage section): word colour, video zoom, YouTube ---------- */
    function initStories(gsap, ScrollTrigger) {
        var heading = $id('animatedText'), overlay = $id('videoOverlay'), wrapper = $id('videoWrapper'), frame = $id('videoFrame'), playBtn = $id('playBtn');
        if (!document.querySelector('.top-section') || !heading || !overlay || !wrapper || !frame) { return; }
        gsap.registerPlugin(ScrollTrigger);
        /* Phones: the address bar showing/hiding changes the viewport height; don't recalculate (and re-pin) on that. */
        ScrollTrigger.config({ ignoreMobileResize: true });
        var REVEAL = '#reveal-after-zoom, #reveal-after-zoom-logos';

        /* one <span class="split-word"> per word of the heading (not the video thumbnail) */
        function splitWords(root) {
            var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
                acceptNode: function (n) {
                    if (overlay.contains(n)) { return NodeFilter.FILTER_REJECT; }
                    return n.nodeValue.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
                }
            });
            var list = [];
            while (walker.nextNode()) { list.push(walker.currentNode); }
            list.forEach(function (node) {
                var frag = document.createDocumentFragment();
                node.nodeValue.trim().split(/\s+/).forEach(function (word, i) {
                    if (i) { frag.appendChild(document.createTextNode(' ')); }
                    var w = document.createElement('span');
                    w.className = 'split-word';
                    w.style.display = 'inline-block';
                    w.style.position = 'relative';
                    w.style.color = '#d2d9d9';
                    w.textContent = word;
                    frag.appendChild(w);
                });
                node.parentNode.replaceChild(frag, node);
            });
        }

        var pin = gsap.timeline({ scrollTrigger: { trigger: '.top-section', start: 'top', end: '+=500', scrub: true, pin: true, anticipatePin: 1, markers: false } });
        pin.to({}, { duration: 0.5 });

        document.fonts.ready.then(function () {
            splitWords(heading);
            var tl = gsap.timeline({
                scrollTrigger: {
                    trigger: '#animatedText', start: 'top 80%', toggleActions: 'play none none none',
                    onLeaveBack: function () { gsap.set('.split-word', { color: '#d2d9d9' }); tl.pause(0); }
                }
            });
            tl.to('.split-word', { color: '#46b946', stagger: 0.15, ease: 'power2.out', duration: 0.8 });
            ScrollTrigger.refresh();
        });

        gsap.matchMedia().add({
            isMobile: '(max-width: 750px)',
            isTabPortrait: '(min-width: 768px) and (max-width: 1020px)',
            isTabLandscape: '(min-width: 1024px) and (max-width: 1190px)',
            isDesktop: '(min-width: 1195px)'
        }, function (ctx) {
            var c = ctx.conditions, isMobile = c.isMobile, isTabP = c.isTabPortrait, isTabL = c.isTabLandscape, isDesktop = c.isDesktop;
            /* The original design used looser heading lines (phones 6.8rem, portrait tablets 13rem, landscape tablets 10rem).
               front-page.php tightens them so the heading fits the section; the video thumbnail then sits higher by
               (lines of the first heading part) x (line-height difference). Add that back to the end position. */
            function leadShift(origRem) {
                var sp = heading.children[0];
                if (!sp) { return 0; }
                var remPx = parseFloat(getComputedStyle(document.documentElement).fontSize) || 10;
                var lh = parseFloat(getComputedStyle(sp).lineHeight);
                if (!lh) { return 0; }
                var lines = Math.round(sp.getBoundingClientRect().height / lh);
                return lines * (origRem - lh / remPx);
            }
            function settle(top, height, d1, d2) {
                gsap.to('.split-word', { opacity: 0, duration: 0, ease: 'power2.out', onComplete: function () {
                    gsap.to('#videoOverlay', { top: top, duration: d1, ease: 'power2.out', onComplete: function () {
                        gsap.to('.mobile-height-reduce', { height: height, duration: d2, ease: 'power2.out', onComplete: function () {
                            gsap.to(REVEAL, { opacity: 1, y: 0, duration: 0.1, ease: 'power2.out' });
                        } });
                    } });
                } });
            }
            function unsettle() {
                gsap.to(REVEAL, { opacity: 0, y: 20, duration: 0, ease: 'power2.in', onComplete: function () {
                    setTimeout(function () {
                        gsap.to('.mobile-height-reduce', { height: 'auto', duration: 0, ease: 'power2.in', onComplete: function () {
                            gsap.to('#videoOverlay', { top: '0rem', duration: 0.6, ease: 'power2.in', onComplete: function () {
                                gsap.to('.split-word', { opacity: 1, duration: 0.5, ease: 'power2.out' });
                            } });
                        } });
                    }, 150);
                } });
            }
            gsap.to('#videoOverlay', {
                top: '100%', yPercent: 10, scale: (isMobile || isTabP || isTabL) ? 2.5 : 8, duration: 0.5, ease: 'back.out(0)',
                onComplete: function () {
                    if (isMobile) { settle((-15 + leadShift(6.8)).toFixed(2) + 'rem', '20rem', 0.4, 0.4); }
                    if (isTabP) { settle((-12 + leadShift(13)).toFixed(2) + 'rem', '51rem', 0.6, 0.6); }
                    if (isTabL) { settle((-12 + leadShift(10)).toFixed(2) + 'rem', '51rem', 0.6, 0.6); }
                },
                scrollTrigger: {
                    trigger: '#animatedText', start: 'bottom center', toggleActions: 'play none none reverse',
                    onEnter: function () {
                        if (playBtn) { playBtn.classList.remove('pointer-events-none'); }
                        gsap.to('.split-word', { opacity: 0, duration: 0.5, ease: 'power2.out' });
                        if (isDesktop) { gsap.to(REVEAL, { opacity: 1, y: 0, duration: 0.4, delay: 0.3, ease: 'power2.out' }); }
                    },
                    onLeaveBack: function () {
                        if (playBtn) { playBtn.classList.add('pointer-events-none'); }
                        if (isDesktop) {
                            gsap.to('.split-word', { opacity: 1, duration: 0.5, ease: 'power2.out' });
                            gsap.to(REVEAL, { opacity: 0, y: 20, duration: 0.3, ease: 'power2.in' });
                        }
                        if (isMobile || isTabP || isTabL) { unsettle(); }
                    }
                }
            });
        });

        /* YouTube: click the zoomed thumbnail to play; stop when scrolled away */
        var ready = false;
        function ytCommand(func) {
            try { if (frame.contentWindow) { frame.contentWindow.postMessage(JSON.stringify({ event: 'command', func: func, args: [] }), '*'); } } catch (e) {}
        }
        function playVideo() {
            var src = frame.getAttribute('src');
            if (src.indexOf('autoplay=1') === -1) { frame.setAttribute('src', src.replace('autoplay=0', 'autoplay=1')); }
            ytCommand('playVideo');
        }
        function stopVideo() {
            ytCommand('stopVideo');
            frame.setAttribute('src', frame.getAttribute('src').replace('autoplay=1', 'autoplay=0'));
        }
        function showThumb(clickable) {
            wrapper.classList.add('hidden');
            overlay.classList.remove('hidden');
            overlay.style.opacity = 1;
            overlay.classList.toggle('pointer-events-none', !clickable);
            overlay.style.pointerEvents = clickable ? 'auto' : 'none';
        }
        ScrollTrigger.create({
            trigger: '#animatedText', start: 'bottom center',
            onEnter: function () { setTimeout(function () { ready = true; overlay.classList.remove('pointer-events-none'); overlay.style.pointerEvents = 'auto'; }, 750); }
        });
        overlay.addEventListener('click', function () {
            if (!ready) { return; }
            gsap.to(overlay, { opacity: 0, duration: 0.3, pointerEvents: 'none', onComplete: function () {
                overlay.classList.add('hidden');
                wrapper.classList.remove('hidden');
                gsap.to(wrapper, { opacity: 1, duration: 0.3, onComplete: playVideo });
            } });
        });
        ScrollTrigger.create({
            trigger: '#videoWrapper', start: 'top top', end: 'bottom top',
            onUpdate: function (self) {
                if (self.direction === 1 && self.progress >= 0.85 && !wrapper.classList.contains('hidden')) {
                    stopVideo();
                    gsap.to(wrapper, { opacity: 0, duration: 0.2, onComplete: function () { showThumb(ready); } });
                }
            }
        });
        ScrollTrigger.create({
            trigger: '#animatedText', start: 'bottom center', toggleActions: 'play none reverse none',
            onLeaveBack: function () {
                stopVideo();
                gsap.to(wrapper, { opacity: 0, duration: 0, onComplete: function () { showThumb(false); ready = false; } });
            }
        });
        pin.to({}, { duration: 1 });

        /* client logos: slick slider on small screens (only if jQuery + slick are on the page) */
        var jq = window.jQuery;
        if (jq && jq.fn && jq.fn.slick) {
            var logos = jq('.mobile-only-slider');
            if (window.innerWidth > 820) {
                if (logos.hasClass('slick-initialized')) { logos.slick('unslick'); }
            } else if (!logos.hasClass('slick-initialized')) {
                logos.slick({ slidesToShow: 3, slidesToScroll: 1, infinite: true, arrows: false, dots: false, autoplay: true, autoplaySpeed: 2000, speed: 300, mobileFirst: true, centerPadding: '2rem', responsive: [{ breakpoint: 820, settings: 'unslick' }] });
            }
        }
    }
    run('stories', function () {
        if (!document.querySelector('.top-section') || !jsBase) { return; }
        import(jsBase + 'lnFyu4_TL5bX.js').then(function (m) {
            run('stories', function () { initStories(m.g, m.S); });
        }).catch(function (err) { if (window.console) { console.error('[home] stories: GSAP chunk not loaded', err); } });
    });

    /* ---------- 10 certifications & awards: auto-scrolling carousel ---------- */
    run('awards', function () {
        var car = $id('hvAwards');
        if (!car) { return; }
        var track = car.querySelector('.hv-aw-track'), dots = [].slice.call(car.querySelectorAll('.hv-aw-dots button'));
        var n = dots.length, cur = 0, timer = null;
        if (!track || n < 2) { return; }
        function go(i) {
            cur = (i + n) % n;
            track.style.transform = 'translateX(' + (-100 * cur) + '%)';
            each(dots, function (d, j) { d.setAttribute('aria-current', j === cur ? 'true' : 'false'); });
        }
        function stop() { if (timer) { clearInterval(timer); timer = null; } }
        function play() { if (reduce) { return; } stop(); timer = setInterval(function () { go(cur + 1); }, 2200); }
        each(dots, function (d, j) { d.addEventListener('click', function () { go(j); play(); }); });
        car.addEventListener('mouseenter', stop);
        car.addEventListener('mouseleave', play);
        car.addEventListener('focusin', stop);
        car.addEventListener('focusout', play);
        document.addEventListener('visibilitychange', function () { if (document.hidden) { stop(); } else { play(); } });
        go(0);
        play();
    });

    /* ---------- 11 resources tabs ---------- */
    run('resources', function () {
        var tabs = document.querySelectorAll('#hvResTabs [role=tab]');
        if (!tabs.length) { return; }
        hvTabs(tabs, function (i) { each(tabs, function (t, j) { var p = $id(t.getAttribute('aria-controls')); if (p) { p.hidden = j !== i; } }); });
    });

    /* ---------- Impact (kept from the previous homepage): timeline + parallax, using the site's GSAP ---------- */
    function impactAnimations() {
        var g = window.gsap;
        if (!g || impactAnimations.done) { return; }
        impactAnimations.done = true;
        var tl = document.querySelector('#sustainability .time-line-years'), lis = tl ? tl.querySelectorAll('li') : [];
        if (lis.length && g.matchMedia) {
            g.matchMedia().add({ isMobile: '(max-width: 1185px)', isDesktop: '(min-width: 1186px)' }, function (ctx) {
                var mobile = ctx.conditions.isMobile;
                each(lis, function (li, i) {
                    g.from(li, {
                        opacity: 0, y: -30, duration: 0.6, ease: 'power2.out', delay: i * 0.2,
                        scrollTrigger: { trigger: tl, start: 'top 80%', end: 'bottom 20%', toggleActions: 'play play play reverse' },
                        onComplete: function () { if (mobile) { g.set(li, { top: '50%', yPercent: 50, position: 'relative' }); } }
                    });
                });
            });
        }
        if (document.querySelector('#sustainability .image-parallax')) {
            [{ s: '.silhoutte', x: -20 }, { s: '.back', x: -50 }, { s: '.middle', x: -80 }, { s: '.front', x: -110 }].forEach(function (o) {
                g.to('#sustainability .image-parallax ' + o.s, { x: o.x, scrollTrigger: { trigger: '#sustainability .image-parallax', start: 'top 80%', end: 'bottom 20%', scrub: 1.5, toggleActions: 'play none none reverse' } });
            });
        }
    }
    run('impact', function () {
        if (window.gsap) { impactAnimations(); return; }
        document.addEventListener('DOMContentLoaded', function () { run('impact', impactAnimations); });
        window.addEventListener('load', function () { run('impact', impactAnimations); });
    });
})();
