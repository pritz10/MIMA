(function () {
  if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var io = new IntersectionObserver(function (list) {
    list.forEach(function (x) {
      if (x.isIntersecting) { x.target.classList.remove('js-hide'); io.unobserve(x.target); }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.mx .reveal').forEach(function (el) { el.classList.add('js-hide'); io.observe(el); });
})();
