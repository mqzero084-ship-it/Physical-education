<?php
/**
 * خروجی PDF (قابل چاپ) — رندر مستقل بدون لایوت
 * متغیرها: $rows (همراه bmi/avg/name محاسبه‌شده در کنترلر), $filters
 * مرتب‌سازی بر اساس میانگین نمرات
 */
usort($rows, fn($a, $b) => ($b['avg'] ?? -1) <=> ($a['avg'] ?? -1));
$academy = setting('academy_name', 'دانشگاه افسری');
$center  = setting('pe_center', 'مرکز تربیت بدنی');
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>گزارش دانشجویان | <?= e($academy) ?></title>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body data-autoprint>
<div class="print-body">
  <div class="print-head">
    <div>
      <h3 style="margin:0"><?= e($academy) ?> — <?= e($center) ?></h3>
      <span class="text-muted">گزارش جامع دانشجویان و ارزیابی‌های تربیت بدنی</span>
    </div>
    <div class="text-muted" style="text-align:left">
      <div><?= e(fa_today()) ?></div>
      <div>تعداد: <?= fa_num(count($rows)) ?> نفر</div>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table print-table">
      <thead>
        <tr>
          <th>رتبه</th><th>نام و نام خانوادگی</th><th>دوره</th><th>سال تحصیلی</th>
          <th>رسته</th><th>گردان</th><th>BMI</th><th>آمادگی</th>
          <th>شنا</th><th>شکم</th><th>دو</th><th>بارفیکس</th><th>میانگین</th>
          <th>حضور</th><th>درصد حضور</th><th>کوهستان</th><th>موانع</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $i => $r): ?>
        <tr>
          <td><?= fa_num($i + 1) ?></td>
          <td><?= e($r['name'] ?? ($r['first_name'] . ' ' . $r['last_name'])) ?></td>
          <td><?= e($r['period_title'] ?? '') ?></td>
          <td><?= e(grade_fa($r['grade'] ?? null)) ?></td>
          <td><?= e(($r['branch'] ?? '') ?: '—') ?></td>
          <td><?= e(($r['battalion'] ?? '') ?: '—') ?></td>
          <td><?= ($r['bmi'] ?? null) !== null ? fa_num($r['bmi'], 1) : '—' ?></td>
          <td><?= e(fitness_fa($r['fitness_level'] ?? null)) ?></td>
          <td><?= ($r['swim_score'] ?? '') !== '' ? fa_num($r['swim_score'], 2) : '—' ?></td>
          <td><?= ($r['situp_score'] ?? '') !== '' ? fa_num($r['situp_score'], 2) : '—' ?></td>
          <td><?= ($r['run_score'] ?? '') !== '' ? fa_num($r['run_score'], 2) : '—' ?></td>
          <td><?= ($r['pullup_score'] ?? '') !== '' ? fa_num($r['pullup_score'], 2) : '—' ?></td>
          <td><?= ($r['avg'] ?? null) !== null ? fa_num($r['avg'], 2) : '—' ?></td>
          <td><?= ($r['attendance_total'] ?? 0) ? fa_num($r['attendance_present']) . '/' . fa_num($r['attendance_total']) : '—' ?></td>
          <td><?= ($r['attendance_total'] ?? 0) ? fa_percent($r['attendance_present'] * 100 / $r['attendance_total']) : '—' ?></td>
          <td><?= ($r['mountain_total'] ?? 0) ? fa_num($r['mountain_present']) . '/' . fa_num($r['mountain_total']) : '—' ?></td>
          <td><?= ($r['obstacle_total'] ?? 0) ? fa_num($r['obstacle_present']) . '/' . fa_num($r['obstacle_total']) : '—' ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
        <tr><td colspan="17" class="text-center">دانشجویی برای گزارش یافت نشد.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <p class="text-muted small" style="margin-top:1rem">
    برای ذخیره PDF از پنجره چاپ گزینه «Save as PDF» را انتخاب کنید.
  </p>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
