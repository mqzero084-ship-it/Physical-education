<?php
/**
 * تنظیمات سامانه
 * متغیرها: $settings
 */
$pageTitle = 'تنظیمات';
$val = fn(string $key, string $default = '') => e($settings[$key] ?? $default);
?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header-custom"><span><?= icon('gear', 17) ?> تنظیمات عمومی سامانه</span></div>
      <div class="card-body">
        <form method="post" action="<?= e(url('settings/save')) ?>">
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">نام دانشگاه / مؤسسه</label>
              <input type="text" class="form-control" name="academy_name" value="<?= $val('academy_name') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">مرکز تربیت بدنی</label>
              <input type="text" class="form-control" name="pe_center" value="<?= $val('pe_center') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">سهمیه پیش‌فرض مرخصی ورزشی</label>
              <input type="number" class="form-control" name="default_pe_quota" value="<?= $val('default_pe_quota', '6') ?>" min="0" max="30">
              <small class="text-muted">هنگام ثبت دانشجوی جدید به‌عنوان مقدار اولیه پیشنهاد می‌شود.</small>
            </div>
            <div class="col-md-6">
              <label class="form-label">یادداشت سال تحصیلی</label>
              <input type="text" class="form-control" name="academic_year_note" value="<?= $val('academic_year_note') ?>" placeholder="مثلاً سال تحصیلی ۱۴۰۴-۱۴۰۵">
            </div>
          </div>
          <button type="submit" class="btn btn-dark mt-3"><?= icon('save', 16) ?> ذخیره تنظیمات</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header-custom"><span><?= icon('file', 17) ?> راهنمای سریع</span></div>
      <div class="card-body small text-muted">
        <p><strong>دوره‌ها:</strong> از منوی «دوره‌ها» دوره‌های ورودی (۱۴۰۱، ۱۴۰۲، ۱۴۰۳...) را مدیریت کنید. هر دوره والد دانشجویان خود است.</p>
        <p><strong>دانشجویان:</strong> با «افزودن دانشجو» و انتخاب دوره، اطلاعات سه‌گانه (اصلی/ثانویه/تکمیلی) را ثبت کنید.</p>
        <p><strong>گزارش‌ها:</strong> خروجی CSV / Excel / PDF با فیلتر دوره از صفحه «گزارش‌ها».</p>
        <p class="mb-0"><strong>بازیابی رمز:</strong> از صفحه ورود، با نام کاربری + تأیید ایمیل ثبت‌شده.</p>
      </div>
    </div>
  </div>
</div>
