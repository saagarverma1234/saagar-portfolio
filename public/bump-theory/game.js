/* Bump Theory: 1 Ball -> 10,000. Game: rendering, input, sound, levels, sharing. */
(function () {
  'use strict';
  var S = window.BTSim, BL = window.BTLevels, LEVELS = BL.levels;
  var W = S.W, H = S.H, DT = S.DT, R = S.R;
  var URL_BASE = 'https://saagarverma.com/bump-theory/';
  var PAL = ['#ffffff', '#33d9ff', '#9ef040', '#9e73ff', '#ff5494', '#ffcc33', '#ff8c2e', '#ff4d4d'];
  var PAL_RGB = PAL.map(function (h) { return [parseInt(h.substr(1, 2), 16) / 255, parseInt(h.substr(3, 2), 16) / 255, parseInt(h.substr(5, 2), 16) / 255]; });
  var GATE_N = [2, 3, 4, 5, 10];
  var $ = function (id) { return document.getElementById(id); };
  var qs = new URLSearchParams(location.search);

  /* ---------------- storage (never required) ---------------- */
  var save = { stars: [], best: [], muted: false, sbest: 0, v: 0, daily: null };
  try { var raw = window.localStorage.getItem('bt1'); if (raw) { var o = JSON.parse(raw); if (o && typeof o === 'object') for (var k in save) if (o[k] !== undefined) save[k] = o[k]; } } catch (e) { /* private mode etc. */ }
  function persist() { try { window.localStorage.setItem('bt1', JSON.stringify(save)); } catch (e) { /* ignore */ } }
  // 15 Nov 2026: 24 -> 36 levels, new ones slotted in between. Move old stars/bests to the same level's new position.
  if (save.v < 2) {
    var ns = [], nb = [];
    BL.ORDER_V1.forEach(function (bi, p) { var np = BL.ORDER.indexOf(bi); if (np >= 0) { if (save.stars[p]) ns[np] = save.stars[p]; if (save.best[p]) nb[np] = save.best[p]; } });
    save.stars = ns; save.best = nb; save.v = 2; persist();
  }
  /* daily challenge: UTC day, same level for everyone */
  function today() { return Math.floor(Date.now() / 864e5); }
  function dayLabel(day) { var d = new Date(day * 864e5); return ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'][d.getUTCMonth()] + ' ' + d.getUTCDate(); }
  function dailyInfo() { var d = save.daily || {}, t = today(); return { streak: d.last >= t - 1 ? d.streak || 0 : 0, doneToday: d.last === t }; }
  var fails = {};
  /* early levels (1-10) offer the hint after 2 misses, later ones after 3 (18 Nov: level 6 won only 51% of tries, 31% fewer players reached 6 than 5) */
  function stuckAt(i) { return i === 5 ? 1 : i < 10 ? 2 : 3; }  /* 19 Nov: level 6 (Tap to turn) still lost a third of players, hint after the FIRST miss */
  function starsOf(i) { return save.stars[i] | 0; }
  function unlocked(i) { return i === 0 || starsOf(i - 1) > 0 || starsOf(i) > 0; }

  function fmt(n) {
    n = Math.round(n);
    if (n < 1e12) return n.toLocaleString('en-US');
    if (n >= 1e300) return '10^300 (max!)';
    if (n >= 1e21) { var e = Math.floor(Math.log10(n) + 1e-9), m = (n / Math.pow(10, e)).toFixed(2); return (m === '1.00' ? '' : m + ' x ') + '10^' + e; }
    var u = [[1e18, ' quintillion'], [1e15, ' quadrillion'], [1e12, ' trillion']];
    for (var i = 0; i < u.length; i++) if (n >= u[i][0]) return (n / u[i][0]).toFixed(2) + u[i][1];
    return String(n);
  }
  function gateLab(n) { return 'x' + (n === 1e6 ? '1M' : n === 1e12 ? '1T' : n === 1000 ? '1K' : n); }
  function toast(msg) { var t = $('toast'); t.textContent = msg; t.classList.add('show'); clearTimeout(toast.h); toast.h = setTimeout(function () { t.classList.remove('show'); }, 1800); }

  /* ---------------- sound (WebAudio, made only after a user tap) ---------------- */
  var Snd = {
    ctx: null, out: null, bufs: {}, last: {}, muted: !!save.muted,
    init: function () {
      if (this.ctx) { if (this.ctx.state === 'suspended' && !document.hidden) this.ctx.resume(); return; }
      var C = window.AudioContext || window.webkitAudioContext; if (!C) return;
      var ctx; try { ctx = new C(); } catch (e) { return; }
      this.ctx = ctx;
      var comp = ctx.createDynamicsCompressor(); comp.threshold.value = -16; comp.ratio.value = 6; comp.connect(ctx.destination);
      var master = ctx.createGain(); master.gain.value = this.muted ? 0 : 0.7; master.connect(comp); this.master = master;
      var verb = ctx.createConvolver(), len = ctx.sampleRate * 1.8 | 0, ir = ctx.createBuffer(2, len, ctx.sampleRate);
      for (var ch = 0; ch < 2; ch++) { var d = ir.getChannelData(ch); for (var i = 0; i < len; i++) d[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / len, 3); }
      verb.buffer = ir; var wet = ctx.createGain(); wet.gain.value = 0.22; verb.connect(wet); wet.connect(master); this.verb = verb;
      // C major pentatonic, 3 octaves from C4
      var semis = [0, 2, 4, 7, 9, 12, 14, 16, 19, 21, 24, 26, 28, 31, 33, 36];
      var sr = ctx.sampleRate, self = this;
      function mk(dur, fn) { var n = sr * dur | 0, b = ctx.createBuffer(1, n, sr), x = b.getChannelData(0); for (var i = 0; i < n; i++) x[i] = fn(i / sr) * Math.min(1, i / (sr * 0.002)); return b; }
      this.bufs.mar = semis.map(function (s) {
        var f = 261.63 * Math.pow(2, s / 12), w = 2 * Math.PI * f;
        return mk(0.9, function (t) { return 0.6 * Math.sin(w * t) * Math.exp(-6 * t) + 0.22 * Math.sin(4 * w * t) * Math.exp(-24 * t) + 0.08 * Math.sin(10 * w * t) * Math.exp(-60 * t); });
      });
      this.bufs.bell = semis.map(function (s) {
        var f = 523.25 * Math.pow(2, s / 12), w = 2 * Math.PI * f;
        return mk(1.4, function (t) { return 0.45 * Math.sin(w * t) * Math.exp(-3 * t) + 0.22 * Math.sin(2.76 * w * t) * Math.exp(-6 * t) + 0.1 * Math.sin(5.4 * w * t) * Math.exp(-11 * t); });
      });
      this.bufs.thud = [mk(0.35, function (t) { return 0.8 * Math.sin(2 * Math.PI * (55 + 60 * Math.exp(-14 * t)) * t) * Math.exp(-9 * t); })];
      self.ready = true;
    },
    play: function (kind, idx, vol, when) {
      if (!this.ready || this.muted || document.hidden) return;
      var ctx = this.ctx, set = this.bufs[kind]; if (!set) return;
      idx = Math.max(0, Math.min(set.length - 1, idx | 0));
      var src = ctx.createBufferSource(); src.buffer = set[idx];
      var g = ctx.createGain(); g.gain.value = vol;
      src.connect(g); g.connect(this.master); g.connect(this.verb);
      src.start(ctx.currentTime + (when || 0));
    },
    gate: function (key, minGap) {
      var now = performance.now(); if (now - (this.last[key] || 0) < minGap) return false; this.last[key] = now; return true;
    },
    setMuted: function (m) { this.muted = m; if (this.master) this.master.gain.value = m ? 0 : 0.7; }
  };

  /* ---------------- canvas + renderers ---------------- */
  var stage = $('stage'), cv = $('cv2d'), cg = $('cvgl'), ctx = cv.getContext('2d');
  var view = { w: 1, h: 1, dpr: 1, s: 1, ox: 0, oy: 0 }, quality = 2, qMax = 2;
  function layout() {
    var r = stage.getBoundingClientRect();
    var dpr = Math.min(window.devicePixelRatio || 1, quality >= 2 ? 2 : quality === 1 ? 1.5 : 1);
    view.w = r.width; view.h = r.height; view.dpr = dpr;
    cam.fit = Math.min(r.width / W, r.height / H);
    applyCam();
    cv.width = Math.round(r.width * dpr); cv.height = Math.round(r.height * dpr);
    cg.width = cv.width; cg.height = cv.height;
    if (gl) gl.viewport(0, 0, cg.width, cg.height);
    $('hud').style.top = Math.round((r.height - H * cam.fit) / 2 + 4) + 'px';
  }
  /* 18 Dec (player 13 Dec: "You can't scroll in sandbox mode"): the sandbox board zooms (wheel, pinch) and pans (two fingers, or one finger on empty board when zoomed).
     Levels and the menu always use the plain fit view (z = 1). */
  var cam = { fit: 1, z: 1, x: 0, y: 0 }, CAM_MAX = 4;
  function applyCam() {
    var sb = typeof G !== 'undefined' && G.mode === 'sandbox';
    if (!sb) { cam.z = 1; cam.x = 0; cam.y = 0; }
    var s = cam.fit * cam.z, cw = W * s, ch = H * s;
    cam.x = cw <= view.w ? 0 : Math.max(view.w - cw, Math.min(0, cam.x));
    cam.y = ch <= view.h ? 0 : Math.max(view.h - ch, Math.min(0, cam.y));
    view.s = s;
    view.ox = cw <= view.w ? (view.w - cw) / 2 : cam.x;
    view.oy = ch <= view.h ? (view.h - ch) / 2 : cam.y;
  }
  /* zoom by factor f keeping the board point under client (cx, cy) fixed */
  function zoomAt(cx, cy, f) {
    var r = stage.getBoundingClientRect(), px = cx - r.left, py = cy - r.top;
    var wx = (px - view.ox) / view.s, wy = (py - view.oy) / view.s;
    cam.z = Math.max(1, Math.min(CAM_MAX, cam.z * f));
    var s = cam.fit * cam.z;
    cam.x = px - wx * s; cam.y = py - wy * s;
    applyCam();
  }
  function resetCam() { cam.z = 1; cam.x = 0; cam.y = 0; applyCam(); }
  // in-app browsers (Instagram, Facebook) report 100vh taller than what is visible: size the app to the real viewport
  function setAppH() {
    var a = document.activeElement;
    if (a && /INPUT|TEXTAREA/.test(a.tagName)) return; // keyboard open: keep the board size
    var h = window.innerHeight;
    if (h > 0) document.querySelector('.app').style.setProperty('--app-h', h + 'px');
  }
  setAppH();
  window.addEventListener('resize', setAppH);
  window.addEventListener('orientationchange', function () { setTimeout(setAppH, 300); });
  if (window.visualViewport) window.visualViewport.addEventListener('resize', setAppH);

  var gl = null, glp = null, glbuf = null, gldata = null, glLoc = {};
  function initGL() {
    if (qs.has('nogl')) return;
    try { gl = cg.getContext('webgl', { alpha: true, premultipliedAlpha: true, antialias: false, depth: false, stencil: false, powerPreference: 'high-performance' }); } catch (e) { gl = null; }
    if (!gl) return;
    var vs = 'attribute vec4 a; uniform vec4 u_t; uniform float u_ps; uniform vec3 u_pal[8]; varying vec3 v_c;' +
      'void main(){ gl_Position = vec4(a.x*u_t.x+u_t.z, a.y*u_t.y+u_t.w, 0.0, 1.0); gl_PointSize = a.z*u_ps; v_c = u_pal[int(a.w+0.5)]; }';
    var fs = 'precision mediump float; varying vec3 v_c; uniform float u_core;' +
      'void main(){ vec2 d = gl_PointCoord*2.0-1.0; float r = length(d); if (r > 1.0) discard;' +
      ' float core = 1.0 - smoothstep(u_core*0.82, u_core, r); float gl2 = (1.0-r); gl2 = gl2*gl2*0.42;' +
      ' vec3 col = mix(v_c, vec3(1.0), core*0.45*max(0.0, 1.0 - r/(u_core*0.7)));' +
      ' float al = max(core, gl2); gl_FragColor = vec4(col*al, al); }';
    function sh(t, src) { var s = gl.createShader(t); gl.shaderSource(s, src); gl.compileShader(s); if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) throw new Error(gl.getShaderInfoLog(s)); return s; }
    try {
      glp = gl.createProgram(); gl.attachShader(glp, sh(gl.VERTEX_SHADER, vs)); gl.attachShader(glp, sh(gl.FRAGMENT_SHADER, fs)); gl.linkProgram(glp);
      if (!gl.getProgramParameter(glp, gl.LINK_STATUS)) throw new Error('link');
    } catch (e) { gl = null; return; }
    gl.useProgram(glp);
    glLoc.a = gl.getAttribLocation(glp, 'a'); glLoc.t = gl.getUniformLocation(glp, 'u_t'); glLoc.ps = gl.getUniformLocation(glp, 'u_ps');
    glLoc.core = gl.getUniformLocation(glp, 'u_core'); glLoc.pal = gl.getUniformLocation(glp, 'u_pal');
    var pal = []; PAL_RGB.forEach(function (c) { pal.push(c[0], c[1], c[2]); }); gl.uniform3fv(glLoc.pal, new Float32Array(pal));
    glbuf = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, glbuf);
    gl.enableVertexAttribArray(glLoc.a); gl.vertexAttribPointer(glLoc.a, 4, gl.FLOAT, false, 0, 0);
    gl.enable(gl.BLEND); gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
    gl.clearColor(0, 0, 0, 0);
    cg.addEventListener('webglcontextlost', function (e) { e.preventDefault(); gl = null; }, false);
  }

  // 2D fallback sprites
  var sprites = null;
  function makeSprites() {
    sprites = PAL.map(function (c) {
      var s = 48, o = document.createElement('canvas'); o.width = o.height = s; var x = o.getContext('2d');
      var g = x.createRadialGradient(s / 2, s / 2, 0, s / 2, s / 2, s / 2);
      g.addColorStop(0, '#fff'); g.addColorStop(0.2, c); g.addColorStop(0.36, c); g.addColorStop(0.42, c + '66'); g.addColorStop(1, c + '00');
      x.fillStyle = g; x.fillRect(0, 0, s, s); return o;
    });
  }

  var glowMul = [1.25, 1.9, 2.6];
  function drawBalls(sim, alpha) {
    var n = sim ? sim.n : 0;
    if (gl) {
      gl.clear(gl.COLOR_BUFFER_BIT);
      if (!n) return;
      if (!gldata || gldata.length < n * 4) gldata = new Float32Array(Math.max(n, 2048) * 4 * 1.5 | 0);
      var X = sim.x, Y = sim.y, PX = sim.px, PY = sim.py, Wt = sim.w, Cl = sim.col, d = gldata, gm = glowMul[quality], base = 2 * R * gm;
      for (var i = 0, j = 0; i < n; i++, j += 4) {
        d[j] = PX[i] + (X[i] - PX[i]) * alpha; d[j + 1] = PY[i] + (Y[i] - PY[i]) * alpha;
        var w = Wt[i]; d[j + 2] = w > 1 ? base * (1 + Math.min(1.4, Math.log(w) * 0.16)) : base; d[j + 3] = Cl[i];
      }
      gl.bindBuffer(gl.ARRAY_BUFFER, glbuf);
      gl.bufferData(gl.ARRAY_BUFFER, d.subarray(0, n * 4), gl.DYNAMIC_DRAW);
      gl.uniform4f(glLoc.t, 2 * view.s / view.w, -2 * view.s / view.h, 2 * view.ox / view.w - 1, 1 - 2 * view.oy / view.h);
      gl.uniform1f(glLoc.ps, view.s * view.dpr);
      gl.uniform1f(glLoc.core, 1 / gm);
      gl.drawArrays(gl.POINTS, 0, n);
    } else if (n) {
      if (!sprites) makeSprites();
      var gm2 = glowMul[quality], sz = 2 * R * gm2 * 1.15;
      for (var k = 0; k < n; k++) {
        var x = sim.px[k] + (sim.x[k] - sim.px[k]) * alpha, y = sim.py[k] + (sim.y[k] - sim.py[k]) * alpha;
        var s2 = sim.w[k] > 1 ? sz * (1 + Math.min(1.4, Math.log(sim.w[k]) * 0.16)) : sz;
        ctx.drawImage(sprites[sim.col[k]], x - s2 / 2, y - s2 / 2, s2, s2);
      }
    }
  }

  /* ---------------- game state ---------------- */
  var G = {
    mode: 'menu',          // menu | level | sandbox
    phase: 'edit',         // edit | run | result
    li: 0, L: null, fixed: [], placed: [], sim: null, acc: 0, previewT: 0,
    sel: null, hint: false, recycle: true, lastCount: 1, attract: null, bursts: []
  };
  function allItems() { return G.fixed.concat(G.placed); }
  function invKey(d) { return d.t === 'gate' ? 'gate' + d.n : d.t; }
  function invLeft(key) {
    if (G.mode === 'sandbox') return Infinity;
    var inv = G.L.inv, total = 0;
    for (var i = 0; i < inv.length; i++) if (invKey(inv[i]) === key) total += inv[i].c;
    for (var j = 0; j < G.placed.length; j++) if (invKey(G.placed[j]) === key) total--;
    return total;
  }
  function zones() { return G.mode === 'sandbox' ? null : G.L.zones; }
  function dropPt() { return G.mode === 'sandbox' ? { x: W / 2, y: 200 } : G.L.drop; }

  function loadLevel(i, dailyL) {
    i = Math.max(0, Math.min(LEVELS.length - 1, i | 0));
    G.daily = !!dailyL;
    G.mode = 'level'; G.li = i; G.L = dailyL || LEVELS[i]; G.phase = 'edit'; G.sim = null; G.hint = false; G.sel = null;
    G.fixed = G.L.fixed.map(function (d) { return S.makeItem(d, true); });
    G.placed = [];
    G.fixed.forEach(function (it) { S.pose(it, 0); });
    hideAll(); $('bHint').hidden = false; $('bHint').classList.remove('on'); setNav(true);
    $('ttl').innerHTML = G.daily ? '<small>DAILY · ' + dayLabel(G.L.day) + '</small><span>' + esc(G.L.name) + '</span>' : '<small>LEVEL ' + (i + 1) + '</small><span>' + esc(G.L.name) + '</span>';
    showTip(G.daily ? 'Daily challenge: the same puzzle for everyone today. ' + G.L.tip : i === 0 ? 'Drag x2 under the ball, then tap DROP' : G.L.tip);
    if (!G.daily && G.L.missTip && (fails[i] || 0) >= 1) showTip(G.L.missTip);  /* 29 Nov: one-line tip after the first miss */
    if (!G.daily && (fails[i] || 0) >= stuckAt(i)) { G.hint = true; $('bHint').classList.add('on'); }
    buildTray(); updateHud(true);
    try { history.replaceState(null, '', G.daily ? '?daily' : '?level=' + (i + 1)); } catch (e) { /* file:// etc. */ }
  }
  function loadDaily() { var L = BL.daily(today()); loadLevel(L.pos, L); }
  function loadSandbox() {
    G.mode = 'sandbox'; G.L = null; G.phase = 'run'; G.hint = false; G.sel = null; resetCam();
    G.fixed = []; G.placed = [];
    G.sim = new S.Sim(G.placed.slice(), { alloc: 14000, cap: 14000, recycle: G.recycle, recycleMax: 1e300, seed: (Math.random() * 1e9) | 0, tmax: 1e9 });
    hideAll(); $('bHint').hidden = true; setNav(true);
    $('ttl').innerHTML = '<small>SANDBOX</small><span>No limits</span>';
    showTip('Build anything, then tap DROP');
    buildTray(); updateHud(true);
    try { history.replaceState(null, '', '?sandbox=1'); } catch (e) { /* ignore */ }
  }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function hideAll() { resetCam(); $('menu').hidden = true; $('levels').hidden = true; $('result').hidden = true; $('modal').hidden = true; G.attract = null; $('tray').style.visibility = ''; }
  function showTip(t) { var e = $('tip'); e.textContent = t; e.classList.toggle('hide', !t); $('hud').classList.toggle('tipping', !!t); }
  // header: "< Games" link on the menu, "<" back-to-menu button in a level or the sandbox
  function firstAction() { if (!(G.mode === 'level' && G.li === 0 && !G.placed.length)) showTip(''); }
  function setNav(inGame) {
    var b = $('bBack');
    b.classList.toggle('icon', inGame); b.setAttribute('aria-label', inGame ? 'Back to menu' : 'All games');
    $('bLevels').hidden = !inGame;
  }
  function goMenu() {
    hideAll(); G.mode = 'menu'; G.phase = 'edit'; G.sel = null; G.hint = false;
    $('bHint').hidden = true; setNav(false);
    $('ttl').innerHTML = '<span>1 Ball → 10,000</span>';
    $('playLab').textContent = save.stars.some(function (s) { return s > 0; }) ? 'Continue' : 'Play';
    menuDaily();
    $('menu').hidden = false; $('tray').style.visibility = 'hidden'; showTip('');
    startAttract(); updateHud(true);
    try { history.replaceState(null, '', location.pathname); } catch (e) { /* ignore */ }
  }
  function menuDaily() {
    var di = dailyInfo(), sk = $('dailySk');
    sk.textContent = di.streak || ''; sk.hidden = !di.streak;
    $('bDaily').classList.toggle('done', di.doneToday);
    $('bDaily').setAttribute('aria-label', 'Daily challenge' + (di.doneToday ? ', done today' : '') + (di.streak ? ', ' + di.streak + '-day streak' : ''));
  }
  function nudges() {
    var l1 = G.mode === 'level' && G.li === 0 && G.phase === 'edit' && starsOf(0) === 0;
    var chip = $('inv').querySelector('.chip[data-t]');
    if (chip) chip.classList.toggle('nudge', l1 && !G.placed.length);
    $('bDrop').classList.toggle('nudge', l1 && G.placed.length > 0);
  }

  function syncSandboxItems() { if (G.mode === 'sandbox' && G.sim) G.sim.setItems(allItems()); }

  /* ---------------- tray ---------------- */
  function trayTypes() {
    if (G.mode === 'sandbox') return [{ t: 'gate', n: 2 }, { t: 'gate', n: 3 }, { t: 'gate', n: 5 }, { t: 'gate', n: 10 }, { t: 'wall' }, { t: 'bump' }, { t: 'peg' },
      { t: 'gate', n: 25 }, { t: 'gate', n: 100 }, { t: 'gate', n: 1000 }, { t: 'gate', n: 1e6 }, { t: 'gate', n: 1e12 }];
    var seen = {}, out = [];
    G.L.inv.forEach(function (d) { var k = invKey(d); if (!seen[k]) { seen[k] = 1; out.push({ t: d.t, n: d.n }); } });
    return out;
  }
  function chipInner(d) {
    if (d.t === 'gate') return '<div class="gate" style="color:' + PAL[S.GATE_COL[d.n]] + '">' + gateLab(d.n) + '</div>';
    return '<div class="' + d.t + '"></div>';
  }
  function buildTray() {
    var inv = $('inv'); inv.innerHTML = ''; inv.scrollLeft = 0; inv.classList.toggle('scroll', G.mode === 'sandbox'); $('tray').classList.toggle('pg', G.mode === 'sandbox');
    trayTypes().forEach(function (d) {
      var b = document.createElement('div'); b.className = 'chip'; b.dataset.t = d.t; if (d.n) b.dataset.n = d.n;
      b.setAttribute('role', 'button'); b.setAttribute('aria-label', d.t === 'gate' ? 'x' + d.n + ' gate' : d.t === 'bump' ? 'bumper' : d.t);
      b.innerHTML = chipInner(d) + '<span class="cnt"></span>';
      b.addEventListener('pointerdown', function (e) { trayDown(e, d); });
      inv.appendChild(b);
    });
    if (G.mode === 'sandbox') {
      var t = document.createElement('div'); t.className = 'chip toggle' + (G.recycle ? ' on' : ''); t.id = 'tRecycle'; t.setAttribute('role', 'button');
      t.textContent = 'Recycle'; t.addEventListener('click', function () { G.recycle = !G.recycle; if (G.sim) G.sim.recycle = G.recycle; t.classList.toggle('on', G.recycle); });
      inv.insertBefore(t, inv.firstChild);
    }
    refreshTray(); trayEdges();
  }
  /* 14 Dec (player: "You can't scroll in sandbox mode"): the sandbox tray swipes sideways; up = pick the piece up. Faded edges show there is more. */
  function trayEdges() {
    var v = $('inv'), m = v.scrollWidth - v.clientWidth;
    v.classList.toggle('moreL', m > 4 && v.scrollLeft > 4); v.classList.toggle('moreR', m > 4 && v.scrollLeft < m - 4);
  }
  $('inv').addEventListener('scroll', trayEdges, { passive: true });
  window.addEventListener('resize', trayEdges);
  $('inv').addEventListener('wheel', function (e) {
    var v = $('inv'); if (v.scrollWidth <= v.clientWidth + 4) return;
    e.preventDefault(); v.scrollLeft += Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
  }, { passive: false });
  function refreshTray() {
    if (G.placed.length && G.mode === 'level') showTip('');
    var chips = $('inv').querySelectorAll('.chip[data-t]');
    for (var i = 0; i < chips.length; i++) {
      var c = chips[i], key = c.dataset.t === 'gate' ? 'gate' + c.dataset.n : c.dataset.t, left = invLeft(key);
      c.querySelector('.cnt').textContent = left === Infinity ? '∞' : left;
      c.classList.toggle('empty', left <= 0);
    }
    var drop = $('bDrop');
    if (G.mode === 'sandbox') { drop.textContent = 'DROP'; drop.classList.remove('stop'); }
    else if (G.phase === 'edit') { drop.textContent = 'DROP'; drop.classList.remove('stop'); }
    else { drop.textContent = 'STOP'; drop.classList.add('stop'); }
    nudges();
  }

  /* ---------------- HUD ---------------- */
  var hudCount = -1;
  function curCount() { return G.sim ? G.sim.count : 1; }
  function updateHud(force) {
    var c = curCount();
    if (c === hudCount && !force) return;
    var prev = hudCount; hudCount = c;
    $('cnt').textContent = fmt(c);
    $('from').textContent = c > 1 ? (G.sim && G.sim.drops > 1 ? fmt(G.sim.drops) + ' →' : '1 →') : '';
    if (prev > 0 && Math.floor(Math.log10(Math.max(1, c))) > Math.floor(Math.log10(Math.max(1, prev))) && c >= 10) {
      var n = $('num'); n.classList.remove('pop'); void n.offsetWidth; n.classList.add('pop');
      if (G.attract === null && Snd.gate('mile', 250)) { var b = 7 + Math.min(5, Math.floor(Math.log10(c))); Snd.play('bell', b, 0.35); Snd.play('bell', b + 2, 0.3, 0.07); Snd.play('bell', b + 4, 0.3, 0.14); }
    }
    var sub = $('sub'), hud = $('hud');
    if (G.mode === 'level') {
      var st = G.L.stars, got = 0; for (var i = 0; i < 3; i++) if (c >= st[i]) got++;
      sub.innerHTML = 'TARGET ' + fmt(st[0]) + ' <span class="stars">' + [0, 1, 2].map(function (k) { return '<i class="' + (k < got ? 'on' : '') + '"></i>'; }).join('') + '</span>';
      hud.classList.toggle('win', got > 0 && G.phase !== 'edit');
    } else if (G.mode === 'sandbox') {
      sub.textContent = 'SANDBOX · ' + fmt(G.sim ? G.sim.n : 0) + ' ON SCREEN';
      hud.classList.remove('win');
    } else { sub.textContent = ''; hud.classList.remove('win'); }
  }

  /* ---------------- run / result ---------------- */
  function drop() {
    Snd.init();
    if (G.mode === 'sandbox') {
      if (!G.sim) return;
      if (!G.sim.drop(W / 2 + (Math.random() - 0.5) * 6, 200, 0, 0)) toast('Too many balls on screen');
      showTip(''); return;
    }
    if (G.phase !== 'edit') { stopRun(); return; }
    G.sim = new S.Sim(allItems(), { alloc: 20000, seed: G.L.seed || 7 });
    G.sim.drop(G.L.drop.x, G.L.drop.y, 0, 0);
    G.phase = 'run'; G.acc = 0; G.sel = null; G.hint = false; $('bHint').classList.remove('on');
    showTip(''); refreshTray(); updateHud(true);
    Snd.play('mar', 9, 0.25);
  }
  function stopRun() {
    G.sim = null; G.phase = 'edit'; $('result').hidden = true; $('tray').style.visibility = '';
    G.allItemsReset();
    refreshTray(); updateHud(true);
    if (G.mode === 'level' && !G.daily && G.L && G.L.missTip && (fails[G.li] || 0) >= 1) showTip(G.L.missTip);
  }
  G.allItemsReset = function () { allItems().forEach(function (it) { it.flash = 0; it.hits = 0; S.pose(it, 0); }); };

  function finish() {
    G.phase = 'result';
    var c = G.sim.count, st = G.L.stars, got = 0; for (var i = 0; i < 3; i++) if (c >= st[i]) got++;
    var i0 = G.li, prevStars = G.daily ? 0 : starsOf(i0), newBest = !G.daily && c > (save.best[i0] || 0), streak = 0;
    if (G.daily) {
      if (got > 0) { var dd = save.daily || {}, t = today(); if (dd.last !== t) { dd.streak = dd.last === t - 1 ? (dd.streak || 0) + 1 : 1; dd.last = t; } dd.best = Math.max(dd.best || 0, dd.streak); save.daily = dd; }
      streak = dailyInfo().streak;
    } else {
      if (got > prevStars) save.stars[i0] = got;
      if (newBest) save.best[i0] = c;
      if (got > 0) fails[i0] = 0; else fails[i0] = (fails[i0] || 0) + 1;
    }
    persist();
    G.lastResult = { count: c, stars: got, level: i0, daily: G.daily, day: G.L.day, name: G.L.name, streak: streak };
    setTimeout(function () {
      if (G.phase !== 'result') return;
      var card = $('rcard'); card.classList.toggle('win', got > 0);
      var ss = $('rstars').children; for (var k = 0; k < 3; k++) ss[k].classList.remove('on');
      $('rnum').textContent = fmt(c);
      var stuck = !G.daily && got === 0 && (fails[i0] || 0) >= stuckAt(i0);
      $('rlab').textContent = got > 0 ? (got === 3 ? 'Perfect! ' : '') + 'Balls from 1 ball' + (newBest && prevStars ? ' · new best' : '') + (G.daily && streak > 1 ? ' · ' + streak + '-day streak' : '') + (got < 3 ? ' · 3 stars at ' + fmt(st[2]) : '') + (G.daily ? ' · new puzzle tomorrow' : '')
        : stuck ? 'Target ' + fmt(st[0]) + '. Stuck? The hint shows one good layout.' : 'Target ' + fmt(st[0]) + '. Move things and try again!';
      var canNext = !G.daily && (got > 0 || starsOf(i0) > 0) && i0 < LEVELS.length - 1;
      G.nextAct = G.daily ? (got > 0 ? 'play' : 'retry') : canNext ? 'next' : (got > 0 ? 'levels' : stuck ? 'hint' : 'retry');
      $('nextLab').textContent = G.nextAct === 'play' ? 'Play levels' : canNext ? 'Next level' : got > 0 ? 'All levels' : stuck ? 'Show me a hint' : 'Try again';
      $('bNext').querySelector('svg').style.display = G.nextAct === 'retry' || G.nextAct === 'hint' ? 'none' : '';
      $('bRetry').querySelector('span').textContent = G.nextAct === 'hint' ? 'Try again' : G.nextAct === 'retry' ? 'Hint' : 'Retry';
      $('rcard').classList.toggle('nextwin', got > 0 && G.nextAct === 'next');
      $('bShare').hidden = got === 0; $('rcard').classList.toggle('lost', got === 0);
      if (got > 0 && navigator.share) prepCard();
      // past the tutorial, a win points at today's daily (the menu link alone was barely found: 15 Nov)
      $('bRDaily').hidden = !(!G.daily && got > 0 && i0 >= 4 && !dailyInfo().doneToday);
      // once, after a real win (level 3+ or a daily): point at the save code, never next to the daily link
      var sh = !!saveCode && got > 0 && (G.daily || i0 >= 2) && $('bRDaily').hidden && saveCode.hintDue();
      $('bRSave').hidden = !sh; if (sh) saveCode.hintShown();
      $('bRNextGame').hidden = !(got > 0 && (G.daily || i0 === LEVELS.length - 1)) || !$('bRSave').hidden;
      $('result').hidden = false; $('tray').style.visibility = 'hidden';
      for (var s2 = 0; s2 < got; s2++) (function (s3) {
        setTimeout(function () { ss[s3].classList.add('on'); Snd.play('bell', 7 + s3 * 2, 0.4); }, 250 + s3 * 260);
      })(s2);
      if (!got) Snd.play('mar', 2, 0.3);
    }, 450);
  }

  /* ---------------- input ---------------- */
  var drag = null;
  function toWorld(cx, cy) { var r = stage.getBoundingClientRect(); return { x: (cx - r.left - view.ox) / view.s, y: (cy - r.top - view.oy) / view.s }; }
  function editable() { return G.mode === 'sandbox' || (G.mode === 'level' && G.phase === 'edit'); }
  function hitItem(p) {
    var tol = 22 / view.s, best = null, bd = 1e9;
    for (var i = G.placed.length - 1; i >= 0; i--) {
      var it = G.placed[i], c = S.capsule(it);
      var d = Math.sqrt(segPt2(c.ax, c.ay, c.bx, c.by, p.x, p.y)) - c.r;
      if (d < tol && d < bd) { bd = d; best = it; }
    }
    return best;
  }
  function segPt2(ax, ay, bx, by, px, py) {
    var dx = bx - ax, dy = by - ay, l = dx * dx + dy * dy, t = l ? ((px - ax) * dx + (py - ay) * dy) / l : 0;
    t = t < 0 ? 0 : t > 1 ? 1 : t; var x = ax + dx * t - px, y = ay + dy * t - py; return x * x + y * y;
  }
  function overTray(cy) { var r = $('tray').getBoundingClientRect(); return cy >= r.top - 4; }
  function placeAt(it, x, y) {
    var s = S.snap(it.t, x, y, zones());
    if (s && s.d < 110) { it.x = s.x; it.y = s.y; } else { it.x = x; it.y = y; }
    it.ok = !!s && s.d < 110 && S.fits(it, allItems(), zones(), dropPt());
  }

  stage.addEventListener('pointerdown', function (e) {
    Snd.init();
    if (!editable() || !$('menu').hidden || !$('levels').hidden) return;
    var p = toWorld(e.clientX, e.clientY), it = hitItem(p);
    if (!it) { G.sel = null; return; }
    e.preventDefault(); firstAction();
    G.sel = it;
    drag = { it: it, isNew: false, ox: it.x - p.x, oy: it.y - p.y, sx: e.clientX, sy: e.clientY, t0: performance.now(), moved: false, px: it.x, py: it.y, pid: e.pointerId, touch: e.pointerType === 'touch' };
    try { stage.setPointerCapture(e.pointerId); } catch (err) { /* ignore */ }
  });
  function trayDown(e, d) {
    Snd.init();
    if (!editable()) return;
    if (invLeft(invKey(d)) <= 0) { toast('None left'); return; }
    firstAction();
    if (G.mode === 'sandbox' && G.placed.length >= 40) { toast('Sandbox is full (40 pieces)'); return; }
    if (G.mode === 'sandbox' && d.t === 'gate' && G.placed.filter(function (x) { return x.t === 'gate'; }).length >= 30) { toast('30 gates max'); return; }
    e.preventDefault();
    var it = S.makeItem({ t: d.t, n: d.n, x: -999, y: -999, a: 0 }, false);
    drag = { it: it, isNew: true, ox: 0, oy: e.pointerType === 'touch' ? -70 : 0, sx: e.clientX, sy: e.clientY, t0: performance.now(), moved: false, pid: e.pointerId, touch: e.pointerType === 'touch' };
    try { e.target.releasePointerCapture && e.target.releasePointerCapture(e.pointerId); } catch (err) { /* ignore */ }
  }
  window.addEventListener('pointermove', function (e) {
    if (!drag || e.pointerId !== drag.pid) return;
    if (Math.hypot(e.clientX - drag.sx, e.clientY - drag.sy) > 8) drag.moved = true;
    if (!drag.moved) return;
    e.preventDefault();
    var p = toWorld(e.clientX, e.clientY), it = drag.it;
    drag.over = overTray(e.clientY);
    if (drag.isNew && G.placed.indexOf(it) < 0) { drag.live = true; }
    placeAt(it, p.x + drag.ox, p.y + drag.oy);
  }, { passive: false });
  function endDrag(e) {
    if (!drag || (e && e.pointerId !== drag.pid)) return;
    var d = drag; drag = null; var it = d.it;
    if (!d.moved) {
      if (d.isNew) autoPlace(it);
      else if (performance.now() - d.t0 < 450) rotate(it, 15);
      return;
    }
    var idx = G.placed.indexOf(it);
    if (d.over) {
      if (idx >= 0) { G.placed.splice(idx, 1); Snd.play('mar', 3, 0.2); }
      G.sel = null;
    } else if (!it.ok) {
      if (d.isNew) { toast("Can't go there"); }
      else { it.x = d.px; it.y = d.py; it.ok = true; toast("Can't go there"); }
    } else {
      if (idx < 0) G.placed.push(it);
      G.sel = it; Snd.play('mar', 8, 0.2);
    }
    syncSandboxItems(); refreshTray();
  }
  window.addEventListener('pointerup', endDrag);
  window.addEventListener('pointercancel', function (e) { if (drag && e.pointerId === drag.pid && drag.isNew) { drag = null; return; } /* the tray is being scrolled: no piece */ endDrag(e); });

  function rotate(it, deg) {
    if (it.t !== 'gate' && it.t !== 'wall') return;
    var a0 = it.a;
    for (var k = 1; k <= 23; k++) {
      it.a = ((a0 + deg * k) % 180 + 180) % 180;
      if (S.fits(it, allItems(), zones(), dropPt())) { Snd.play('mar', 6, 0.15); syncSandboxItems(); return; }
    }
    it.a = a0; toast('No room to turn');
  }
  function autoPlace(it) {
    var dp = dropPt(), zs = zones() || S.DEFAULT_ZONES, cands = [];
    for (var y = 280; y <= 1240; y += 30) for (var x = 60; x <= 660; x += 30) cands.push([x, y]);
    zs.forEach(function (z) { if (z.y0 === z.y1) for (var x2 = z.x0; x2 <= z.x1; x2 += 15) cands.push([x2, z.y0]); });
    cands.sort(function (a, b) { return Math.hypot(a[0] - dp.x, (a[1] - 560) * 0.6) - Math.hypot(b[0] - dp.x, (b[1] - 560) * 0.6); });
    for (var i = 0; i < cands.length; i++) {
      it.x = cands[i][0]; it.y = cands[i][1];
      var s = S.snap(it.t, it.x, it.y, zones()); if (!s || s.d > 0.5) continue;
      if (S.fits(it, allItems(), zones(), dp)) { it.ok = true; G.placed.push(it); G.sel = it; Snd.play('mar', 8, 0.2); syncSandboxItems(); refreshTray(); return; }
    }
    toast('No room left');
  }
  stage.addEventListener('wheel', function (e) {
    if (G.mode === 'sandbox') {  /* sandbox: wheel / trackpad pinch zooms the board */
      e.preventDefault();
      var dy = e.deltaMode === 1 ? e.deltaY * 16 : e.deltaY;
      zoomAt(e.clientX, e.clientY, Math.exp(-Math.max(-120, Math.min(120, dy)) * (e.ctrlKey ? 0.01 : 0.0025)));
      return;
    }
    if (!editable()) return;
    var it = hitItem(toWorld(e.clientX, e.clientY)); if (!it) return;
    e.preventDefault(); rotate(it, e.deltaY > 0 ? 15 : -15);
  }, { passive: false });
  /* sandbox touch camera: two fingers pinch-zoom and pan; one finger on empty board pans when zoomed */
  var tp = {}, gest = null, pan1 = null;
  function tpList() { return Object.keys(tp).map(function (k) { return tp[k]; }); }
  function gestStart() {
    var a = tpList(); if (a.length < 2) return;
    var r = stage.getBoundingClientRect(), cx = (a[0].x + a[1].x) / 2 - r.left, cy = (a[0].y + a[1].y) / 2 - r.top;
    gest = { d: Math.hypot(a[0].x - a[1].x, a[0].y - a[1].y) || 1, wx: (cx - view.ox) / view.s, wy: (cy - view.oy) / view.s };
  }
  stage.addEventListener('pointerdown', function (e) {
    if (G.mode !== 'sandbox' || e.pointerType !== 'touch') return;
    tp[e.pointerId] = { x: e.clientX, y: e.clientY };
    if (Object.keys(tp).length >= 2) {
      if (drag && !drag.isNew) { var d0 = drag; d0.it.x = d0.px; d0.it.y = d0.py; d0.it.ok = true; } /* second finger: the piece goes back, we zoom instead */
      drag = null; pan1 = null; gestStart();
    } else if (!drag && cam.z > 1) pan1 = { id: e.pointerId, x: e.clientX, y: e.clientY, cx: cam.x, cy: cam.y };
  });
  window.addEventListener('pointermove', function (e) {
    if (!tp[e.pointerId]) return;
    tp[e.pointerId].x = e.clientX; tp[e.pointerId].y = e.clientY;
    if (gest) {
      var a = tpList(); if (a.length < 2) return;
      var r = stage.getBoundingClientRect(), cx = (a[0].x + a[1].x) / 2 - r.left, cy = (a[0].y + a[1].y) / 2 - r.top;
      var d = Math.hypot(a[0].x - a[1].x, a[0].y - a[1].y) || 1;
      cam.z = Math.max(1, Math.min(CAM_MAX, cam.z * d / gest.d)); gest.d = d;
      var s = cam.fit * cam.z; cam.x = cx - gest.wx * s; cam.y = cy - gest.wy * s; applyCam();
      e.preventDefault();
    } else if (pan1 && pan1.id === e.pointerId && !drag) {
      if (Math.hypot(e.clientX - pan1.x, e.clientY - pan1.y) > 4 || pan1.on) { pan1.on = true; cam.x = pan1.cx + e.clientX - pan1.x; cam.y = pan1.cy + e.clientY - pan1.y; applyCam(); }
    }
  }, { passive: false });
  function tpEnd(e) {
    if (!tp[e.pointerId]) return;
    delete tp[e.pointerId]; if (pan1 && pan1.id === e.pointerId) pan1 = null;
    if (Object.keys(tp).length < 2) gest = null; else gestStart();
  }
  window.addEventListener('pointerup', tpEnd); window.addEventListener('pointercancel', tpEnd);
  ['gesturestart', 'gesturechange'].forEach(function (n) { stage.addEventListener(n, function (e) { e.preventDefault(); }); }); /* iOS Safari page pinch */
  window.addEventListener('keydown', function (e) {
    if (e.target && /INPUT|TEXTAREA/.test(e.target.tagName)) return;
    if (e.key === ' ' && G.mode !== 'menu' && $('levels').hidden && $('modal').hidden) { e.preventDefault(); if (G.phase === 'result') return; drop(); }
    if (!G.sel || !editable()) return;
    if (e.key === 'r' || e.key === 'R') rotate(G.sel, 15);
    if (e.key === 'Delete' || e.key === 'Backspace') { var i = G.placed.indexOf(G.sel); if (i >= 0) G.placed.splice(i, 1); G.sel = null; syncSandboxItems(); refreshTray(); }
  });

  /* ---------------- buttons ---------------- */
  $('bDrop').addEventListener('click', drop);
  $('bClear').addEventListener('click', function () {
    Snd.init();
    if (G.mode === 'sandbox') {
      if (G.sim && G.sim.n) { G.sim = new S.Sim(allItems(), { alloc: 14000, cap: G.sim.cap, recycle: G.recycle, recycleMax: 1e300, seed: (Math.random() * 1e9) | 0, tmax: 1e9 }); toast('Balls cleared. Press again to clear pieces.'); }
      else { G.placed = []; syncSandboxItems(); toast('Pieces cleared'); }
      refreshTray(); updateHud(true); return;
    }
    if (G.phase !== 'edit') stopRun();
    G.placed = []; G.sel = null; refreshTray();
  });
  $('bHint').addEventListener('click', function () { G.hint = !G.hint; this.classList.toggle('on', G.hint); if (G.hint) toast('Ghosts show one good layout'); });
  $('bMute').addEventListener('click', function () {
    Snd.init(); Snd.setMuted(!Snd.muted); save.muted = Snd.muted; persist(); muteIcon();
  });
  function muteIcon() { $('sndOn').style.display = Snd.muted ? 'none' : ''; $('sndOff').style.display = Snd.muted ? '' : 'none'; $('bMute').setAttribute('aria-pressed', String(Snd.muted)); }
  function nextUnplayed() { for (var i = 0; i < LEVELS.length; i++) if (!starsOf(i)) return i; return LEVELS.length - 1; }
  $('bPlay').addEventListener('click', function () { Snd.init(); loadLevel(nextUnplayed()); });
  $('bMenuLevels').addEventListener('click', function () { Snd.init(); openLevels(); });
  $('bMenuSand').addEventListener('click', function () { Snd.init(); loadSandbox(); });
  $('bLevels').addEventListener('click', function () { Snd.init(); openLevels(); });
  $('bLvClose').addEventListener('click', function () {
    $('levels').hidden = true;
    if (G.mode === 'menu') $('menu').hidden = false;
    else if (G.mode === 'level' && G.phase === 'result') $('result').hidden = false;
  });
  function showHint() { G.hint = true; $('bHint').classList.add('on'); toast('Ghosts show one good layout'); }
  $('bRetry').addEventListener('click', function () {
    stopRun();
    if (G.nextAct === 'retry') showHint();
  });
  $('bNext').addEventListener('click', function () {
    if (G.nextAct === 'retry') stopRun();
    else if (G.nextAct === 'hint') { stopRun(); showHint(); }
    else if (G.nextAct === 'levels') openLevels();
    else if (G.nextAct === 'play') loadLevel(nextUnplayed());
    else if (G.li < LEVELS.length - 1) loadLevel(G.li + 1);
  });
  $('bDaily').addEventListener('click', function () { Snd.init(); loadDaily(); });
  $('bRDaily').addEventListener('click', function () { Snd.init(); loadDaily(); });
  $('bBack').addEventListener('click', function (e) {
    if (G.mode === 'menu' && $('levels').hidden) return; // plain link to /games
    e.preventDefault(); Snd.init();
    if (!$('levels').hidden && G.mode === 'menu') { $('levels').hidden = true; $('menu').hidden = false; return; }
    goMenu();
  });
  $('bLvMenu').addEventListener('click', function () { goMenu(); });
  $('bShare').addEventListener('click', function () { quickShare(); });

  function openLevels() {
    var grid = $('grid'); grid.innerHTML = '';
    var tot = 0;
    LEVELS.forEach(function (L, i) {
      tot += starsOf(i);
      var b = document.createElement('button'), un = unlocked(i), st = starsOf(i);
      b.className = 'tile' + (un ? '' : ' locked') + (G.mode === 'level' && !G.daily && G.li === i ? ' cur' : '') + (BL.ORDER[i] >= 24 ? ' new' : '');
      b.innerHTML = '<b>' + (i + 1) + '</b>' + (un ? '<span class="st">' + [0, 1, 2].map(function (k) { return '<i class="' + (k < st ? 'on' : '') + '"></i>'; }).join('') + '</span>'
        : '<svg class="lock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>') + '<small>' + (save.best[i] ? fmt(save.best[i]) : esc(L.name)) + '</small>';
      b.setAttribute('aria-label', 'Level ' + (i + 1) + ': ' + L.name + (un ? ', ' + st + ' stars' : ', locked'));
      b.addEventListener('click', function () { if (!un) { toast('Get a star on level ' + i + ' first'); return; } loadLevel(i); });
      grid.appendChild(b);
    });
    var db = document.createElement('button'), di = dailyInfo(); db.className = 'tile sand daily'; db.textContent = 'Daily challenge' + (di.doneToday ? ' · done' : '') + (di.streak ? ' · ' + di.streak + '-day streak' : '');
    db.addEventListener('click', loadDaily); grid.insertBefore(db, grid.firstChild);   // daily first, so it is seen
    var sb = document.createElement('button'); sb.className = 'tile sand'; sb.textContent = 'Sandbox: build anything';
    sb.addEventListener('click', loadSandbox); grid.appendChild(sb);
    $('tot').textContent = tot + ' / ' + LEVELS.length * 3 + ' stars';
    $('bLvSave').hidden = !saveCode;
    var inGame = G.mode !== 'menu';
    $('bLvMenu').hidden = !inGame; $('bLvClose').textContent = inGame ? 'Back to game' : 'Close';
    $('bLvClose').classList.toggle('gold', inGame);
    $('levels').hidden = false; $('menu').hidden = true; $('result').hidden = true;
    $('levels').scrollTop = 0;
  }

  /* ---------------- save code: move stars to another phone (game-save.v1.js; progress only, no IDs) ---------------- */
  // code data: l = level layout (2 = the 36-level order), s = stars per level as digits, b = best counts in base 36, d = [streak, last day, best streak]
  var GS = window.GameSave, saveCode = null;
  function exportProgress() {
    var s = '', b = [], n = 0;
    for (var i = 0; i < LEVELS.length; i++) { s += String(Math.min(3, starsOf(i))); var v = Math.floor(save.best[i] || 0); b.push(v > 0 ? v.toString(36) : ''); if (starsOf(i) || v > 0) n = i + 1; }
    var d = save.daily || {}, out = { l: 2, s: s.slice(0, n), b: b.slice(0, n).join('.') };
    if (d.last) out.d = [d.streak | 0, d.last | 0, d.best | 0];
    return out;
  }
  function mergeProgress(p) {
    if (p.l !== 2 || typeof p.s !== 'string' || !/^[0-3]*$/.test(p.s) || p.s.length > LEVELS.length || (p.b != null && typeof p.b !== 'string')) throw new Error('bad');
    var bs = p.b ? p.b.split('.') : [], gained = 0, bests = 0;
    for (var i = 0; i < p.s.length; i++) {
      var st = +p.s[i]; if (st > starsOf(i)) { gained += st - starsOf(i); save.stars[i] = st; }
      var v = bs[i] && /^[0-9a-z]{1,11}$/.test(bs[i]) ? parseInt(bs[i], 36) : 0;
      if (v > 0 && v <= 1e16 && v > (save.best[i] || 0)) { save.best[i] = v; bests++; }
    }
    var streakNote = '';
    if (Array.isArray(p.d) && GS.isInt(p.d[0], 0, 1e5) && GS.isInt(p.d[1], 1, today() + 1) && GS.isInt(p.d[2], 0, 1e5)) {
      var dd = save.daily || {}, before = dailyInfo().streak, m = GS.mergeStreak(dd.streak, dd.last, p.d[0], p.d[1]);
      dd.streak = m.streak; dd.last = m.last; dd.best = Math.max(dd.best || 0, p.d[2], m.streak); save.daily = dd;
      if (dailyInfo().streak > before) streakNote = ' Daily streak: ' + dailyInfo().streak + ' days.';
    }
    persist();
    if (!gained && !bests && !streakNote) return 'Loaded. You already had everything in that code, so nothing changed.';
    return 'Loaded: ' + (gained ? gained + ' more star' + (gained === 1 ? '' : 's') : 'no new stars') + (bests ? ', ' + bests + ' better score' + (bests === 1 ? '' : 's') : '') + '.' + streakNote + ' Nothing you had was lost.';
  }
  if (GS) saveCode = GS.create({
    prefix: 'BT', title: 'Bump Theory', accent: '#ffcc33', ink: '#1a1406',
    intro: 'Your stars live only in this browser. Copy this code and keep it somewhere safe. Load it on another phone or browser to get your stars, best scores and daily streak back. It holds only game progress, nothing personal.',
    get: exportProgress, merge: mergeProgress,
    after: function () {
      $('playLab').textContent = save.stars.some(function (s) { return s > 0; }) ? 'Continue' : 'Play';
      if (!$('levels').hidden) { var top = $('levels').scrollTop; openLevels(); $('levels').scrollTop = top; }
    }
  });
  $('bLvSave').addEventListener('click', function () { if (saveCode) saveCode.open(); });
  $('bRSave').addEventListener('click', function () { if (saveCode) saveCode.open(); $('bRSave').hidden = true; });

  /* ---------------- share card ---------------- */
  function drawStar(c, x, y, r, on) {
    c.beginPath();
    for (var i = 0; i < 10; i++) { var a = -Math.PI / 2 + i * Math.PI / 5, rr = i % 2 ? r * 0.45 : r; c.lineTo(x + Math.cos(a) * rr, y + Math.sin(a) * rr); }
    c.closePath(); c.fillStyle = on ? '#ffcc33' : '#2e3039'; c.fill();
  }
  function makeCard() {
    var r = G.lastResult || { count: curCount(), stars: 0, level: G.li };
    var sand = G.mode === 'sandbox';
    if (sand) r = { count: curCount(), drops: G.sim ? G.sim.drops : 1 };
    var c = document.createElement('canvas'); c.width = 1080; c.height = 1350; var x = c.getContext('2d');
    x.fillStyle = '#000'; x.fillRect(0, 0, 1080, 1350);
    if (!sprites) makeSprites();
    var seed = 12345; function rnd() { seed = (seed * 16807) % 2147483647; return seed / 2147483647; }
    for (var i = 0; i < 520; i++) {
      var t = rnd(), ang = Math.PI / 2 + (rnd() - 0.5) * 1.6 * t, dist = 60 + t * 520;
      var bx = 540 + Math.cos(ang) * dist * 1.3, by = 120 + Math.sin(ang) * dist * 0.62, s = 26 + rnd() * 10;
      x.globalAlpha = 0.5 + 0.5 * rnd(); x.drawImage(sprites[1 + (rnd() * 6 | 0)], bx - s / 2, by - s / 2, s, s);
    }
    x.globalAlpha = 1;
    var grd = x.createLinearGradient(0, 300, 0, 700); grd.addColorStop(0, 'rgba(0,0,0,0)'); grd.addColorStop(1, 'rgba(0,0,0,1)');
    x.fillStyle = grd; x.fillRect(0, 300, 1080, 400); x.fillStyle = '#000'; x.fillRect(0, 700, 1080, 650);
    x.textAlign = 'center'; x.textBaseline = 'alphabetic';
    x.fillStyle = '#b8bac7'; x.font = '700 34px InterB, system-ui, sans-serif';
    x.fillText('B U M P   T H E O R Y', 540, 90);
    x.fillStyle = '#f4f4f7'; x.font = '700 56px InterB, system-ui, sans-serif';
    x.fillText(sand ? 'I made' : 'I got', 540, 600);
    var num = fmt(r.count), fs = 230;
    x.font = '700 ' + fs + 'px InterB, system-ui, sans-serif';
    while (x.measureText(num).width > 980 && fs > 60) { fs -= 8; x.font = '700 ' + fs + 'px InterB, system-ui, sans-serif'; }
    x.shadowColor = 'rgba(255,190,60,.55)'; x.shadowBlur = 40; x.fillStyle = '#ffcc33'; x.fillText(num, 540, 600 + fs * 0.95); x.shadowBlur = 0;
    var yb = 600 + fs * 0.95 + 80;
    x.fillStyle = '#f4f4f7'; x.font = '700 56px InterB, system-ui, sans-serif';
    x.fillText(sand ? 'balls from ' + fmt(r.drops) + (r.drops === 1 ? ' ball!' : ' balls!') : 'balls from 1 ball!', 540, yb);
    if (!sand) {
      x.fillStyle = '#b8bac7'; x.font = '700 40px InterB, system-ui, sans-serif';
      x.fillText(r.daily ? 'Daily challenge · ' + dayLabel(r.day) + (r.streak > 1 ? ' · ' + r.streak + '-day streak' : '') : 'Level ' + (r.level + 1) + ' · ' + LEVELS[r.level].name, 540, yb + 80);
      for (var s2 = 0; s2 < 3; s2++) drawStar(x, 540 + (s2 - 1) * 96, yb + 160, 40, s2 < r.stars);
    } else { x.fillStyle = '#b8bac7'; x.font = '700 40px InterB, system-ui, sans-serif'; x.fillText('Sandbox mode', 540, yb + 80); }
    x.fillStyle = '#f4f4f7'; x.font = '700 50px InterB, system-ui, sans-serif'; x.fillText('Can you beat it?', 540, 1200);
    x.fillStyle = '#33d9ff'; x.font = '700 40px InterB, system-ui, sans-serif'; x.fillText('saagarverma.com/bump-theory', 540, 1270);
    return { canvas: c, r: r, sand: sand };
  }
  var cardBlob = null, cardUrl = null;
  function shareText(m) {
    var u = shareUrl(m);
    if (m.r.daily) return 'I got ' + fmt(m.r.count) + ' balls from 1 ball on today\'s Bump Theory daily challenge' + (m.r.streak > 1 ? ' (' + m.r.streak + '-day streak)' : '') + '! Can you beat it? ' + u;
    return m.sand ? 'I made ' + fmt(m.r.count) + ' balls in the Bump Theory sandbox. ' + u : 'I got ' + fmt(m.r.count) + ' balls from 1 ball on Bump Theory level ' + (m.r.level + 1) + '! Can you beat it? ' + u;
  }
  /* utm_source=share: /admin shows how many visitors the shared links bring back (20 Nov 2026) */
  function shareUrl(m) { return (m.sand ? URL_BASE + '?' : m.r.daily ? URL_BASE + '?daily&' : URL_BASE + '?level=' + (m.r.level + 1) + '&') + 'utm_source=share&utm_campaign=bump-theory'; }
  var lastCard = null;
  /* One-tap share (20 Nov 2026: 6 shares in 3,210 sessions with the 2-step card, Metronome's 1-tap banner gets ~5%).
     The card is drawn as soon as a win shows, so the tap can hand the image straight to the share sheet
     (Safari needs navigator.share inside the tap). No share sheet (most desktops) -> the card modal as before. */
  var ready = null;
  function prepCard() {
    ready = null;
    try {
      var m = makeCard();
      m.canvas.toBlob(function (b) {
        if (!b || !window.File) return;
        try { var f = new File([b], 'bump-theory.png', { type: 'image/png' }); if (navigator.canShare && navigator.canShare({ files: [f] })) ready = { m: m, f: f }; } catch (e) { /* ignore */ }
      }, 'image/png');
    } catch (e) { ready = null; }
  }
  function quickShare() {
    var q = ready;
    if (q && G.lastResult && q.m.r === G.lastResult && navigator.share) {
      try {
        navigator.share({ files: [q.f], text: shareText(q.m) }).catch(function (e) { if (e && e.name !== 'AbortError') openCard(); });
        return;
      } catch (e) { /* fall through */ }
    }
    if (navigator.share && G.lastResult && G.mode !== 'sandbox') {
      try { navigator.share({ title: '1 Ball \u2192 10,000', text: shareText({ r: G.lastResult, sand: false }) }).catch(function () {}); return; } catch (e) { /* fall through */ }
    }
    openCard();
  }
  function openCard() {
    var go = function () {
      lastCard = makeCard();
      if (cardUrl) { try { URL.revokeObjectURL(cardUrl); } catch (e) { /* ignore */ } cardUrl = null; }
      var img = $('cardImg');
      lastCard.canvas.toBlob(function (b) {
        cardBlob = b;
        if (b) { cardUrl = URL.createObjectURL(b); img.src = cardUrl; $('mSave').href = cardUrl; }
        else { img.src = lastCard.canvas.toDataURL('image/png'); $('mSave').href = img.src; }
        $('modal').hidden = false;
      }, 'image/png');
    };
    if (document.fonts && document.fonts.load) document.fonts.load('700 40px InterB').then(go, go); else go();
  }
  $('mClose').addEventListener('click', function () { $('modal').hidden = true; });
  $('mShare').addEventListener('click', function () {
    if (!lastCard) return;
    var text = shareText(lastCard), url = shareUrl(lastCard);
    try {
      if (cardBlob && window.File && navigator.canShare) {
        var f = new File([cardBlob], 'bump-theory.png', { type: 'image/png' });
        if (navigator.canShare({ files: [f] })) { navigator.share({ files: [f], text: text }).catch(function () {}); return; }
      }
      if (navigator.share) { navigator.share({ title: '1 Ball → 10,000', text: text, url: url }).catch(function () {}); return; }
    } catch (e) { /* fall through */ }
    copy(text);
  });
  $('mCopy').addEventListener('click', function () { if (lastCard) copy(shareText(lastCard)); });
  function copy(t) {
    if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(t).then(function () { toast('Copied'); }, function () { toast(t); });
    else toast(t);
  }

  /* ---------------- drawing the board ---------------- */
  function rgba(hex, a) { return 'rgba(' + parseInt(hex.substr(1, 2), 16) + ',' + parseInt(hex.substr(3, 2), 16) + ',' + parseInt(hex.substr(5, 2), 16) + ',' + a + ')'; }
  function drawItem(c, it, ghost, am) {
    var col, f = it.flash || 0;
    if (am == null) am = 1;
    c.save();
    if (ghost) c.globalAlpha = 0.45 * am;
    if (it.t === 'gate') {
      col = PAL[S.GATE_COL[it.n] || 1];
      c.translate(it.cx, it.cy); c.rotate(Math.atan2(it.uy, it.ux));
      var hl = it.hl, th = 22;
      c.fillStyle = rgba(col, 0.14 + f * 0.4);
      rr(c, -hl, -th / 2, hl * 2, th, th / 2); c.fill();
      c.lineWidth = 3; c.strokeStyle = col; if (it.fixed) c.setLineDash([10, 7]); if (ghost) c.setLineDash([6, 6]);
      c.shadowColor = col; c.shadowBlur = ghost ? 0 : 10 + f * 22; c.stroke(); c.setLineDash([]);
      c.shadowBlur = 0; c.fillStyle = col;
      c.beginPath(); c.arc(-hl, 0, 5, 0, 7); c.arc(hl, 0, 5, 0, 7); c.fill();
      c.setTransform(1, 0, 0, 1, 0, 0); c.restore(); c.save(); if (ghost) c.globalAlpha = 0.5 * am; setWorld(c);
      var fs = 32 + f * 6, lab = gateLab(it.n);
      c.font = '700 ' + fs + 'px InterB, system-ui, sans-serif'; c.textAlign = 'center'; c.textBaseline = 'middle';
      c.lineWidth = 6; c.strokeStyle = 'rgba(0,0,0,.85)'; c.strokeText(lab, it.cx, it.cy + 1);
      c.fillStyle = f > 0.5 ? '#fff' : col; c.fillText(lab, it.cx, it.cy + 1);
    } else if (it.t === 'wall') {
      var ax = it.cx - it.ux * it.hl, ay = it.cy - it.uy * it.hl, bx = it.cx + it.ux * it.hl, by = it.cy + it.uy * it.hl;
      c.lineCap = 'round'; c.lineWidth = S.WALL_T * 2;
      c.strokeStyle = it.fixed ? '#8d90a0' : '#eef0f8'; if (ghost) { c.setLineDash([10, 10]); c.lineWidth = 6; c.strokeStyle = '#eef0f8'; }
      if (!it.fixed && !ghost) { c.shadowColor = 'rgba(200,220,255,.5)'; c.shadowBlur = 8; }
      c.beginPath(); c.moveTo(ax, ay); c.lineTo(bx, by); c.stroke(); c.setLineDash([]);
    } else if (it.t === 'peg') {
      c.fillStyle = it.fixed ? '#a9acbb' : '#e6e8f2'; c.beginPath(); c.arc(it.cx, it.cy, it.r, 0, 7); c.fill();
    } else if (it.t === 'bump') {
      col = '#ff8c2e';
      c.fillStyle = rgba(col, 0.12 + f * 0.5); c.beginPath(); c.arc(it.cx, it.cy, it.r * (1 + f * 0.12), 0, 7); c.fill();
      c.lineWidth = 5; c.strokeStyle = col; c.shadowColor = col; c.shadowBlur = ghost ? 0 : 12 + f * 20; if (ghost) c.setLineDash([6, 6]); c.stroke(); c.setLineDash([]);
      c.shadowBlur = 0; c.beginPath(); c.arc(it.cx, it.cy, it.r * 0.45, 0, 7); c.fillStyle = col; c.fill();
    } else if (it.t === 'lava') {
      var x0 = it.cx - it.w / 2, y0 = it.cy - it.h / 2;
      c.shadowColor = '#ff3b1f'; c.shadowBlur = 18 + f * 18; c.fillStyle = '#c4220f'; rr(c, x0, y0, it.w, it.h, Math.min(10, it.h / 2)); c.fill();
      c.shadowBlur = 0; c.save(); rr(c, x0, y0, it.w, it.h, Math.min(10, it.h / 2)); c.clip();
      c.strokeStyle = 'rgba(255,170,60,.55)'; c.lineWidth = 8; var off = (G.clock * 30) % 40;
      for (var sx = x0 - it.h - 40 + off; sx < x0 + it.w + 40; sx += 40) { c.beginPath(); c.moveTo(sx, y0 + it.h); c.lineTo(sx + it.h, y0); c.stroke(); }
      c.restore();
    }
    c.restore();
  }
  function rr(c, x, y, w, h, r) { c.beginPath(); c.moveTo(x + r, y); c.arcTo(x + w, y, x + w, y + h, r); c.arcTo(x + w, y + h, x, y + h, r); c.arcTo(x, y + h, x, y, r); c.arcTo(x, y, x + w, y, r); c.closePath(); }
  function setWorld(c) { var k = view.dpr * view.s; c.setTransform(k, 0, 0, k, view.dpr * view.ox, view.dpr * view.oy); }

  // arena: soft lit floor, faint dot grid, glowing side rails (the real walls at x = 0 and x = W), no hard box
  var arenaBg = null, arenaKey = '';
  function drawArena(c) {
    var key = view.w + 'x' + view.h + '@' + view.dpr + ':' + view.s.toFixed(3) + ',' + Math.round(view.ox) + ',' + Math.round(view.oy);
    if (key !== arenaKey || !arenaBg) {
      arenaKey = key; arenaBg = document.createElement('canvas'); arenaBg.width = cv.width; arenaBg.height = cv.height;
      var b = arenaBg.getContext('2d'), k = view.dpr * view.s;
      b.setTransform(k, 0, 0, k, view.dpr * view.ox, view.dpr * view.oy);
      var fl = b.createLinearGradient(0, 0, 0, H); fl.addColorStop(0, '#0a0b12'); fl.addColorStop(0.5, '#07080d'); fl.addColorStop(1, '#040407');
      b.fillStyle = fl; b.fillRect(0, -2, W, H + 4);
      var gl2 = b.createRadialGradient(W / 2, 160, 20, W / 2, 160, 620); gl2.addColorStop(0, 'rgba(70,120,255,.10)'); gl2.addColorStop(1, 'rgba(70,120,255,0)');
      b.fillStyle = gl2; b.fillRect(0, 0, W, H);
      b.fillStyle = 'rgba(255,255,255,.075)';
      for (var gy = 40; gy < H; gy += 40) for (var gx = 40; gx < W; gx += 40) b.fillRect(gx - 1.6, gy - 1.6, 3.2, 3.2);
      [0, W].forEach(function (x) {
        var d = x ? -1 : 1, g = b.createLinearGradient(x, 0, x + d * 34, 0);
        g.addColorStop(0, 'rgba(110,170,255,.16)'); g.addColorStop(1, 'rgba(110,170,255,0)');
        b.fillStyle = g; b.fillRect(Math.min(x, x + d * 34), 0, 34, H);
        var v = b.createLinearGradient(0, 0, 0, H); v.addColorStop(0, 'rgba(150,200,255,.15)'); v.addColorStop(0.25, 'rgba(150,200,255,.5)'); v.addColorStop(0.85, 'rgba(150,200,255,.4)'); v.addColorStop(1, 'rgba(150,200,255,0)');
        b.fillStyle = v; b.fillRect(x - 2.5, 0, 5, H);
      });
      var ex = b.createLinearGradient(0, H - 90, 0, H); ex.addColorStop(0, 'rgba(0,0,0,0)'); ex.addColorStop(1, 'rgba(0,0,0,.6)');
      b.fillStyle = ex; b.fillRect(0, H - 90, W, 90);
    }
    c.save(); c.setTransform(1, 0, 0, 1, 0, 0); c.drawImage(arenaBg, 0, 0); c.restore();
  }
  // level 1 coach: dashed fall line, pulsing target and a finger dragging a ghost gate up from the tray
  function drawCoach(c, dp) {
    var sol = G.L.sol && G.L.sol[0]; if (!sol) return;
    var tx = sol.x, ty = sol.y, t = G.clock;
    c.save();
    if (G.li === 0) {
      c.strokeStyle = 'rgba(255,255,255,.28)'; c.lineWidth = 3; c.setLineDash([3, 14]); c.lineDashOffset = -t * 40;
      c.beginPath(); c.moveTo(dp.x, dp.y + 24); c.lineTo(tx, ty - 30); c.stroke(); c.setLineDash([]);
    }
    var tg = S.makeItem(sol, false); S.pose(tg, 0);
    drawItem(c, tg, true, 0.7 + 0.3 * Math.sin(t * 4));
    // finger loop: 0-0.25 rest at tray, 0.25-0.75 move, 0.75-1 hold + fade
    var chip = $('inv').querySelector('.chip[data-t="' + sol.t + '"]' + (sol.n ? '[data-n="' + sol.n + '"]' : ''));
    if (chip) {
      var cr = chip.getBoundingClientRect(), p0 = toWorld(cr.left + cr.width / 2, cr.top + cr.height / 2);
      var ph = (t / 2.4) % 1, m = ph < 0.2 ? 0 : ph > 0.75 ? 1 : (ph - 0.2) / 0.55;
      m = m < 0.5 ? 2 * m * m : 1 - Math.pow(-2 * m + 2, 2) / 2;
      var fx = p0.x + (tx - p0.x) * m, fy = p0.y + (ty - p0.y) * m;
      var al = ph > 0.85 ? 1 - (ph - 0.85) / 0.15 : ph < 0.08 ? ph / 0.08 : 1;
      var gh = S.makeItem({ t: sol.t, n: sol.n, w: sol.w, len: sol.len, r: sol.r, x: fx, y: fy, a: 0 }, false); S.pose(gh, 0); drawItem(c, gh, true, al * 1.6);
      c.globalAlpha = al; var fr = 20 / view.s;
      c.shadowColor = 'rgba(255,255,255,.8)'; c.shadowBlur = 16;
      c.fillStyle = 'rgba(255,255,255,.35)'; c.beginPath(); c.arc(fx + 8, fy + 30 + fr * 0.4, fr, 0, 7); c.fill();
      c.shadowBlur = 0; c.strokeStyle = '#fff'; c.lineWidth = 2.5 / view.s; c.stroke();
    }
    c.restore();
  }

  function drawBoard() {
    var c = ctx;
    c.setTransform(1, 0, 0, 1, 0, 0); c.fillStyle = '#000'; c.fillRect(0, 0, cv.width, cv.height);
    setWorld(c);
    drawArena(c);
    var edit = editable() && G.mode === 'level' && G.phase === 'edit';
    // zones
    if ((edit || (drag && G.mode === 'level')) && G.L) {
      var zs = G.L.zones;
      if (zs) zs.forEach(function (z) {
        var hot = drag && (!z.t || z.t === drag.it.t || (Array.isArray(z.t) && z.t.indexOf(drag.it.t) >= 0));
        if (z.y0 === z.y1) {
          c.strokeStyle = hot ? 'rgba(255,255,255,.45)' : 'rgba(255,255,255,.14)'; c.lineWidth = 2; c.setLineDash([4, 10]);
          c.beginPath(); c.moveTo(z.x0 - 70, z.y0); c.lineTo(z.x1 + 70, z.y0); c.stroke(); c.setLineDash([]);
        } else {
          c.fillStyle = hot ? 'rgba(255,255,255,.06)' : 'rgba(255,255,255,.025)'; c.fillRect(z.x0 - 10, z.y0 - 10, z.x1 - z.x0 + 20, z.y1 - z.y0 + 20);
          c.strokeStyle = hot ? 'rgba(255,255,255,.3)' : 'rgba(255,255,255,.08)'; c.lineWidth = 2; c.setLineDash([6, 8]);
          c.strokeRect(z.x0 - 10, z.y0 - 10, z.x1 - z.x0 + 20, z.y1 - z.y0 + 20); c.setLineDash([]);
        }
      });
    }
    if (G.mode === 'level' ? G.phase === 'edit' : true) for (var pi = 0; pi < G.placed.length; pi++) S.pose(G.placed[pi], 0);
    var items = allItems();
    // moving paths
    for (var i = 0; i < items.length; i++) {
      var it = items[i];
      if (it.move) { c.strokeStyle = 'rgba(255,255,255,.08)'; c.lineWidth = 22; c.lineCap = 'round'; c.beginPath(); c.moveTo(it.x - (it.move.ax || 0), it.y - (it.move.ay || 0)); c.lineTo(it.x + (it.move.ax || 0), it.y + (it.move.ay || 0)); c.stroke(); }
      if (it.spin) { c.strokeStyle = 'rgba(255,255,255,.07)'; c.lineWidth = 2; c.beginPath(); c.arc(it.x, it.y, it.len / 2, 0, 7); c.stroke(); }
      if (it.grow) { var gc = S.capsule(it); c.strokeStyle = 'rgba(255,255,255,.07)'; c.lineWidth = 22; c.lineCap = 'round'; c.beginPath(); c.moveTo(gc.ax, gc.ay); c.lineTo(gc.bx, gc.by); c.stroke(); }
    }
    var order = ['lava', 'peg', 'wall', 'bump', 'gate'];
    for (var o = 0; o < order.length; o++) for (var j = 0; j < items.length; j++) if (items[j].t === order[o]) drawItem(c, items[j]);
    // selection
    if (G.sel && editable() && G.placed.indexOf(G.sel) >= 0) {
      var cs = S.capsule(G.sel); c.strokeStyle = 'rgba(255,255,255,.5)'; c.lineWidth = 2; c.setLineDash([5, 6]);
      c.lineCap = 'round'; c.beginPath();
      if (cs.ax === cs.bx && cs.ay === cs.by) c.arc(cs.ax, cs.ay, cs.r + 10, 0, 7);
      else { c.lineWidth = (cs.r + 10) * 2; c.strokeStyle = 'rgba(255,255,255,.07)'; c.moveTo(cs.ax, cs.ay); c.lineTo(cs.bx, cs.by); }
      c.stroke(); c.setLineDash([]);
    }
    // hint ghosts
    if (G.hint && G.L && G.L.sol) G.L.sol.forEach(function (d) { var g = S.makeItem(d, false); S.pose(g, 0); drawItem(c, g, true); });
    // dragged piece
    if (drag && drag.moved && (drag.live || !drag.isNew)) {
      var dit = drag.it; S.pose(dit, 0);
      if (drag.isNew || G.placed.indexOf(dit) < 0) drawItem(c, dit);
      if (!dit.ok || drag.over) {
        var cc = S.capsule(dit); c.strokeStyle = drag.over ? 'rgba(255,255,255,.35)' : 'rgba(255,60,60,.8)'; c.lineWidth = 3; c.setLineDash([6, 6]);
        c.beginPath(); if (cc.ax === cc.bx && cc.ay === cc.by) c.arc(cc.ax, cc.ay, cc.r + 6, 0, 7); else { c.moveTo(cc.ax, cc.ay); c.lineTo(cc.bx, cc.by); c.lineWidth = (cc.r + 4) * 2; c.strokeStyle = drag.over ? 'rgba(255,255,255,.12)' : 'rgba(255,60,60,.28)'; }
        c.stroke(); c.setLineDash([]);
      }
    }
    // dropper
    var dp = dropPt();
    c.fillStyle = 'rgba(255,255,255,.16)'; c.beginPath(); c.moveTo(dp.x - 30, dp.y - 38); c.lineTo(dp.x + 30, dp.y - 38); c.lineTo(dp.x + 10, dp.y - 14); c.lineTo(dp.x - 10, dp.y - 14); c.closePath(); c.fill();
    if ((G.mode === 'level' && G.phase === 'edit') || (G.mode === 'sandbox' && (!G.sim || !G.sim.n))) {
      var ph = (G.clock * 0.9) % 1;
      c.strokeStyle = 'rgba(255,255,255,' + (0.5 * (1 - ph)).toFixed(3) + ')'; c.lineWidth = 2.5; c.beginPath(); c.arc(dp.x, dp.y, R * (1.6 + ph * 2.6), 0, 7); c.stroke();
      var pulse = 1 + 0.08 * Math.sin(G.clock * 5);
      c.shadowColor = '#fff'; c.shadowBlur = 18; c.fillStyle = '#fff'; c.beginPath(); c.arc(dp.x, dp.y, R * 1.35 * pulse, 0, 7); c.fill(); c.shadowBlur = 0;
    }
    /* 14 Dec: levels 5-12 show where the first piece goes too (half of the players who quit there never made one drop) */
    if (G.mode === 'level' && !G.daily && !G.hint && (G.li === 0 || (G.li >= 4 && G.li <= 11 && !starsOf(G.li))) && G.phase === 'edit' && !G.placed.length && !(drag && drag.moved)) drawCoach(c, dp);
    // bursts
    for (var b = G.bursts.length - 1; b >= 0; b--) {
      var u = G.bursts[b]; u.t += 1 / 60;
      if (u.t > 0.4) { G.bursts.splice(b, 1); continue; }
      c.strokeStyle = rgba(u.col, 1 - u.t / 0.4); c.lineWidth = 3; c.beginPath(); c.arc(u.x, u.y, 8 + u.t * 90, 0, 7); c.stroke();
    }
  }

  /* ---------------- events from the sim -> sound + flashes ---------------- */
  function drainEvents(sim, silent) {
    var n = sim.evN; sim.evN = 0;
    if (silent || !Snd.ready) { for (var q = 0; q < n; q++) if (sim.evK[q] === 1 && G.bursts.length < 24) G.bursts.push({ x: sim.evX[q], y: sim.evY[q], t: 0, col: PAL[S.GATE_COL[sim.evS[q]] || 1] }); return; }
    var bounces = 0;
    for (var i = 0; i < n; i++) {
      var k = sim.evK[i], x = sim.evX[i], s = sim.evS[i];
      if (k === 1) {
        if (G.bursts.length < 24) G.bursts.push({ x: x, y: sim.evY[i], t: 0, col: PAL[S.GATE_COL[s] || 1] });
        if (Snd.gate('mult', 55)) { var idx = { 2: 5, 3: 6, 4: 7, 5: 8, 10: 10 }[s] || (s > 20 ? 11 : 6); Snd.play('bell', idx, 0.24); if (Snd.gate('mult2', 140)) Snd.play('bell', idx + 2, 0.16, 0.06); }
      } else if (k === 0 || k === 2) {
        if (bounces < 2 && Snd.gate('b', 38)) { bounces++; Snd.play('mar', 3 + Math.floor(x / W * 10), Math.min(0.42, 0.08 + s / 2000)); }
      } else if (k === 3) {
        if (Snd.gate('bump', 70)) { Snd.play('bell', 4, 0.22); Snd.play('mar', 9, 0.18); }
      } else if (k === 4) {
        if (Snd.gate('lava', 120)) Snd.play('thud', 0, 0.5);
      }
    }
  }

  /* ---------------- attract mode behind the menu ---------------- */
  function startAttract() {
    var L = BL.base[12];   // One thousand
    G.fixed = L.fixed.map(function (d) { return S.makeItem(d, true); });
    G.placed = L.sol.map(function (d) { return S.makeItem(d, false); });
    G.L = L;
    G.attract = new S.Sim(allItems(), { alloc: 20000, seed: 7 });
    G.attract.drop(L.drop.x, L.drop.y, 0, 0); G.attractWait = 0;
    G.sim = G.attract;
  }

  /* ---------------- main loop ---------------- */
  var last = 0, raf = 0, fpsT = 0, fpsN = 0, fps = 60, lowT = 0, highT = 0, frameMs = 16.7;
  G.clock = 0;
  var stats = { fps: 60, frames: 0, maxBalls: 0, samples: [] };
  function frame(now) {
    raf = requestAnimationFrame(frame);
    var dt = last ? Math.min(0.1, (now - last) / 1000) : 1 / 60; last = now;
    G.clock += dt;
    fpsN++; fpsT += dt;
    if (fpsT >= 0.5) {
      fps = fpsN / fpsT; fpsN = 0; fpsT = 0; stats.fps = fps; stats.samples.push({ fps: fps, n: G.sim ? G.sim.n : 0 }); if (stats.samples.length > 120) stats.samples.shift();
      adapt(0.5);
      if (showFps) $('fps').textContent = fps.toFixed(0) + ' fps · ' + (G.sim ? G.sim.n : 0) + ' balls · q' + quality;
    }
    var sim = G.sim, alpha = 1;
    var running = sim && ((G.mode === 'level' && G.phase === 'run') || G.mode === 'sandbox' || (G.attract && sim === G.attract));
    if (running) {
      G.acc += dt; var steps = 0;
      while (G.acc >= DT && steps < 5) { sim.step(); G.acc -= DT; steps++; }
      if (steps === 5) G.acc = 0;
      alpha = G.acc / DT;
      drainEvents(sim, !!G.attract);
      if (G.attract && sim === G.attract && sim.done()) { G.attractWait += dt; if (G.attractWait > 1.2) startAttract(); }
      if (G.mode === 'level' && G.phase === 'run' && sim.done()) finish();
      if (sim.n > stats.maxBalls) stats.maxBalls = sim.n;
    } else if (G.mode === 'level' && G.phase === 'edit') {
      G.previewT += dt; G.fixed.forEach(function (it) { if (it.move || it.spin || it.grow) S.pose(it, G.previewT); });
    }
    var items = allItems();
    for (var i = 0; i < items.length; i++) if (items[i].flash) items[i].flash = Math.max(0, items[i].flash - dt * 4);
    drawBoard();
    drawBalls(sim, alpha);
    updateHud(false);
    stats.frames++;
  }
  function adapt(span) {
    if (fps < 46) { lowT += span; highT = 0; } else if (fps > 57) { highT += span; lowT = 0; } else { lowT = 0; highT = 0; }
    if (lowT >= 1.5 && quality > 0) { quality--; lowT = 0; layout(); }
    if (highT >= 5 && quality < qMax) { quality++; highT = 0; layout(); }
    if (G.mode === 'sandbox' && G.sim) {
      if (lowT >= 1 && G.sim.cap > 3000 && quality === 0) G.sim.cap = Math.max(3000, Math.floor(G.sim.cap * 0.8));
      else if (highT >= 3 && G.sim.cap < G.sim.alloc) G.sim.cap = Math.min(G.sim.alloc, G.sim.cap + 1000);
    }
  }
  var showFps = qs.has('fps');
  if (showFps) $('fps').style.display = 'block';

  document.addEventListener('visibilitychange', function () {
    if (document.hidden) { cancelAnimationFrame(raf); raf = 0; if (Snd.ctx && Snd.ctx.state === 'running') Snd.ctx.suspend(); }
    else { last = 0; if (!raf) raf = requestAnimationFrame(frame); if (Snd.ctx && Snd.ctx.state === 'suspended') Snd.ctx.resume(); }
  });
  window.addEventListener('resize', layout);
  if (window.ResizeObserver) new ResizeObserver(layout).observe(stage);

  /* ---------------- boot ---------------- */
  initGL(); layout(); muteIcon();
  if (save.stars.some(function (s) { return s > 0; })) $('playLab').textContent = 'Continue';
  var ql = parseInt(qs.get('level'), 10);
  if (ql >= 1 && ql <= LEVELS.length) loadLevel(ql - 1);
  else if (qs.has('sandbox')) loadSandbox();
  else if (qs.has('daily')) loadDaily();
  else { startAttract(); $('tray').style.visibility = 'hidden'; showTip(''); }
  raf = requestAnimationFrame(frame);

  /* test + debug hooks (used by the automated checks) */
  window.__bt = {
    G: G, stats: stats, levels: LEVELS, quality: function () { return quality; }, gl: function () { return !!gl; },
    audio: function () { return Snd.ctx ? Snd.ctx.state : 'none'; },
    loadLevel: loadLevel, loadSandbox: loadSandbox, drop: drop, openLevels: openLevels, openCard: openCard, saveCode: function () { return saveCode; }, save: function () { return JSON.parse(JSON.stringify(save)); },
    placeSolution: function () { G.placed = G.L.sol.map(function (d) { var it = S.makeItem(d, false); it.ok = true; return it; }); refreshTray(); },
    stress: function (n) {
      loadSandbox(); G.recycle = true; G.sim.recycle = true;
      G.placed = [{ t: 'bump', x: 200, y: 700 }, { t: 'bump', x: 520, y: 700 }, { t: 'wall', x: 360, y: 950, a: 20 }, { t: 'peg', x: 360, y: 500 }].map(function (d) { return S.makeItem(d, false); });
      syncSandboxItems();
      for (var i = 0; i < n; i++) { G.sim.add(30 + Math.random() * 660, 30 + Math.random() * 1200, (Math.random() - 0.5) * 600, (Math.random() - 0.5) * 600, 1, 0, 1 + (i % 6)); G.sim.count++; }
      G.sim.drops = 1;
    }
  };
})();
