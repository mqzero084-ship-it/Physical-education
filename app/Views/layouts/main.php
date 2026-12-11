<?php
/**
 * لایوت اصلی سامانه (سایدبار + سربرگ + محتوا)
 * متغیرها: $content (خروجی ویو) — و در صورت وجود $pageTitle
 */
$flashes = flashes();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'داشبورد') ?> | <?= e(setting('academy_name', 'سامانه مدیریت تربیت بدنی')) ?></title>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body>

<!-- پوشش موبایل سایدبار -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- سایدبار -->
<div class="sidebar" id="sidebar">
  <div class="brand">
    <div class="logo-circle"><?= icon('dumbbell', 26) ?></div>
    <h5>تربیت بدنی</h5>
    <small>پنل مدیریت</small>
  </div>
  <ul class="nav">
    <li class="nav-section">اصلی</li>
    <li class="nav-item"><a class="nav-link <?= active_route('dashboard/index') ?>" href="<?= e(url('dashboard/index')) ?>"><?= icon('home', 17) ?> داشبورد</a></li>
    <li class="nav-item"><a class="nav-link <?= active_route('students/index') ?: (active_route('students/view') ?: (active_route('students/edit') ?: '')) ?>" href="<?= e(url('students/index')) ?>"><?= icon('users', 17) ?> دانشجویان</a></li>
    <li class="nav-item"><a class="nav-link <?= active_route('students/add') ?>" href="<?= e(url('students/add')) ?>"><?= icon('user-plus', 17) ?> افزودن دانشجو</a></li>
    <li class="nav-item"><a class="nav-link <?= active_route('periods/index') ?>" href="<?= e(url('periods/index')) ?>"><?= icon('calendar', 17) ?> دوره‌ها</a></li>
    <li class="nav-section">عملیات</li>
    <li class="nav-item"><a class="nav-link <?= active_route('calculator/index') ?>" href="<?= e(url('calculator/index')) ?>"><?= icon('calculator', 17) ?> محاسبات و فرمول‌ها</a></li>
    <li class="nav-item"><a class="nav-link <?= active_route('reports/index') ?>" href="<?= e(url('reports/index')) ?>"><?= icon('chart', 17) ?> گزارش‌ها و خروجی</a></li>
    <li class="nav-section">حساب کاربری</li>
    <li class="nav-item"><a class="nav-link <?= active_route('profile/index') ?>" href="<?= e(url('profile/index')) ?>"><?= icon('user', 17) ?> پروفایل</a></li>
    <li class="nav-item"><a class="nav-link <?= active_route('settings/index') ?>" href="<?= e(url('settings/index')) ?>"><?= icon('gear', 17) ?> تنظیمات</a></li>
    <li class="nav-item"><a class="nav-link text-danger" href="<?= e(url('auth/logout')) ?>"><?= icon('logout', 17) ?> خروج</a></li>
  </ul>
</div>

<!-- سربرگ -->
<header class="app-header">
  <div style="display:flex;align-items:center;gap:.75rem">
    <button class="btn btn-sm btn-outline-secondary menu-btn" id="menuToggle" aria-label="منو"><?= icon('grid', 18) ?></button>
    <h1 class="page-title"><?= e($pageTitle ?? 'داشبورد') ?></h1>
  </div>
  <div class="header-actions">
    <div class="dropdown">
      <button class="btn btn-sm btn-outline-dark dropdown-toggle" type="button"><?= icon('user', 15) ?> <?= e(admin()['full_name'] ?? 'مدیر') ?></button>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="<?= e(url('profile/index')) ?>"><?= icon('user', 15) ?> پروفایل</a>
        <a class="dropdown-item" href="<?= e(url('settings/index')) ?>"><?= icon('gear', 15) ?> تنظیمات</a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item text-danger" href="<?= e(url('auth/logout')) ?>"><?= icon('logout', 15) ?> خروج</a>
      </div>
    </div>
  </div>
</header>

<!-- محتوا -->
<div class="main-content">
  <?php if ($flashes): ?>
    <div class="flash-wrap no-print">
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
    </div>
  <?php endif; ?>

  <?= $content ?>
</div>

<script src="assets/js/app.js"></script>
<?php clear_errors(); ?>
</body>
</html>
