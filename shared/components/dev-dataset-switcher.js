/**
 * Dev-only dataset switcher — visible only when ?dev=1 in URL
 * Never appears in public templates.
 *
 * Usage: include in page, call DevSwitcher.init({ datasets: [...] })
 *
 * When active, adds a floating toggle at top-left to switch between
 * fixture datasets (e.g., atelier-coffee ↔ blackstone-grill).
 */
var DevSwitcher = (function() {
  function isDev() {
    return new URLSearchParams(window.location.search).has('dev');
  }

  function init(options) {
    if (!isDev()) return;
    var datasets = options.datasets || [];
    var onChange = options.onChange || function() {};

    var bar = document.createElement('div');
    bar.className = 'dev-switcher-bar';
    bar.innerHTML = '<span class="dev-label">DEV</span>' +
      datasets.map(function(ds, i) {
        return '<button class="dev-btn' + (i === 0 ? ' active' : '') + '" data-ds="' + ds.id + '">' +
          ds.label + '</button>';
      }).join('');

    document.body.appendChild(bar);

    bar.querySelectorAll('.dev-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        bar.querySelectorAll('.dev-btn').forEach(function(b) { b.classList.remove('active'); });
        btn.classList.add('active');
        onChange(btn.dataset.ds);
      });
    });
  }

  return { init: init, isDev: isDev };
})();

/* Dev switcher styles (injected only when dev mode active) */
(function() {
  if (!new URLSearchParams(window.location.search).has('dev')) return;
  var style = document.createElement('style');
  style.textContent = [
    '.dev-switcher-bar{position:fixed;top:16px;left:16px;z-index:9999;',
    'background:rgba(0,0,0,.85);backdrop-filter:blur(8px);',
    'border-radius:999px;padding:4px;display:flex;gap:2px;align-items:center}',
    '.dev-label{color:#ff6b6b;font-size:10px;font-weight:800;padding:4px 8px;letter-spacing:1px}',
    '.dev-btn{padding:6px 14px;border-radius:999px;border:none;cursor:pointer;',
    'font-family:inherit;font-size:12px;font-weight:600;background:transparent;color:#fff;transition:all .2s}',
    '.dev-btn.active{background:#CFAA8E;color:#1a1a1a}',
    '.dev-btn:hover:not(.active){background:rgba(255,255,255,.15)}'
  ].join('');
  document.head.appendChild(style);
})();
