<?php
/**
 * گزارش‌های تحلیلی + خروجی
 * متغیرها: $periods, $periodId, $period, $summary, $top, $byGrade
 */
$pageTitle = 'گزارش‌ها و خروجی';

$n = fn($v) => ($v === null || (string)$v === '') ? '—' : fa_num($v, is_float((float)$v) ? 2 : null);
?>
<div class="card mb-4">
  <div class="card-body">
    <div class="row g-3 align-items-end">
      <div class="col-md-5">
        <h4 class="mb-1"><?= icon('chart', 22) ?> گزارش‌های تحلیلی</h4>
        <p class="text-muted mb-0">خلاصه دوره، برترین‌ها و توزیع سال تحصیلی</p>
      </div>
      <form method="get" action="index.php" class="col-md-5">
        <input type="hidden" name="r" value="reports/index">
        <label class="form-label" for="period_id">دوره</label>
        <select class="form-select" id="period_id" name="period_id" onchange="this.form.submit()">
          <option value="">کل سامانه (همه دوره‌ها)</option>
          <?php foreach ($periods as $p): ?>
            <option value="<?= (int)$p['id'] ?>" <?= $periodId === (int)$p['id'] ? 'selected' : '' ?>>
              <?= e($p['title']) ?> (<?= fa_num($p['year']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </form>
      <div class="col-md-2" style="display:flex;gap:.4rem">
        <a class="btn btn-outline-success" style="flex:1" href="<?= e(url('reports/export', ['period_id' => $periodId, 'format' => 'csv'])) ?>"><?= icon('file', 15) ?> CSV</a>
        <a class="btn btn-outline-primary" style="flex:1" href="<?= e(url('reports/export', ['period_id' => $periodId, 'format' => 'excel'])) ?>"><?= icon('grid', 15) ?> Excel</a>
        <a class="btn btn-outline-dark" style="flex:1" target="_blank" href="<?= e(url('reports/export', ['period_id' => $periodId, 'format' => 'pdf'])) ?>"><?= icon('file', 15) ?> PDF</a>
      </div>
    </div>
  </div>
</div>

<?php if ($period): ?>
<div class="alert alert-info"><?= icon('calendar', 17) ?> گزارش برای دوره «<?= e($period['title']) ?>» (<?= fa_num($period['year']) ?>) نمایش داده می‌شود.</div>
<?php endif; ?>

<div class="row g-4">
  <!-- خلاصه دوره -->
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header-custom"><span><?= icon('activity', 17) ?> خلاصه <?= $period ? 'دوره «' . e($period['title']) . '»' : 'کل سامانه' ?></span></div>
      <div class="card-body">
        <?php if ($summary && (int)$summary['students'] > 0): ?>
        <div class="row g-3 text-center">
          <div class="col-6 col-md-3"><div class="fw-bold" style="font-size:1.4rem;color:var(--accent)"><?= fa_num($summary['students']) ?></div><small class="text-muted">دانشجو</small></div>
          <div class="col-6 col-md-3"><div class="fw-bold" style="font-size:1.4rem"><?= $summary['avg_height'] ? fa_num($summary['avg_height'], 1) : '—' ?></div><small class="text-muted">میانگین قد (cm)</small></div>
          <div class="col-6 col-md-3"><div class="fw-bold" style="font-size:1.4rem"><?= $summary['avg_weight'] ? fa_num($summary['avg_weight'], 1) : '—' ?></div><small class="text-muted">میانگین وزن (kg)</small></div>
          <div class="col-6 col-md-3"><div class="fw-bold" style="font-size:1.4rem"><?= fa_num($summary['team_members']) ?></div><small class="text-muted">عضو تیم ورزشی</small></div>
        </div>
        <hr>
        <div class="table-responsive">
          <table class="table">
            <thead><tr><th>شاخص</th><th>میانگین</th></tr></thead>
            <tbody>
              <tr><td>نمره شنا</td><td><?= $n($summary['avg_swim']) ?></td></tr>
              <tr><td>نمره شکم</td><td><?= $n($summary['avg_situp']) ?></td></tr>
              <tr><td>نمره دو</td><td><?= $n($summary['avg_run']) ?></td></tr>
              <tr><td>نمره بارفیکس</td><td><?= $n($summary['avg_pullup']) ?></td></tr>
              <tr><td>حضور کلاس‌ها</td><td><?= $summary['total_sessions'] ? fa_num($summary['total_present']) . ' از ' . fa_num($summary['total_sessions']) . ' (' . fa_percent($summary['total_present'] * 100 / $summary['total_sessions']) . ')' : '—' ?></td></tr>
              <tr><td>تمرینات کوهستان</td><td><?= $summary['mountain_total'] ? fa_num($summary['mountain_present']) . ' از ' . fa_num($summary['mountain_total']) : '—' ?></td></tr>
              <tr><td>موانع نظامی</td><td><?= $summary['obstacle_total'] ? fa_num($summary['obstacle_present']) . ' از ' . fa_num($summary['obstacle_total']) : '—' ?></td></tr>
            </tbody>
          </table>
        </div>
        <?php else: ?>
        <p class="text-muted text-center mb-0 py-4">برای این دوره داده‌ای ثبت نشده است.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- توزیع سال تحصیلی -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header-custom"><span><?= icon('users', 17) ?> توزیع سال تحصیلی</span></div>
      <div class="card-body">
        <?php
        $gradeTotal = 0;
        foreach ($byGrade as $g) { $gradeTotal += (int)$g['cnt']; }
        $gradeTotal = max(1, $gradeTotal);
        ?>
        <?php foreach ($byGrade as $g): ?>
        <div class="mb-2">
          <div style="display:flex;justify-content:space-between;font-size:.83rem">
            <span><?= e(grade_fa($g['grade'])) ?></span>
            <span class="text-muted"><?= fa_num($g['cnt']) ?> نفر (<?= fa_percent($g['cnt'] * 100 / $gradeTotal) ?>)</span>
          </div>
          <div class="progress"><div class="progress-bar" style="width:<?= (int)round($g['cnt'] * 100 / $gradeTotal) ?>%"></div></div>
        </div>
        <?php endforeach; ?>
        <?php if (!$byGrade): ?><p class="text-muted text-center mb-0">داده‌ای موجود نیست.</p><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- برترین‌ها -->
<div class="card mt-4">
  <div class="card-header-custom"><span><?= icon('medal', 17) ?> برترین دانشجویان (میانگین نمرات ارزشیابی)</span></div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead><tr><th>رتبه</th><th>نام و نام خانوادگی</th><th>دوره</th><th>شماره دانشجویی</th><th>شنا</th><th>شکم</th><th>دو</th><th>بارفیکس</th><th>میانگین</th></tr></thead>
        <tbody>
          <?php if ($top): foreach ($top as $i => $t): $r = $t['row']; ?>
          <tr>
            <td><span class="badge <?= $i < 3 ? 'bg-primary' : 'bg-secondary' ?> badge-status"><?= fa_num($i + 1) ?></span></td>
            <td class="fw-bold"><?= e($r['first_name'] . ' ' . $r['last_name']) ?></td>
            <td><?= e($r['period_title']) ?></td>
            <td><?= $r['student_no'] ? fa_num($r['student_no']) : '—' ?></td>
            <td><?= ($r['swim_score'] ?? '') !== '' ? fa_num($r['swim_score'], 2) : '—' ?></td>
            <td><?= ($r['situp_score'] ?? '') !== '' ? fa_num($r['situp_score'], 2) : '—' ?></td>
            <td><?= ($r['run_score'] ?? '') !== '' ? fa_num($r['run_score'], 2) : '—' ?></td>
            <td><?= ($r['pullup_score'] ?? '') !== '' ? fa_num($r['pullup_score'], 2) : '—' ?></td>
            <td class="fw-bold"><?= fa_num($t['avg'], 2) ?></td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="9" class="text-center text-muted py-4">هنوز نمره‌ای ثبت نشده است.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
