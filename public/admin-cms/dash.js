(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.querySelectorAll('.dc-num').forEach(function (el) {
    var to = parseInt(el.getAttribute('data-to'), 10) || 0;
    if (reduce || to < 1) { el.textContent = to.toLocaleString(); return; }
    var t0 = null, dur = 900 + Math.min(to, 200) * 3;
    function step(t) { t0 = t0 || t; var k = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - k, 3); el.textContent = Math.round(to * e).toLocaleString(); if (k < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  });
  if (reduce || !window.matchMedia('(hover: hover)').matches) return;
  document.querySelectorAll('.dcard').forEach(function (c) {
    c.addEventListener('pointermove', function (e) {
      var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      c.classList.add('is-live');
      c.style.setProperty('--ry', ((x - .5) * 10).toFixed(2) + 'deg');
      c.style.setProperty('--rx', ((.5 - y) * 8).toFixed(2) + 'deg');
      c.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
      c.style.setProperty('--my', (y * 100).toFixed(1) + '%');
    });
    c.addEventListener('pointerleave', function () { c.classList.remove('is-live'); c.style.removeProperty('--rx'); c.style.removeProperty('--ry'); });
  });
})();
