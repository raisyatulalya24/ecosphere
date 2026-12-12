/* ECOSPHERE — Ecosystem Balance Simulator (model edukasi sederhana, dihitung di browser). PRD Bagian 9.2 */
(function (root) {
  'use strict';
  var PRESETS = [
    { name: 'Hutan Hujan', temp: [24, 30], water: [70, 100] },
    { name: 'Gurun', temp: [30, 45], water: [5, 25] },
    { name: 'Tundra', temp: [-20, 5], water: [30, 60] }
  ];
  var TOL_TEMP = 15, TOL_WATER = 50;

  function factorScore(value, range, tol) {
    var d = 0;
    if (value < range[0]) d = range[0] - value;
    else if (value > range[1]) d = value - range[1];
    return d === 0 ? 100 : Math.max(0, 100 * (1 - d / tol));
  }

  function run(v) {
    var p = PRESETS[v.preset] || PRESETS[0];
    var ts = factorScore(v.temperature, p.temp, TOL_TEMP);
    var ws = factorScore(v.water, p.water, TOL_WATER);
    var score = Math.round((ts + ws) / 2);
    var category = score >= 70 ? 'healthy' : score >= 40 ? 'disturbed' : 'critical';
    return { preset: p, summary: { model: 'ecosystem-balance', temperature_score: Math.round(ts * 100) / 100,
      water_score: Math.round(ws * 100) / 100, score: score, category: category } };
  }

  var CAT = { healthy: ['Healthy', 'badge-ok'], disturbed: ['Disturbed', 'badge-warn'], critical: ['Critical', 'badge-bad'] };

  function render(res) {
    var s = res.summary, p = res.preset, c = CAT[s.category];
    document.getElementById('sim-result').innerHTML =
      '<div class="score-big">' + s.score + '<small>/100</small></div>' +
      '<p class="badge ' + c[1] + '">' + c[0] + '</p>' +
      '<table class="table"><tbody>' +
      '<tr><td>Preset</td><td>' + p.name + '</td></tr>' +
      '<tr><td>Suhu ideal</td><td>' + p.temp[0] + ' s.d. ' + p.temp[1] + ' °C &rarr; skor ' + s.temperature_score + '</td></tr>' +
      '<tr><td>Air ideal</td><td>' + p.water[0] + ' s.d. ' + p.water[1] + ' % &rarr; skor ' + s.water_score + '</td></tr>' +
      '</tbody></table>' +
      '<div class="bar"><span style="width:' + s.score + '%"></span></div>';
  }

  function clear() {
    document.getElementById('sim-result').innerHTML = '<p class="muted">Tekan <strong>Run</strong> untuk melihat hasil.</p>';
  }

  root.SimModels = root.SimModels || {};
  root.SimModels['ecosystem-balance'] = { run: run, render: render, clear: clear };
  if (typeof module !== 'undefined') module.exports = root.SimModels['ecosystem-balance'];
})(typeof window !== 'undefined' ? window : globalThis);
