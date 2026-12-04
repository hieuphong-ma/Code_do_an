// Bộ chọn số lượng +/- 
document.querySelectorAll('.qty-box').forEach(function (box) {
  var input = box.querySelector('input');
  box.querySelectorAll('button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var max = parseInt(input.max || '999', 10), min = parseInt(input.min || '1', 10);
      var v = parseInt(input.value || '1', 10) + (btn.dataset.step === '+' ? 1 : -1);
      input.value = Math.min(max, Math.max(min, v));
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });
});
// Tự gửi form giỏ hàng khi đổi số lượng
document.querySelectorAll('form[data-autosubmit] input[name="qty"]').forEach(function (i) {
  i.addEventListener('change', function () { i.form.submit(); });
});
// Xác nhận trước khi thực hiện thao tác nguy hiểm
document.addEventListener('submit', function (e) {
  var m = e.target.dataset.confirm;
  if (m && !window.confirm(m)) e.preventDefault();
});
// Xem trước ảnh upload
var fi = document.querySelector('input[type=file][data-preview]');
if (fi) fi.addEventListener('change', function () {
  var img = document.querySelector(fi.dataset.preview);
  if (img && fi.files[0]) img.src = URL.createObjectURL(fi.files[0]);
});
