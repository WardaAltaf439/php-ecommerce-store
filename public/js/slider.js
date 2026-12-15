// Home page banner slider (sirf tab chalta hai jab page par slider ho)
(function () {
  var slider = document.getElementById('homeSlider');
  if (!slider) { return; }

  var slides  = slider.querySelectorAll('.slide');
  var dotsBox = slider.querySelector('.slider-dots');
  var prev    = slider.querySelector('.slider-arrow.prev');
  var next    = slider.querySelector('.slider-arrow.next');
  var index   = 0;
  var timer   = null;
  var dots    = [];

  if (slides.length < 2) {
    slider.classList.add('single');
    return;
  }

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  for (var i = 0; i < slides.length; i++) {
    (function (n) {
      var dot = document.createElement('button');
      dot.type = 'button';
      dot.setAttribute('aria-label', 'Go to slide ' + (n + 1));
      dot.addEventListener('click', function () { go(n); restart(); });
      dotsBox.appendChild(dot);
      dots.push(dot);
    })(i);
  }

  function go(n) {
    index = (n + slides.length) % slides.length;
    for (var k = 0; k < slides.length; k++) {
      slides[k].classList.toggle('active', k === index);
      dots[k].classList.toggle('active', k === index);
    }
  }

  function start() { if (!reduceMotion) { timer = setInterval(function () { go(index + 1); }, 5000); } }
  function stop() { clearInterval(timer); }
  function restart() { stop(); start(); }

  prev.addEventListener('click', function () { go(index - 1); restart(); });
  next.addEventListener('click', function () { go(index + 1); restart(); });
  slider.addEventListener('mouseenter', stop);
  slider.addEventListener('mouseleave', start);

  go(0);
  start();
})();
