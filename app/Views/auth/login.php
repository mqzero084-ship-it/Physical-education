<?php
/** فرم ورود مدیر — تنها روش ورود به سامانه (ثبت‌نام وجود ندارد) */
$pageTitle = 'ورود';
?>
<div class="auth-brand">
  <div class="logo-circle" style="margin:0 auto"><?= icon('dumbbell', 30) ?></div>
  <h5><?= e(setting('academy_name', 'سامانه مدیریت تربیت بدنی')) ?></h5>
</div>
<h3 class="auth-title">ورود به حساب مدیریتی</h3>
<p class="text-muted text-center small mb-4">ورود فقط برای مدیر سامانه امکان‌پذیر است (ثبت‌نام وجود ندارد).</p>

<form method="post" action="<?= e(url('auth/login')) ?>">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label" for="username">نام کاربری</label>
    <input type="text" class="form-control <?= error_of('username') ? 'is-invalid' : '' ?>" id="username" name="username"
           value="<?= old('username') ?>" placeholder="نام کاربری را وارد کنید" autocomplete="username" required>
    <?php if (error_of('username')): ?><div class="invalid-feedback"><?= e(error_of('username')) ?></div><?php endif; ?>
  </div>
  <div class="mb-3">
    <label class="form-label" for="password">رمز عبور</label>
    <div style="display:flex;gap:.5rem">
      <input type="password" class="form-control <?= error_of('password') ? 'is-invalid' : '' ?>" id="password" name="password"
             placeholder="رمز عبور را وارد کنید" autocomplete="current-password" required>
      <button type="button" class="btn btn-outline-secondary" data-toggle-password="password" aria-label="نمایش رمز"><?= icon('eye', 16) ?></button>
    </div>
    <?php if (error_of('password')): ?><div class="invalid-feedback"><?= e(error_of('password')) ?></div><?php endif; ?>
  </div>
  <div class="mb-3 form-check">
    <input class="form-check-input" type="checkbox" id="rememberme">
    <label class="form-check-label" for="rememberme">مرا به خاطر بسپار</label>
  </div>
  <button type="submit" class="btn btn-dark w-100">ورود</button>
  <div class="auth-foot">
    <a class="text-dark" href="<?= e(url('auth/forgot')) ?>">رمز عبور را فراموش کرده‌اید؟</a>
  </div>
</form>
