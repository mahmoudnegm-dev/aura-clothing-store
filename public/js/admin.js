(function () {
  var toggle = document.querySelector('[data-side-toggle]');
  var side = document.querySelector('[data-side]');
  if (toggle && side) {
    toggle.addEventListener('click', function () { side.classList.toggle('is-open'); });
  }

  // variant rows
  var wrap = document.querySelector('[data-variants]');
  var addBtn = document.querySelector('[data-variant-add]');
  if (wrap && addBtn) {
    var index = wrap.querySelectorAll('tbody tr').length;
    addBtn.addEventListener('click', function () {
      var tpl = document.getElementById('variant-row-template').innerHTML.replace(/__INDEX__/g, index++);
      var tr = document.createElement('tr');
      tr.innerHTML = tpl;
      wrap.querySelector('tbody').appendChild(tr);
    });
    wrap.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-variant-remove]');
      if (btn) {
        var tr = btn.closest('tr');
        var id = tr.querySelector('input[name$="[id]"]');
        if (id && id.value) {
          var del = document.createElement('input');
          del.type = 'hidden';
          del.name = id.name.replace('[id]', '[delete]');
          del.value = '1';
          tr.appendChild(del);
          tr.style.display = 'none';
        } else {
          tr.remove();
        }
      }
    });
  }

  // confirm destructive actions
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.dataset.confirm)) { e.preventDefault(); }
    });
  });

  // color hex live preview
  document.querySelectorAll('input[type="color"][data-hex-target]').forEach(function (input) {
    input.addEventListener('input', function () {
      var target = document.querySelector(input.dataset.hexTarget);
      if (target) { target.value = input.value; }
    });
  });
})();
