// Header menu, dropdown, alerts aur back-to-top
(function () {
  var header  = document.getElementById('storeHeader');
  var menuBtn = document.getElementById('menuBtn');

  // Mobile menu
  if (header && menuBtn) {
    menuBtn.addEventListener('click', function () {
      var open = header.classList.toggle('nav-open');
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Shadow jab page scroll ho
  function onScroll() {
    if (header) { header.classList.toggle('scrolled', window.scrollY > 10); }
    if (toTop) { toTop.classList.toggle('show', window.scrollY > 400); }
  }

  // User dropdown: bahar click ya Escape par band
  var userMenu = document.querySelector('.user-menu');

  if (userMenu) {
    document.addEventListener('click', function (event) {
      if (!userMenu.contains(event.target)) { userMenu.removeAttribute('open'); }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') { userMenu.removeAttribute('open'); }
    });
  }

  // Flash messages 6 second baad khud chale jayen
  var alerts = document.querySelectorAll('main > .alert');

  alerts.forEach(function (alertBox) {
    setTimeout(function () {
      alertBox.classList.add('fade');
      setTimeout(function () { alertBox.remove(); }, 600);
    }, 6000);
  });

  // Back to top button
  var toTop = document.createElement('button');
  toTop.type = 'button';
  toTop.className = 'back-to-top';
  toTop.setAttribute('aria-label', 'Back to top');
  toTop.innerHTML = '&#8593;';
  toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  document.body.appendChild(toTop);

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();

// ---------- AJAX add-to-cart, toast aur live search ----------
(function () {
  var base = document.body.getAttribute('data-base') || '';

  // Toast message
  var toastTimer = null;

  function toast(message, isError) {
    var box = document.getElementById('toast');

    if (!box) {
      box = document.createElement('div');
      box.id = 'toast';
      box.setAttribute('role', 'status');
      document.body.appendChild(box);
    }

    box.textContent = message;
    box.className = 'show' + (isError ? ' error' : '');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { box.className = ''; }, 2800);
  }

  function setCartCount(count) {
    var badge = document.getElementById('cartBadge');
    if (!badge) { return; }
    badge.textContent = count;
    badge.hidden = !(count > 0);
  }

  // Add to cart: page reload ke baghair
  document.addEventListener('submit', function (event) {
    var form = event.target;

    if (!form || !form.getAttribute || !/\/cart\/add$/.test(form.getAttribute('action') || '')) { return; }
    if (!window.fetch || !window.FormData) { return; }

    event.preventDefault();

    var button = form.querySelector('button[type="submit"]');
    if (button) { button.disabled = true; }

    fetch(form.getAttribute('action'), {
      method: 'POST',
      body: new FormData(form),
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (response) { return response.json(); })
      .then(function (data) {
        toast(data.message || 'Done.', !data.ok);
        if (data.ok) { setCartCount(data.count); }
      })
      .catch(function () { form.submit(); })
      .then(function () { if (button) { button.disabled = false; } });
  });

  // Live search suggestions
  var input = document.getElementById('searchInput');
  var box   = document.getElementById('searchSuggest');
  var timer = null;

  if (!input || !box || !window.fetch) { return; }

  function hide() { box.hidden = true; box.innerHTML = ''; }

  function render(items, query) {
    box.innerHTML = '';

    if (!items.length) {
      var empty = document.createElement('p');
      empty.className = 'suggest-empty';
      empty.textContent = 'No products found for "' + query + '"';
      box.appendChild(empty);
    }

    items.forEach(function (item) {
      var link = document.createElement('a');
      link.href = item.url;
      link.className = 'suggest-item';

      if (item.image) {
        var img = document.createElement('img');
        img.src = item.image;
        img.alt = '';
        link.appendChild(img);
      } else {
        var ph = document.createElement('span');
        ph.className = 'suggest-noimg';
        link.appendChild(ph);
      }

      var info = document.createElement('span');
      info.className = 'suggest-info';

      var name = document.createElement('strong');
      name.textContent = item.name;

      var meta = document.createElement('small');
      meta.textContent = item.category.name;

      info.appendChild(name);
      info.appendChild(meta);
      link.appendChild(info);

      var price = document.createElement('span');
      price.className = 'suggest-price';
      price.textContent = 'Rs. ' + Number(item.price).toFixed(2);
      link.appendChild(price);

      box.appendChild(link);
    });

    var all = document.createElement('a');
    all.href = base + '/products?q=' + encodeURIComponent(query);
    all.className = 'suggest-all';
    all.textContent = 'See all results';
    box.appendChild(all);

    box.hidden = false;
  }

  input.addEventListener('input', function () {
    clearTimeout(timer);

    var query = input.value.trim();

    if (query.length < 2) { hide(); return; }

    timer = setTimeout(function () {
      fetch(base + '/api/suggest?q=' + encodeURIComponent(query), { credentials: 'same-origin' })
        .then(function (response) { return response.json(); })
        .then(function (json) {
          if (input.value.trim() === query) { render(json.data || [], query); }
        })
        .catch(hide);
    }, 250);
  });

  document.addEventListener('click', function (event) {
    if (!box.contains(event.target) && event.target !== input) { hide(); }
  });

  input.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') { hide(); }
  });
})();
