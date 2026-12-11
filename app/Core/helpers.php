<?php
/**
 * توابع کمکی عمومی
 */
declare(strict_types=1);

/* ---------- خروجی امن ---------- */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key, $default = null)
{
    global $CONFIG;
    $parts = explode('.', $key);
    $cur = $CONFIG;
    foreach ($parts as $p) {
        if (!is_array($cur) || !array_key_exists($p, $cur)) { return $default; }
        $cur = $cur[$p];
    }
    return $cur;
}

/* ---------- مسیر فعال (برای سایدبار) ---------- */
function active_route(string $route): string
{
    $r = trim((string)($_GET['r'] ?? ''), '/');
    if ($r === '') { $r = 'dashboard/index'; }
    $parts = explode('/', $r);
    $norm = $parts[0] . '/' . ($parts[1] ?? 'index');
    return $norm === $route ? 'active' : '';
}

/* ---------- آدرس‌ها ---------- */
function url(string $route, array $params = []): string
{
    $qs = '';
    if ($route !== '' ) { $params = array_merge(['r' => $route], $params); }
    if ($params) { $qs = '?' . http_build_query($params); }
    return 'index.php' . $qs;
}

function redirect(string $route, array $params = []): void
{
    header('Location: ' . url($route, $params));
    exit;
}

/* ---------- اعداد فارسی ---------- */
function fa_num($value, ?int $decimals = null): string
{
    if ($value === null || $value === '') { return '—'; }
    if ($decimals !== null) { $value = number_format((float)$value, $decimals, '.', ''); }
    return str_replace(
        ['0','1','2','3','4','5','6','7','8','9','.'],
        ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹','٫'],
        (string)$value
    );
}

function en_digits(string $value): string
{
    return str_replace(
        ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹','٠','١','٢','٣','٤','٥','٦','٧','٨','٩'],
        ['0','1','2','3','4','5','6','7','8','9','0','1','2','3','4','5','6','7','8','9'],
        $value
    );
}

function fa_percent($value): string
{
    if ($value === null) { return '—'; }
    return fa_num(round((float)$value)) . '٪';
}

/* ---------- تاریخ شمسی ---------- */
function gregorian_to_jalali(int $gy, int $gm, int $gd): array
{
    $gdm = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
    $days = 355666 + (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100)
          + intdiv($gy2 + 399, 400) + $gd + $gdm[$gm - 1];

    $jy = -1595 + 33 * intdiv($days, 12053);
    $days %= 12053;
    $jy += 4 * intdiv($days, 1461);
    $days %= 1461;
    if ($days > 365) {
        $jy += intdiv($days - 1, 365);
        $days = ($days - 1) % 365;
    }
    if ($days < 186) {
        $jm = 1 + intdiv($days, 31);
        $jd = 1 + ($days % 31);
    } else {
        $jm = 7 + intdiv($days - 186, 30);
        $jd = 1 + (($days - 186) % 30);
    }
    return [$jy, $jm, $jd];
}

/** تبدیل تاریخ میلادی/رشته دیتابیس به شمسی — خروجی: ۱۴۰۳/۰۷/۱۵ */
function fa_date($value, bool $withTime = false): string
{
    if (empty($value)) { return '—'; }
    $ts = is_numeric($value) ? (int)$value : strtotime((string)$value);
    if ($ts === false) { return '—'; }
    [$jy, $jm, $jd] = gregorian_to_jalali((int)date('Y', $ts), (int)date('n', $ts), (int)date('j', $ts));
    $out = fa_num(sprintf('%04d/%02d/%02d', $jy, $jm, $jd));
    if ($withTime) { $out .= ' - ' . fa_num(date('H:i', $ts)); }
    return $out;
}

function fa_datetime($value): string { return fa_date($value, true); }

/** امروز شمسی + روز هفته */
function fa_today(): string
{
    $wd = ['یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه'];
    $ts = time();
    [$jy, $jm, $jd] = gregorian_to_jalali((int)date('Y'), (int)date('n'), (int)date('j'));
    return $wd[(int)date('w')] . ' ' . fa_num(sprintf('%d/%02d/%02d', $jy, $jm, $jd));
}

/* ---------- برچسب‌های دامنه ---------- */
function grade_fa($g): string
{
    $map = [1 => 'سال اول', 2 => 'سال دوم', 3 => 'سال سوم', 4 => 'سال چهارم'];
    return $map[(int)$g] ?? 'نامشخص';
}

function fitness_fa($v): string
{
    $map = ['excellent' => 'عالی', 'good' => 'خوب', 'average' => 'متوسط', 'weak' => 'ضعیف'];
    return $map[$v] ?? '—';
}

function fitness_class($v): string
{
    $map = ['excellent' => 'success', 'good' => 'info', 'average' => 'warning', 'weak' => 'danger'];
    return $map[$v] ?? 'secondary';
}

function comp_level_fa($v): string
{
    $map = ['team_a' => 'تیم‌های الف', 'aja' => 'آجا', 'nezaja' => 'نزاجا', 'armed_forces' => 'نیروهای مسلح'];
    return $map[$v] ?? '—';
}

function yesno_fa($v): string { return $v === 'yes' ? 'بله' : 'خیر'; }

/** اولین حرف رشته (برای آواتار) — بدون نیاز به mbstring */
function fa_initial(?string $s): string
{
    if ($s === null || $s === '') { return '—'; }
    if (preg_match('/./u', $s, $m)) { return $m[0]; }
    return '—';
}

/* ---------- محاسبات بدنی ---------- */
function calc_bmi($weightKg, $heightCm): ?float
{
    if (!$weightKg || !$heightCm) { return null; }
    $m = ((float)$heightCm) / 100;
    if ($m <= 0) { return null; }
    return round(((float)$weightKg) / ($m * $m), 1);
}

function bmi_label(float $bmi): string
{
    if ($bmi < 18.5)  { return 'کم‌وزن'; }
    if ($bmi < 25)    { return 'نرمال'; }
    if ($bmi < 30)    { return 'اضافه وزن'; }
    return 'چاقی';
}

function bmi_class(float $bmi): string
{
    if ($bmi < 18.5)  { return 'info'; }
    if ($bmi < 25)    { return 'success'; }
    if ($bmi < 30)    { return 'warning'; }
    return 'danger';
}

/** میانگین نمرات ارزشیابی (شنا/شکم/دو/بارفیکس) */
function eval_average(?array $r): ?float
{
    if (!$r) { return null; }
    $vals = [];
    foreach (['swim_score', 'situp_score', 'run_score', 'pullup_score'] as $k) {
        if ($r[$k] !== null && $r[$k] !== '') { $vals[] = (float)$r[$k]; }
    }
    if (!$vals) { return null; }
    return round(array_sum($vals) / count($vals), 2);
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) { $_SESSION['_csrf'] = bin2hex(random_bytes(16)); }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

/* ---------- پیام‌های یک‌بارمصرف (Flash) ---------- */
function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

/* ---------- مقادیر قدیمی فرم + خطاها ---------- */
function old(string $key, string $default = ''): string
{
    $v = $_SESSION['_old'][$key] ?? $default;
    unset($_SESSION['_old'][$key]);
    return is_string($v) ? e($v) : e($default);
}

function keep_errors(array $errors): void
{
    $_SESSION['_errors'] = $errors;
}

function error_of(string $key): ?string
{
    $e = $_SESSION['_errors'][$key] ?? null;
    if (is_string($e) && $e !== '') { return $e; }
    return null;
}

function clear_errors(): void
{
    unset($_SESSION['_errors'], $_SESSION['_old']);
}

/* ---------- آیکون‌های SVG داخلی (بدون هیچ منبع خارجی) ---------- */
if (!function_exists('icon')) {
    function icon(string $name, int $size = 18, string $extra = ''): string
    {
        static $icons = null;
        if ($icons === null) {
            $icons = [
                'dumbbell'   => '<path d="M7 7v10M17 7v10M4 10v4M20 10v4M7 12h10"/>',
                'home'       => '<path d="M3 10.5 12 3l9 7.5V21h-7v-7h-4v7H3z"/>',
                'users'      => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.4 3.2-5.3 6.5-5.3s5.9 1.9 6.5 5.3"/><circle cx="17" cy="9" r="2.5"/><path d="M17.5 14.4c2.6.5 4 2.2 4 5.1"/>',
                'user-plus'  => '<circle cx="10" cy="8" r="4"/><path d="M4 21c.7-3.5 3-5.5 6-5.5s5.3 2 6 5.5"/><path d="M18 8v6M15 11h6"/>',
                'user'       => '<circle cx="12" cy="8" r="4"/><path d="M4 21c.7-3.5 3-5.5 8-5.5s7.3 2 8 5.5"/>',
                'calculator' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01M8.5 15h.01M12 15h.01M15.5 15h.01M8.5 18h.01M12 18h.01M15.5 18h.01"/>',
                'chart'      => '<path d="M4 20h16M7 20v-6M12 20V8M17 20v-9"/>',
                'gear'       => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"/>',
                'logout'     => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/>',
                'key'        => '<circle cx="8" cy="15" r="4.5"/><path d="M11 12 21 2M15 8l3 3"/>',
                'eye'        => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
                'pen'        => '<path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>',
                'trash'      => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
                'filter'     => '<path d="M22 3H2l8 9.5V19l4 2v-8.5L22 3z"/>',
                'plus'       => '<path d="M12 5v14M5 12h14"/>',
                'save'       => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/>',
                'arrow-right' => '<path d="M5 12h14M12 5l7 7-7 7"/>',
                'arrow-left' => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
                'search'     => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
                'file'       => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
                'archive'    => '<path d="M21 8v13H3V8M1 3h22v5H1zM10 12h4"/>',
                'calendar'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
                'clock'      => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
                'medal'      => '<circle cx="12" cy="9" r="6"/><path d="M8.5 14 7 22l5-3 5 3-1.5-8"/>',
                'mountain'   => '<path d="M2 20 8.5 9l4 6.5 2.5-4L22 20H2z"/>',
                'check'      => '<path d="M20 6 9 17l-5-5"/>',
                'x'          => '<path d="M18 6 6 18M6 6l12 12"/>',
                'activity'   => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
                'percent'    => '<circle cx="7.5" cy="7.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/><path d="M19 5 5 19"/>',
                'heart'      => '<path d="M12 21C7 17 3 13.5 3 9a4.5 4.5 0 0 1 9-1 4.5 4.5 0 0 1 9 1c0 4.5-4 8-9 12z"/>',
                'phone'      => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c1 .3 2 .6 2.9.7A2 2 0 0 1 22 16.9z"/>',
                'envelope'   => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/>',
                'location'   => '<path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
                'rotate'     => '<path d="M20.5 14.5A8.7 8.7 0 1 1 12 3.2c2.6 0 5 1.1 6.7 3"/><path d="M19 2v5h-5"/>',
                'grid'       => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
                'weight'     => '<path d="M12 3a9 9 0 1 0 9 9h-9z"/><path d="M12 8v4l3 2"/>',
                'briefcase'  => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
                'star'       => '<path d="M12 2l3 6.5 7 .8-5.2 4.7 1.5 6.9L12 17.3 5.7 21l1.5-6.9L2 9.3l7-.8L12 2z"/>',
            ];
        }
        $body = $icons[$name] ?? '';
        return '<svg class="ic' . ($extra !== '' ? ' ' . e($extra) : '') . '" width="' . $size . '" height="' . $size
             . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" '
             . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
    }
}

/* ---------- سایر ---------- */
function setting(string $key, string $default = ''): string
{
    return Setting::get($key, $default);
}

function admin(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function view_error(int $code): void
{
    $titles = [404 => 'صفحه یافت نشد', 500 => 'خطای داخلی سامانه'];
    $title = $titles[$code] ?? 'خطا';
    echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1"><title>' . e($title) . '</title>'
       . '<link rel="stylesheet" href="assets/css/app.css"></head>'
       . '<body class="auth-body"><div class="container-vh"><div class="card auth-card" style="max-width:420px">'
       . '<div class="card-body" style="padding:2.5rem;text-align:center">'
       . '<div class="logo-circle" style="margin:0 auto 1rem">' . icon('dumbbell', 28, 'ic-lg') . '</div>'
       . '<h3 style="margin:0 0 .5rem">' . e($title) . '</h3>'
       . '<p class="text-muted">در صورت تکرار این خطا با مسئول سامانه تماس بگیرید.</p>'
       . '<a class="btn btn-dark w-100" href="' . e(url('dashboard/index')) . '">بازگشت به داشبورد</a>'
       . '</div></div></div></body></html>';
}
