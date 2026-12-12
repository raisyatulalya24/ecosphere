/* ECOSPHERE — Food Chain Simulator (model edukasi sederhana, dihitung di browser). PRD Bagian 9.1 */
(function (root) {
  'use strict';
  var K = 1000, STEPS = 20;
  var NAMES = { producer: 'produsen', herbivore: 'herbivora', predator: 'predator' };

  function r2(x) { return Math.round(x * 100) / 100; }

  function run(v) {
    var g = v.producer_growth;
    var P = v.producer_initial, H = v.herbivore_initial, R = v.predator_initial;
    var series = { labels: [0], producer: [P], herbivore: [H], predator: [R] };
    for (var t = 1; t <= STEPS; t++) {
      var pk = P / K, hr = H / (H + 50);
      var nP = Math.max(0, P + g * P * (1 - pk) - 0.5 * H * pk);
      var nH = Math.max(0, H + 0.2 * H * pk - 0.10 * H - 0.5 * R * hr);
      var nR = Math.max(0, R + 0.08 * R * hr - 0.05 * R);
      P = nP; H = nH; R = nR;
      series.labels.push(t); series.producer.push(P); series.herbivore.push(H); series.predator.push(R);
    }
    var fin = { producer: r2(P), herbivore: r2(H), predator: r2(R) };
    var extinct = Object.keys(fin).filter(function (k) { return fin[k] < 1; });
    var label = extinct.length === 0 ? 'Ketiganya bertahan'
      : 'Punah: ' + extinct.map(function (k) { return NAMES[k]; }).join(', ');
    return { series: series, summary: { model: 'food-chain', steps: STEPS, final: fin, extinct: extinct, label: label } };
  }

  var chart = null;
  function render(res) {
    var out = document.getElementById('sim-result');
    var f = res.summary.final;
    out.innerHTML =
      '<table class="table"><thead><tr><th>Komponen</th><th>Nilai akhir (langkah 20)</th></tr></thead><tbody>' +
      '<tr><td>Produsen</td><td>' + f.producer.toFixed(2) + '</td></tr>' +
      '<tr><td>Herbivora</td><td>' + f.herbivore.toFixed(2) + '</td></tr>' +
      '<tr><td>Predator</td><td>' + f.predator.toFixed(2) + '</td></tr></tbody></table>' +
      '<p class="badge ' + (res.summary.extinct.length ? 'badge-warn' : 'badge-ok') + '">' + res.summary.label + '</p>';
    var canvas = document.getElementById('sim-chart');
    if (canvas && root.Chart) {
      if (chart) chart.destroy();
      var s = res.series;
      chart = new root.Chart(canvas, {
        type: 'line',
        data: { labels: s.labels, datasets: [
          { label: 'Produsen', data: s.producer, borderColor: '#2f6b3a', backgroundColor: '#2f6b3a', tension: .25, pointRadius: 2 },
          { label: 'Herbivora', data: s.herbivore, borderColor: '#b08a2e', backgroundColor: '#b08a2e', tension: .25, pointRadius: 2 },
          { label: 'Predator', data: s.predator, borderColor: '#9a3b2e', backgroundColor: '#9a3b2e', tension: .25, pointRadius: 2 }
        ] },
        options: { responsive: true, maintainAspectRatio: false, animation: false,
          scales: { x: { title: { display: true, text: 'Langkah' } }, y: { beginAtZero: true, title: { display: true, text: 'Populasi' } } } }
      });
    }
  }

  function clear() {
    if (chart) { chart.destroy(); chart = null; }
    document.getElementById('sim-result').innerHTML = '<p class="muted">Tekan <strong>Run</strong> untuk melihat hasil.</p>';
  }

  root.SimModels = root.SimModels || {};
  root.SimModels['food-chain'] = { run: run, render: render, clear: clear };
  if (typeof module !== 'undefined') module.exports = root.SimModels['food-chain'];
})(typeof window !== 'undefined' ? window : globalThis);
