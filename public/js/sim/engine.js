/* ECOSPHERE — mesin simulasi edukasi (6 jenis model sederhana, dihitung di browser).
 * Setiap simulasi = jenis (kind) + konfigurasi (config) + parameter dari database. Bukan prediksi ilmiah. */
(function (root) {
  'use strict';
  var COLORS = ['#2f6b3a', '#b08a2e', '#9a3b2e', '#2b6f8e'];
  function r2(x) { return Math.round(x * 100) / 100; }
  function clamp(x, a, b) { return Math.min(b, Math.max(a, x)); }
  function fmt(x, u) { return r2(x).toLocaleString('id-ID') + (u ? ' ' + u : ''); }
  function range(n) { var a = []; for (var i = 0; i <= n; i++) a.push(i); return a; }

  var kinds = {
    /* N' = N + rN(1 - N/K) - hN */
    logistic: function (v, c) {
      var n = c.steps || 30, N = v.n0, s = [N], peak = N;
      for (var t = 1; t <= n; t++) { N = Math.max(0, N + v.r * N * (1 - N / v.k) - v.h * N); s.push(N); peak = Math.max(peak, N); }
      var fin = s[n], tone = fin < 1 ? 'bad' : fin < v.n0 * 0.95 ? 'warn' : 'ok';
      var label = fin < 1 ? 'Populasi punah' : fin < v.n0 * 0.95 ? 'Populasi menurun dari kondisi awal'
        : fin < 0.8 * v.k ? 'Populasi bertambah, belum mencapai daya dukung' : 'Populasi stabil mendekati daya dukung';
      var u = c.unit;
      return { labels: range(n), series: [[c.series, s]], tone: tone, label: label,
        stats: [['Nilai akhir', fmt(fin, u)], ['Nilai puncak', fmt(peak, u)], ['Daya dukung', fmt(v.k, u)]], final: { value: r2(fin) } };
    },

    /* Mangsa P dan pemangsa Q (tanggapan fungsional sederhana) */
    predprey: function (v, c) {
      var n = c.steps || 40, K = c.K, m = c.m || 0.08, e = 0.6, P = v.prey0, Q = v.pred0, sp = [P], sq = [Q];
      for (var t = 1; t <= n; t++) {
        var f = P / (P + K / 4);
        var nP = Math.max(0, P + v.r * P * (1 - P / K) - v.a * Q * f);
        var nQ = Math.max(0, Q + e * v.a * Q * f - m * Q);
        P = nP; Q = nQ; sp.push(P); sq.push(Q);
      }
      var ext = []; if (P < 1) ext.push(c.prey); if (Q < 1) ext.push(c.pred);
      var label = ext.length ? 'Punah: ' + ext.join(', ') : 'Keduanya bertahan';
      return { labels: range(n), series: [[c.prey, sp], [c.pred, sq]], tone: ext.length ? 'bad' : 'ok', label: label,
        stats: [[c.prey + ' (akhir)', fmt(P)], [c.pred + ' (akhir)', fmt(Q)]], final: { prey: r2(P), pred: r2(Q) } };
    },

    /* S' = S + masuk - keluar - d*S */
    stock: function (v, c) {
      var n = c.steps || 30, S = v.s0, s = [S], hi = S, lo = S, d = v.decay / 100;
      for (var t = 1; t <= n; t++) { S = Math.max(0, S + v.inflow - v.outflow - d * S); s.push(S); hi = Math.max(hi, S); lo = Math.min(lo, S); }
      var bad = c.dir === 'min' ? S < c.limit : S > c.limit;
      var label = bad ? (c.dir === 'min' ? 'Di bawah ambang aman (' + fmt(c.limit, c.unit) + ')' : 'Melewati ambang aman (' + fmt(c.limit, c.unit) + ')')
                      : 'Masih dalam batas aman (' + fmt(c.limit, c.unit) + ')';
      var lim = []; for (var i = 0; i <= n; i++) lim.push(c.limit);
      return { labels: range(n), series: [[c.series, s], ['Ambang aman', lim]], dashed: ['Ambang aman'], tone: bad ? 'bad' : 'ok', label: label,
        stats: [['Nilai akhir', fmt(S, c.unit)], ['Perubahan dari awal', (S - v.s0 >= 0 ? '+' : '') + fmt(S - v.s0, c.unit)], ['Tertinggi', fmt(hi, c.unit)], ['Terendah', fmt(lo, c.unit)]],
        final: { value: r2(S) } };
    },

    /* H' = H + pemulihan(1 - H/100) - d * max(0, tekanan - toleransi) */
    recovery: function (v, c) {
      var n = c.steps || 30, H = v.h0, s = [H], lo = H, d = c.d || 1;
      var dmg = d * Math.max(0, v.stress - v.tolerance);
      for (var t = 1; t <= n; t++) { H = clamp(H + v.recovery * (1 - H / 100) - dmg, 0, 100); s.push(H); lo = Math.min(lo, H); }
      var cat = H >= 70 ? 'Sehat' : H >= 40 ? 'Terganggu' : 'Kritis', tone = H >= 70 ? 'ok' : H >= 40 ? 'warn' : 'bad';
      var note = dmg === 0 ? 'Tekanan masih di bawah toleransi.' : 'Tekanan melampaui toleransi.';
      return { labels: range(n), series: [[c.name + ' (%)', s]], tone: tone, label: cat + ' — ' + note,
        stats: [['Nilai akhir', fmt(H, '%')], ['Nilai terendah', fmt(lo, '%')], ['Kerusakan per langkah', fmt(dmg)]], final: { value: r2(H) } };
    },

    /* v(t) = dasar + tren*t + amplitudo*sin(2*pi*t/12), 24 bulan */
    cycle: function (v, c) {
      var n = 23, s = [], hi = -Infinity, lo = Infinity, sum = 0, cnt = 0;
      for (var t = 0; t <= n; t++) {
        var x = v.base + v.trend * t + v.amp * Math.sin(2 * Math.PI * t / 12);
        if (c.clamp0) x = Math.max(0, x);
        s.push(x); hi = Math.max(hi, x); lo = Math.min(lo, x); sum += x; if (x > v.threshold) cnt++;
      }
      var lim = s.map(function () { return v.threshold; });
      return { labels: s.map(function (_, i) { return i + 1; }), series: [[c.series, s], ['Ambang', lim]], dashed: ['Ambang'],
        tone: cnt === 0 ? 'ok' : cnt <= 6 ? 'warn' : 'bad', label: cnt + ' dari 24 bulan di atas ambang (' + fmt(v.threshold, c.unit) + ')',
        stats: [['Tertinggi', fmt(hi, c.unit)], ['Terendah', fmt(lo, c.unit)], ['Rata-rata', fmt(sum / 24, c.unit)], ['Bulan di atas ambang', cnt + ' bulan']],
        final: { max: r2(hi), min: r2(lo), months_over: cnt }, xlabel: 'Bulan' };
    },

    /* Skor 0-100 per faktor terhadap rentang ideal; total = rata-rata */
    balance: function (v, c) {
      var tot = 0, stats = [], per = {};
      c.factors.forEach(function (f) {
        var x = v[f.key], lo = f.ideal[0], hi = f.ideal[1], d = x < lo ? lo - x : x > hi ? x - hi : 0;
        var sc = d === 0 ? 100 : Math.max(0, 100 * (1 - d / f.tol));
        tot += sc; per[f.key] = r2(sc);
        stats.push(['Skor ' + f.label.toLowerCase() + ' (ideal ' + lo + '–' + hi + (f.unit ? ' ' + f.unit : '') + ')', r2(sc)]);
      });
      var score = Math.round(tot / c.factors.length);
      var cat = score >= 70 ? 'Healthy' : score >= 40 ? 'Disturbed' : 'Critical';
      return { labels: null, series: null, big: score, tone: score >= 70 ? 'ok' : score >= 40 ? 'warn' : 'bad', label: cat, stats: stats,
        final: { score: score, category: cat.toLowerCase(), factors: per } };
    }
  };

  function make(kind, config, slug) {
    var chart = null;
    function run(values) {
      var res = kinds[kind](values, config);
      var summary = { model: slug, kind: kind, label: res.label, tone: res.tone, final: res.final,
        stats: res.stats.map(function (s) { return [String(s[0]), String(s[1])]; }) };
      if (res.big !== undefined) summary.score = res.big;
      return { r: res, summary: summary };
    }
    function render(out) {
      var r = out.r, box = document.getElementById('chart-box'), canvas = document.getElementById('sim-chart');
      if (chart) { chart.destroy(); chart = null; }
      if (box) box.hidden = !r.series;
      if (r.series && canvas && root.Chart) {
        var dashed = r.dashed || [];
        chart = new root.Chart(canvas, { type: 'line',
          data: { labels: r.labels, datasets: r.series.map(function (s, i) {
            var d = dashed.indexOf(s[0]) >= 0;
            return { label: s[0], data: s[1], borderColor: d ? '#7a7a7a' : COLORS[i % 4], backgroundColor: d ? '#7a7a7a' : COLORS[i % 4],
              borderDash: d ? [6, 5] : [], pointRadius: d ? 0 : 2, tension: .25 };
          }) },
          options: { responsive: true, maintainAspectRatio: false, animation: false,
            scales: { x: { title: { display: true, text: config.xlabel || r.xlabel || 'Langkah' } }, y: { beginAtZero: kind !== 'cycle' } } } });
      }
      var html = '';
      if (r.big !== undefined) html += '<div class="score-big">' + r.big + '<small>/100</small></div>';
      html += '<p class="badge badge-' + (r.tone === 'warn' ? 'warn' : r.tone === 'bad' ? 'bad' : 'ok') + '">' + r.label + '</p>';
      html += '<table class="table"><tbody>' + r.stats.map(function (s) { return '<tr><td>' + s[0] + '</td><td>' + s[1] + '</td></tr>'; }).join('') + '</tbody></table>';
      if (r.big !== undefined) html += '<div class="bar"><span style="width:' + r.big + '%"></span></div>';
      document.getElementById('sim-result').innerHTML = html;
    }
    function clear() {
      if (chart) { chart.destroy(); chart = null; }
      var box = document.getElementById('chart-box'); if (box) box.hidden = true;
      document.getElementById('sim-result').innerHTML = '<p class="muted">Tekan <strong>Run</strong> untuk melihat hasil.</p>';
    }
    return { run: run, render: render, clear: clear };
  }

  root.Engine = { make: make, kinds: kinds };
  if (typeof module !== 'undefined') module.exports = root.Engine;
})(typeof window !== 'undefined' ? window : globalThis);
