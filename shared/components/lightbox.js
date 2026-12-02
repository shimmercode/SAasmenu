/**
 * Lightbox — shared lightbox component
 * Usage: Lightbox.open(src) / Lightbox.close()
 * Requires: <div id="lightbox-root"></div> in DOM, or call Lightbox.init()
 */
var Lightbox = (function() {
  var overlay, img, closeBtn;
  var isOpen = false;

  function init() {
    if (document.getElementById('lightbox-root')) return;
    var root = document.createElement('div');
    root.id = 'lightbox-root';
    root.className = 'lightbox-overlay';
    root.innerHTML = '<div class="lightbox-container">' +
      '<button class="lightbox-close" aria-label="بستن">&times;</button>' +
      '<img class="lightbox-img" src="" alt="">' +
      '</div>';
    document.body.appendChild(root);
    overlay = root;
    img = root.querySelector('.lightbox-img');
    closeBtn = root.querySelector('.lightbox-close');

    closeBtn.addEventListener('click', close);
    overlay.addEventListener('click', function(e) {
      if (e.target === overlay) close();
    });
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && isOpen) close();
    });
  }

  function open(src, alt) {
    init();
    img.src = src;
    img.alt = alt || '';
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    isOpen = true;
  }

  function close() {
    if (!overlay) return;
    overlay.classList.remove('open');
    document.body.style.overflow = '';
    isOpen = false;
    setTimeout(function() { img.src = ''; }, 300);
  }

  return { init: init, open: open, close: close, isOpen: function() { return isOpen; } };
})();

/* Lightbox styles (injected) */
(function() {
  var style = document.createElement('style');
  style.textContent = [
    '.lightbox-overlay{position:fixed;inset:0;z-index:1000;background:rgba(0,0,0,.92);',
    'display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;',
    'transition:opacity .25s ease}',
    '.lightbox-overlay.open{opacity:1;pointer-events:auto}',
    '.lightbox-container{position:relative;max-width:92vw;max-height:90vh}',
    '.lightbox-img{max-width:92vw;max-height:88vh;object-fit:contain;border-radius:12px}',
    '.lightbox-close{position:absolute;top:-40px;right:0;width:36px;height:36px;',
    'border-radius:50%;background:rgba(255,255,255,.15);border:none;color:#fff;',
    'font-size:22px;cursor:pointer;display:grid;place-items:center}',
    '.lightbox-close:hover{background:rgba(255,255,255,.3)}'
  ].join('');
  document.head.appendChild(style);
})();
