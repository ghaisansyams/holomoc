(function () {
  var tree = document.querySelector('.wm-tree'); if (!tree) return;
  var csrf = document.querySelector('meta[name=csrf-token]'); csrf = csrf ? csrf.content : '';

  // Bring the row being edited into view inside the scrolling sidebar.
  var here = tree.querySelector('.wm-node.active');
  if (here) {
    var box = here.parentElement;
    while (box && box !== document.body && !(box.scrollHeight > box.clientHeight + 4 && /(auto|scroll)/.test(getComputedStyle(box).overflowY))) box = box.parentElement;
    if (box && box !== document.body) box.scrollTop = Math.max(0, here.offsetTop - box.offsetTop - box.clientHeight / 3);
  }

  tree.addEventListener('click', function (e) {
    var caret = e.target.closest('.wm-caret, .wm-open');
    if (caret && tree.contains(caret)) {
      var node = caret.closest('.wm-node');
      var open = node.classList.toggle('open');
      node.querySelectorAll(':scope > .wm-row > .wm-caret, :scope > .wm-row > .wm-open').forEach(function (c) { c.setAttribute('aria-expanded', open ? 'true' : 'false'); });
      return;
    }
    var eye = e.target.closest('.wm-eye');
    if (!eye) return;
    var show = eye.dataset.visible !== '1';
    eye.disabled = true;
    fetch(tree.dataset.toggleUrl, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'Content-Type': 'application/json' },
      body: JSON.stringify({ type: eye.dataset.type, ref: eye.dataset.ref, visible: show })
    }).then(function (r) { if (!r.ok) throw new Error('failed'); return r.json(); }).then(function () {
      eye.dataset.visible = show ? '1' : '0';
      eye.firstElementChild.className = 'bi ' + (show ? 'bi-eye' : 'bi-eye-slash');
      eye.title = show ? 'Shown on the website. Click to hide.' : 'Hidden on the website. Click to show.';
      eye.closest('.wm-node').classList.toggle('wm-off', !show);
    }).catch(function () { alert('Could not change this item. Reload the page and try again.'); })
      .finally(function () { eye.disabled = false; });
  });
})();

/* Tooltip for the collapsed (icon only) sidebar */
(function () {
  var tip = document.createElement('div'); tip.className = 'wm-tip'; tip.hidden = true; document.body.appendChild(tip);
  var held = null;
  function mini() { var w = document.querySelector('.sidebar-wrapper'); return w && w.classList.contains('mini'); }
  function release() { if (held) { held.setAttribute('title', held.dataset.tip); held = null; } tip.hidden = true; }
  document.addEventListener('mouseover', function (e) {
    if (!mini()) return;
    var a = e.target.closest('#sidebar .sidebar-link, #sidebar .wm-name');
    if (!a) { release(); return; }
    if (a === held) return;
    release();
    var t = a.getAttribute('title'); if (!t) return;
    a.dataset.tip = t; a.removeAttribute('title'); held = a;
    var r = a.getBoundingClientRect();
    tip.textContent = t; tip.hidden = false; tip.style.top = (r.top + r.height / 2) + 'px'; tip.style.left = (r.right + 10) + 'px';
  });
  document.addEventListener('mouseleave', release, true);
  document.addEventListener('click', release);
})();
