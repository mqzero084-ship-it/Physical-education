<?php
/**
 * نقطه ورود سامانه (Front Controller)
 * همه درخواست‌ها از طریق index.php?r=کنترلر/اکشن هدایت می‌شوند.
 * نمونه: index.php?r=students/view&id=5
 */

declare(strict_types=1);

define('BASE_PATH', __DIR__);

/** @var array $CONFIG */
$CONFIG = require BASE_PATH . '/config.php';

if (!empty($CONFIG['app']['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// ---- نشست ----
session_name($CONFIG['app']['session'] ?? 'PE_SESS');
session_start();

// ---- زمان نشست ----
$life = (int)($CONFIG['app']['session_life'] ?? 7200);
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $life) {
    session_unset();
    session_destroy();
    session_name($CONFIG['app']['session'] ?? 'PE_SESS');
    session_start();
}
$_SESSION['last_activity'] = time();

require BASE_PATH . '/app/Core/helpers.php';

// ---- بارگذاری خودکار کلاس‌ها ----
spl_autoload_register(function (string $class): void {
    foreach (['Core', 'Controllers', 'Models'] as $dir) {
        $file = BASE_PATH . '/app/' . $dir . '/' . $class . '.php';
        if (is_file($file)) { require $file; return; }
    }
});

// ---- مسیریابی ----
$route  = trim((string)($_GET['r'] ?? ''), '/');
if ($route === '') { $route = 'dashboard/index'; }

$parts    = explode('/', $route);
$ctrlKey  = $parts[0] ?? 'dashboard';
$action   = $parts[1] ?? 'index';
if ($action === '') { $action = 'index'; }

$controllerClass = str_replace(['-', '_'], '', ucwords($ctrlKey, '-_')) . 'Controller';

// مسیرهای عمومی (بدون نیاز به ورود)
$publicRoutes = [
    'auth/login'  => true,
    'auth/forgot' => true,
];

$currentRoute = $ctrlKey . '/' . $action;
$loggedIn = !empty($_SESSION['admin_id']);

if (!$loggedIn && empty($publicRoutes[$currentRoute])) {
    flash('info', 'برای ادامه ابتدا وارد سامانه شوید.');
    redirect('auth/login');
}
if ($loggedIn && ($currentRoute === 'auth/login')) {
    redirect('dashboard/index');
}

if (!class_exists($controllerClass)) { http_response_code(404); view_error(404); exit; }

$controller = new $controllerClass();
if (!method_exists($controller, $action)) { http_response_code(404); view_error(404); exit; }

try {
    call_user_func([$controller, $action]);
} catch (Throwable $e) {
    http_response_code(500);
    if (!empty($CONFIG['app']['debug'])) {
        echo '<pre style="direction:ltr;text-align:left;background:#111;color:#f66;padding:20px;border-radius:8px;font:14px/1.7 monospace">'
            . 'خطا: ' . e($e->getMessage()) . "\n\n" . e($e->getTraceAsString()) . '</pre>';
    } else {
        view_error(500);
    }
}
