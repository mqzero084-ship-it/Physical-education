<?php
/** بازیابی رمز عبور — سه مرحله (کاملاً آفلاین، بدون ایمیل) */
$pageTitle = 'بازیابی رمز عبور';
$step = (int)($step ?? 1);
?>
<div class="auth-brand">
  <div class="logo-circle" style="margin:0 auto"><?= icon('key', 28) ?></div>
  <h5><?= e(setting('academy_name', 'سامانه مدیریت تربیت بدنی')) ?></h5>
</div>
<h3 class="auth-title">بازیابی رمز عبور</h3>

<div class="step-dots">
  <span class="<?= $step >= 1 ? 'on' : '' ?>"></span>
  <span class="<?= $step >= 2 ? 'on' : '' ?>"></span>
  <span class="<?= $step >= 3 ? 'on' : '' ?>"></span>
</div>

<?php if ($step === 1): ?>
  <p class="text-muted text-center small mb-4">نام کاربری مدیر را وارد کنید.</p>
  <form method="post" action="<?= e(url('auth/forgot')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="step" value="username">
    <div class="mb-3">
      <label class="form-label" for="username">نام کاربری</label>
      <input type="text" class="form-control" id="username" name="username" value="<?= old('username') ?>" placeholder="نام کاربری مدیر" required>
    </div>
    <button type="submit" class="btn btn-dark w-100">مرحله بعد</button>
  </form>

<?php elseif ($step === 2): ?>
  <p class="text-muted text-center small mb-4">برای تأیید هویت، ایمیل ثبت‌شده این حساب را وارد کنید.</p>
  <form method="post" action="<?= e(url('auth/forgot')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="step" value="verify">
    <div class="mb-3">
      <label class="form-label" for="email">ایمیل ثبت‌شده</label>
      <input type="email" class="form-control" id="email" name="email" placeholder="ایمیل ثبت‌شده حساب مدیر" required>
    </div>
    <button type="submit" class="btn btn-dark w-100">تأیید ایمیل</button>
  </form>

<?php else: ?>
  <p class="text-muted text-center small mb-4">رمز عبور جدید را وارد کنید (حداقل ۶ کاراکتر).</p>
  <form method="post" action="<?= e(url('auth/forgot')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="step" value="reset">
    <div class="mb-3">
      <label class="form-label" for="password">رمز عبور جدید</label>
      <input type="password" class="form-control <?= error_of('password') ? 'is-invalid' : '' ?>" id="password" name="password" minlength="6" required>
      <?php if (error_of('password')): ?><div class="invalid-feedback"><?= e(error_of('password')) ?></div><?php endif; ?>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password2">تکرار رمز عبور جدید</label>
      <input type="password" class="form-control <?= error_of('password2') ? 'is-invalid' : '' ?>" id="password2" name="password2" minlength="6" required>
      <?php if (error_of('password2')): ?><div class="invalid-feedback"><?= e(error_of('password2')) ?></div><?php endif; ?>
    </div>
    <button type="submit" class="btn btn-dark w-100">ثبت رمز جدید</button>
  </form>
<?php endif; ?>

<div class="auth-foot">
  <a class="text-dark" href="<?= e(url('auth/login')) ?>">بازگشت به ورود</a>
</div>
