// Thêm/xóa dòng sản phẩm động cho phiếu nhập / phiếu xuất
(function () {
  var wrap = document.getElementById('lines');
  var tpl = document.getElementById('line-tpl');
  if (!wrap || !tpl) return;
  function recalc() {
    var total = 0;
    wrap.querySelectorAll('.line').forEach(function (r) {
      var q = parseFloat(r.querySelector('[name="qty[]"]').value) || 0;
      var p = r.querySelector('[name="price[]"]');
      if (p) total += q * (parseFloat(p.value) || 0);
    });
    var t = document.getElementById('total');
    if (t) t.textContent = total.toLocaleString('vi-VN') + '₫';
  }
  function add() {
    wrap.insertAdjacentHTML('beforeend', tpl.innerHTML);
    recalc();
  }
  document.getElementById('add-line').addEventListener('click', add);
  wrap.addEventListener('click', function (e) {
    var b = e.target.closest('.rm-line');
    if (b && wrap.querySelectorAll('.line').length > 1) { b.closest('.line').remove(); recalc(); }
  });
  wrap.addEventListener('input', recalc);
  wrap.addEventListener('change', function (e) {
    var s = e.target.closest('select[name="sp[]"]');
    if (s) { var pr = s.closest('.line').querySelector('[name="price[]"]'); if (pr && !pr.value) pr.value = s.selectedOptions[0].dataset.cost || ''; recalc(); }
  });
  add();
})();
