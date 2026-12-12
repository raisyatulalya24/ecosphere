/* ECOSPHERE — kontrol bersama simulator: parameter, Run, Reset, Simpan Eksperimen. */
(function () {
  'use strict';
  var root = document.getElementById('sim-root');
  if (!root) return;

  var slug = root.dataset.slug;
  var params = JSON.parse(root.dataset.params);
  var model = (window.SimModels && window.SimModels[slug]) ||
    window.Engine.make(root.dataset.kind, JSON.parse(root.dataset.config || '{}'), slug);
  var csrf = document.querySelector('meta[name="csrf-token"]').content;
  var controls = document.getElementById('sim-controls');
  var btnRun = document.getElementById('btn-run');
  var btnReset = document.getElementById('btn-reset');
  var savePanel = document.getElementById('save-panel');
  var saveBtn = document.getElementById('btn-save');
  var msg = document.getElementById('save-msg');
  var inputs = {};
  var last = null;
  var PRESET_NAMES = ['Hutan Hujan', 'Gurun', 'Tundra'];

  function clamp(p, v) {
    v = Number(v);
    if (!isFinite(v)) v = p.default;
    return Math.min(p.max, Math.max(p.min, v));
  }

  function build() {
    params.forEach(function (p) {
      var wrap = document.createElement('div');
      wrap.className = 'field';
      var id = 'p_' + p.key;
      var unit = p.unit ? ' (' + p.unit + ')' : '';
      wrap.innerHTML = '<label for="' + id + '">' + p.label + unit + '</label>';
      var main;
      if (p.key === 'preset') {
        main = document.createElement('select');
        main.id = id;
        PRESET_NAMES.forEach(function (n, i) { main.add(new Option(n, i)); });
        main.value = p.default;
        wrap.appendChild(main);
        inputs[p.key] = { get: function () { return main.value; }, set: function (v) { main.value = v; } };
      } else {
        var row = document.createElement('div'); row.className = 'range-row';
        var range = document.createElement('input');
        range.type = 'range'; range.min = p.min; range.max = p.max; range.step = p.step; range.value = p.default;
        var num = document.createElement('input');
        num.type = 'number'; num.id = id; num.min = p.min; num.max = p.max; num.step = p.step; num.value = p.default;
        range.addEventListener('input', function () { num.value = range.value; });
        num.addEventListener('input', function () { if (num.value !== '') range.value = num.value; });
        num.addEventListener('change', function () { num.value = clamp(p, num.value); range.value = num.value; });
        row.appendChild(range); row.appendChild(num); wrap.appendChild(row);
        inputs[p.key] = { get: function () { return num.value; },
          set: function (v) { num.value = v; range.value = v; } };
      }
      var hint = document.createElement('small');
      hint.className = 'muted'; hint.textContent = 'Rentang ' + p.min + ' – ' + p.max;
      wrap.appendChild(hint);
      controls.appendChild(wrap);
    });
  }

  function values() {
    var v = {};
    params.forEach(function (p) {
      v[p.key] = clamp(p, inputs[p.key].get());   // nilai di luar batas dikoreksi ke batas
      inputs[p.key].set(v[p.key]);
    });
    return v;
  }

  function showMsg(html, ok) {
    msg.className = 'alert ' + (ok ? 'alert-ok' : 'alert-bad');
    msg.innerHTML = html;
    msg.hidden = false;
  }

  btnRun.addEventListener('click', function () {
    var v = values();
    var res = model.run(v);
    model.render(res);
    last = { parameters: v, result_summary: res.summary };   // model khusus: res.summary; mesin: ringkasan sama
    saveBtn.disabled = false;
    msg.hidden = true;
  });

  btnReset.addEventListener('click', function () {
    params.forEach(function (p) { inputs[p.key].set(p.default); });
    last = null; saveBtn.disabled = true; msg.hidden = true;
    model.clear();
  });

  saveBtn.addEventListener('click', function () {
    if (!last) return;
    saveBtn.disabled = true;
    fetch(root.dataset.saveUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: JSON.stringify({
        title: document.getElementById('exp-title').value,
        notes: document.getElementById('exp-notes').value,
        parameters: last.parameters,
        result_summary: last.result_summary
      })
    }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, status: r.status, body: j }; }); })
      .then(function (r) {
        saveBtn.disabled = false;
        if (r.ok) {
          showMsg(r.body.message + ' <a href="' + r.body.url + '">Lihat eksperimen</a> · <a href="' + root.dataset.myUrl + '">Eksplorasi Saya</a>', true);
        } else if (r.status === 422) {
          var errs = [];
          Object.keys(r.body.errors || {}).forEach(function (k) { errs = errs.concat(r.body.errors[k]); });
          showMsg('<ul>' + errs.map(function (e) { return '<li>' + e.replace(/</g, '&lt;') + '</li>'; }).join('') + '</ul>', false);
        } else {
          showMsg('Terjadi kesalahan (' + r.status + '). Muat ulang halaman lalu coba lagi.', false);
        }
      })
      .catch(function () { saveBtn.disabled = false; showMsg('Gagal menghubungi server.', false); });
  });

  build();
  model.clear();
  saveBtn.disabled = true;
})();
