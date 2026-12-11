/* ============================================================
   سامانه مدیریت تربیت بدنی — جاوااسکریپت سفارشی (بدون کتابخانه)
   کاملاً آفلاین
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {

  /* ---------- منوی موبایل سایدبار ---------- */
  var menuToggle = document.getElementById('menuToggle');
  var sidebar = document.getElementById('sidebar');
  var overlay = document.getElementById('sidebarOverlay');

  if (menuToggle && sidebar) {
    menuToggle.addEventListener('click', function () {
      sidebar.classList.toggle('show');
      if (overlay) overlay.classList.toggle('show');
    });
  }
  if (overlay) {
    overlay.addEventListener('click', function () {
      sidebar.classList.remove('show');
      overlay.classList.remove('show');
    });
  }

  /* ---------- دراپ‌داون (جایگزین Bootstrap) ---------- */
  document.querySelectorAll('.dropdown-toggle').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var dd = btn.closest('.dropdown');
      var isOpen = dd.classList.contains('show');
      document.querySelectorAll('.dropdown.show').forEach(function (o) { o.classList.remove('show'); });
      if (!isOpen) dd.classList.add('show');
    });
  });
  document.addEventListener('click', function () {
    document.querySelectorAll('.dropdown.show').forEach(function (o) { o.classList.remove('show'); });
  });

  /* ---------- انتخاب همه چک‌باکس‌ها ---------- */
  var selectAll = document.getElementById('selectAll');
  if (selectAll) {
    selectAll.addEventListener('change', function () {
      var boxes = document.querySelectorAll('tbody input[type="checkbox"].row-check');
      boxes.forEach(function (cb) { cb.checked = selectAll.checked; });
      updateBulkBar();
    });
  }

  /* نمایش/مخفی کردن نوار عملیات گروهی */
  function updateBulkBar() {
    var bar = document.getElementById('bulkBar');
    if (!bar) return;
    var checked = document.querySelectorAll('tbody input.row-check:checked').length;
    bar.style.display = checked > 0 ? 'flex' : 'none';
    var cnt = document.getElementById('bulkCount');
    if (cnt) cnt.textContent = checked;
  }
  document.querySelectorAll('tbody input.row-check').forEach(function (cb) {
    cb.addEventListener('change', updateBulkBar);
  });
  if (document.getElementById('bulkBar')) updateBulkBar();

  /* ---------- حذف با تأیید ---------- */
  document.querySelectorAll('form[data-confirm], a[data-confirm]').forEach(function (el) {
    var handler = function (e) {
      if (!window.confirm(el.getAttribute('data-confirm'))) {
        e.preventDefault();
        e.stopPropagation();
      }
    };
    if (el.tagName === 'FORM') {
      el.addEventListener('submit', handler);
    } else {
      el.addEventListener('click', handler);
    }
  });

  /* ---------- خودکار چاپ صفحه گزارش ---------- */
  var body = document.body;
  if (body.hasAttribute('data-autoprint')) {
    window.print();
  }

  /* ---------- نمایش/مخفی رمز عبور ---------- */
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.getAttribute('data-toggle-password'));
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
    });
  });
});
