(function () {
  // mobile nav
  var toggle = document.querySelector('[data-nav-toggle]');
  var nav = document.querySelector('[data-nav]');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') { nav.classList.remove('is-open'); }
    });
  }

  // flash dismiss
  document.querySelectorAll('.flash__close').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var flash = btn.closest('.flash');
      if (flash) { flash.remove(); }
    });
  });

  // gallery
  var thumbs = document.querySelectorAll('.gallery__thumb');
  var mainImage = document.querySelector('.gallery__main img');
  thumbs.forEach(function (thumb) {
    thumb.addEventListener('click', function () {
      thumbs.forEach(function (t) { t.classList.remove('is-active'); });
      thumb.classList.add('is-active');
      if (mainImage) { mainImage.src = thumb.dataset.src; }
    });
  });

  // quantity steppers
  document.querySelectorAll('.qty').forEach(function (box) {
    var input = box.querySelector('input');
    var minus = box.querySelector('[data-step="-1"]');
    var plus = box.querySelector('[data-step="1"]');
    if (!input) { return; }
    var min = parseInt(input.min || '1', 10);
    var max = parseInt(input.max || '99', 10);
    if (minus) { minus.addEventListener('click', function () { input.value = Math.max(min, (parseInt(input.value, 10) || min) - 1); input.dispatchEvent(new Event('change')); }); }
    if (plus) { plus.addEventListener('click', function () { input.value = Math.min(max, (parseInt(input.value, 10) || min) + 1); input.dispatchEvent(new Event('change')); }); }
  });

  // product variant picker
  var picker = document.querySelector('[data-product-form]');
  if (picker) {
    var data = [];
    try { data = JSON.parse(picker.dataset.variants || '[]'); } catch (e) { data = []; }
    var sizeBtns = picker.querySelectorAll('[data-size]');
    var colorBtns = picker.querySelectorAll('[data-color]');
    var hidden = picker.querySelector('[name="variant_id"]');
    var priceEl = picker.querySelector('[data-price]');
    var stockEl = picker.querySelector('[data-stock]');
    var addBtn = picker.querySelector('[data-add-to-cart]');
    var basePrice = parseFloat(picker.dataset.basePrice || '0');
    var state = { size: null, color: null };

    function currentVariant() {
      return data.find(function (v) {
        var sizeOk = !state.size || v.size === state.size;
        var colorOk = !state.color || v.color === state.color;
        return sizeOk && colorOk;
      }) || null;
    }

    function refresh() {
      var v = currentVariant();
      if (v) {
        if (hidden) { hidden.value = v.id; }
        if (priceEl) { priceEl.textContent = v.price_formatted; }
        if (stockEl) {
          stockEl.classList.toggle('is-out', v.stock < 1);
          stockEl.querySelector('span:last-child').textContent = v.stock > 0
            ? (v.stock_text || picker.dataset.inText || '')
            : (picker.dataset.outText || '');
        }
        if (addBtn) { addBtn.disabled = v.stock < 1; }
      }
    }

    sizeBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.size = btn.dataset.size;
        sizeBtns.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        refresh();
      });
    });
    colorBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.color = btn.dataset.color;
        colorBtns.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        refresh();
      });
    });

    if (sizeBtns.length) { sizeBtns[0].click(); }
    else if (colorBtns.length) { colorBtns[0].click(); }
    else { refresh(); }
  }
})();
