<?php
/**
 * لایوت صفحات احراز هویت (ورود / بازیابی رمز) — بدون سایدبار
 */
$flashes = flashes();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'ورود') ?> | <?= e(setting('academy_name', 'سامانه مدیریت تربیت بدنی')) ?></title>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="auth-body">
<div class="container-vh">
  <div class="card auth-card">
    <div class="card-body">
      <?php if ($flashes): ?>
        <?php foreach ($flashes as $f): ?>
          <?php if ($f['type'] === 'success'): ?>
            <div class="alert alert-success"><?= icon('check', 17) ?> <?= e($f['message']) ?></div>
          <?php elseif ($f['type'] === 'danger'): ?>
            <div class="alert alert-danger"><?= icon('x', 17) ?> <?= e($f['message']) ?></div>
          <?php elseif ($f['type'] === 'warning'): ?>
            <div class="alert alert-warning"><?= icon('clock', 17) ?> <?= e($f['message']) ?></div>
          <?php else: ?>
            <div class="alert alert-info"><?= icon('activity', 17) ?> <?= e($f['message']) ?></div>
          <?php endif; ?>
        <?php endforeach; ?>
      <?php endif; ?>

      <?= $content ?>
    </div>
  </div>
</div>
<script src="assets/js/app.js"></script>
<?php clear_errors(); ?>
</body>
</html>
