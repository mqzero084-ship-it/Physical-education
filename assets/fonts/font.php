<?php
/**
 * سرو‌کننده محلی فونت وزیرمتن (کاملاً آفلاین — بدون هیچ درخواست خارجی)
 * ------------------------------------------------------------------
 * فایل‌های woff2 به‌صورت Base64 در چند قسمت متنی (vazirmatn-*.b64.NN)
 * در همین پوشه ذخیره شده‌اند؛ این اسکریپت آن‌ها را یکجا می‌خواند،
 * رمزگشایی کرده و با هدر صحیح به مرورگر تحویل می‌دهد.
 *
 * نمونه استفاده در CSS:
 *   src: url('../fonts/font.php?w=400') format('woff2');
 */
declare(strict_types=1);

$weight = $_GET['w'] ?? '400';
if (!in_array($weight, ['400', '700'], true)) {
    $weight = '400';
}

$parts = glob(__DIR__ . '/vazirmatn-' . $weight . '.b64.*');
if (!$parts) {
    http_response_code(404);
    exit('font not found');
}
sort($parts);

$b64 = '';
foreach ($parts as $part) {
    $b64 .= file_get_contents($part);
}
$data = base64_decode($b64, true);
if ($data === false || strncmp($data, "wOF2", 4) !== 0) {
    http_response_code(500);
    exit('font data corrupted');
}

header('Content-Type: font/woff2');
header('Content-Length: ' . strlen($data));
header('Cache-Control: public, max-age=31536000, immutable');
echo $data;
