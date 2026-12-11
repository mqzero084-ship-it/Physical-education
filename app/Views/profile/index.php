<?php
/**
 * پروفایل مدیر — نمایش، ویرایش اطلاعات و تغییر رمز
 * متغیرها: $me
 */
$pageTitle = 'پروفایل';
$err = fn(string $key) => error_of($key) ? '<div class="invalid-feedback">' . e(error_of($key)) . '</div>' : '';
$cls = fn(string $key) => error_of($key) ? ' is-invalid' : '';
?>
<div class="row g-4">
  <!-- کارت اطلاعات -->
  <div class="col-lg-4">
    <div class="card text-center">
      <div class="card-body" style="padding:1.8rem 1.25rem">
        <div class="avatar avatar-lg bg-primary" style="margin:0 auto .8rem"><?= e(fa_initial($me['full_name'])) ?></div>
        <h4><?= e($me['full_name']) ?></h4>
        <p class="text-muted mb-2"><?= e($me['username']) ?></p>
        <span class="badge bg-primary badge-status">مدیر سامانه</span>
        <hr>
        <div class="row text-center" style="row-gap:.6rem">
          <div class="col-6"><div class="fw-bold"><?= e($me['email'] ?: '—') ?></div><small class="text-muted">ایمیل</small></div>
          <div class="col-6"><div class="fw-bold"><?= e(fa_datetime($me['last_login'])) ?></div><small class="text-muted">آخرین ورود</small></div>
        </div>
        <hr>
        <small class="text-muted">عضویت: <?= e(fa_date($me['created_at'])) ?></small>
      </div>
    </div>
    <div class="card">
      <div class="card-header-custom">نکته امنیتی</div>
      <div class="card-body small text-muted">
        رمز عبور را حداقل هر چند ماه یک‌بار تغییر دهید و آن را در اختیار دیگران قرار ندهید.
        تمام فعالیت‌های سامانه در گزارش فعالیت ثبت می‌شود.
      </div>
    </div>
  </div>

  <!-- فرم‌ها -->
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-header-custom"><span><?= icon('user', 17) ?> ویرایش اطلاعات مدیر</span></div>
      <div class="card-body">
        <form method="post" action="<?= e(url('profile/update')) ?>">
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">نام و نام خانوادگی *</label>
              <input type="text" class="form-control<?= $cls('full_name') ?>" name="full_name" value="<?= old('full_name') ?: e($me['full_name']) ?>" required>
              <?= $err('full_name') ?>
            </div>
            <div class="col-md-6">
              <label class="form-label">نام کاربری (لاتین) *</label>
              <input type="text" class="form-control<?= $cls('username') ?>" name="username" value="<?= old('username') ?: e($me['username']) ?>" required>
              <?= $err('username') ?>
            </div>
            <div class="col-md-12">
              <label class="form-label">ایمیل (برای بازیابی رمز عبور)</label>
              <input type="email" class="form-control<?= $cls('email') ?>" name="email" value="<?= old('email') ?: e($me['email'] ?? '') ?>">
              <?= $err('email') ?>
            </div>
          </div>
          <button type="submit" class="btn btn-dark mt-3"><?= icon('save', 16) ?> ذخیره اطلاعات</button>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header-custom"><span><?= icon('key', 17) ?> تغییر رمز عبور</span></div>
      <div class="card-body">
        <form method="post" action="<?= e(url('profile/password')) ?>">
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">رمز عبور فعلی *</label>
              <input type="password" class="form-control<?= $cls('current_password') ?>" name="current_password" required>
              <?= $err('current_password') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">رمز عبور جدید * (حداقل ۶ کاراکتر)</label>
              <input type="password" class="form-control<?= $cls('new_password') ?>" name="new_password" minlength="6" required>
              <?= $err('new_password') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">تکرار رمز جدید *</label>
              <input type="password" class="form-control<?= $cls('new_password2') ?>" name="new_password2" minlength="6" required>
              <?= $err('new_password2') ?>
            </div>
          </div>
          <button type="submit" class="btn btn-dark mt-3"><?= icon('key', 16) ?> تغییر رمز</button>
        </form>
      </div>
    </div>
  </div>
</div>
