<?php
/**
 * داشبورد — آمار بر اساس دیتابیس
 * متغیرها: $stats, $latest, $topList, $logs
 */
$pageTitle = 'داشبورد';

$total      = (int)($stats['total'] ?? 0);
$avgBmi     = $stats['avg_bmi']['v'] ?? null;
$avgEval    = $stats['avg_eval']['v'] ?? null;
$attP       = (int)($stats['attendance']['p'] ?? 0);
$attT       = (int)($stats['attendance']['t'] ?? 0);
$attPercent = $attT > 0 ? round($attP * 100 / $attT) : null;

/* ---- نمودار SVG سفارشی: دانشجویان هر دوره ---- */
$chartRows = $stats['by_period'] ?? [];
$maxCnt = 0;
foreach ($chartRows as $p) { $maxCnt = max($maxCnt, (int)$p['cnt']); }
$maxCnt = max(1, $maxCnt);
$barW = 56; $gap = 34; $chartH = 180; $baseY = 150;
$nBars = max(1, count($chartRows));
$svgW = $nBars * ($barW + $gap) + $gap;
?>
<div class="main-content-inner">

  <!-- خوش‌آمد -->
  <div class="card mb-4">
    <div class="card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem">
      <div>
        <h4 class="mb-1">خوش آمدید، <?= e(admin()['full_name'] ?? 'مدیر') ?></h4>
        <p class="text-muted mb-0"><?= e(fa_today()) ?> — مدیریت دانشجویان و آمار تربیت بدنی</p>
      </div>
      <a class="btn btn-dark" href="<?= e(url('students/add')) ?>"><?= icon('plus', 16) ?> افزودن دانشجو</a>
    </div>
  </div>

  <!-- آمار کلی -->
  <div class="row g-3 mb-2">
    <div class="col-6 col-md-3">
      <div class="card stats-card">
        <div class="icon-box bg-primary-soft"><?= icon('users', 24) ?></div>
        <div><div class="value"><?= fa_num($total) ?></div><div class="label">کل دانشجویان</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stats-card">
        <div class="icon-box bg-success-soft"><?= icon('calendar', 24) ?></div>
        <div><div class="value"><?= fa_num($stats['periods'] ?? 0) ?></div><div class="label">دوره فعال</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stats-card">
        <div class="icon-box bg-warning-soft"><?= icon('weight', 24) ?></div>
        <div><div class="value"><?= $avgBmi !== null ? fa_num($avgBmi, 1) : '—' ?></div><div class="label">میانگین BMI</div></div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card stats-card">
        <div class="icon-box bg-info-soft"><?= icon('percent', 24) ?></div>
        <div><div class="value"><?= $attPercent !== null ? fa_percent($attPercent) : '—' ?></div><div class="label">درصد حضور کلاس‌ها</div></div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- نمودار -->
    <div class="col-lg-8">
      <div class="card h-100">
        <div class="card-header-custom"><span><?= icon('chart', 17) ?> دانشجویان به تفکیک دوره</span></div>
        <div class="card-body chart-box">
          <?php if ($chartRows): ?>
          <svg viewBox="0 0 <?= $svgW ?> 190" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="نمودار دانشجویان هر دوره">
            <?php foreach ($chartRows as $i => $p):
                $cnt = (int)$p['cnt'];
                $h   = (int)round($cnt * ($baseY - 20) / $maxCnt);
                $x   = $gap + $i * ($barW + $gap);
                $y   = $baseY - $h;
            ?>
            <rect x="<?= $x ?>" y="<?= $y ?>" width="<?= $barW ?>" height="<?= max(2, $h) ?>" rx="8" fill="<?= $i % 2 ? '#0f3460' : '#1a1a2e' ?>"/>
            <text x="<?= $x + $barW / 2 ?>" y="<?= $y - 8 ?>" text-anchor="middle" font-size="13" font-weight="700" fill="#1a1a2e"><?= fa_num($cnt) ?></text>
            <text x="<?= $x + $barW / 2 ?>" y="<?= $baseY + 18 ?>" text-anchor="middle" font-size="11" fill="#6c757d"><?= e($p['title']) ?></text>
            <text x="<?= $x + $barW / 2 ?>" y="<?= $baseY + 34 ?>" text-anchor="middle" font-size="10" fill="#9aa1af">سال <?= fa_num($p['year']) ?></text>
            <?php endforeach; ?>
            <line x1="10" y1="<?= $baseY ?>" x2="<?= $svgW - 10 ?>" y2="<?= $baseY ?>" stroke="#e7e9f0" stroke-width="2"/>
          </svg>
          <?php else: ?>
            <p class="text-muted text-center mb-0 py-4">هنوز داده‌ای برای نمایش وجود ندارد.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- فعالیت‌های اخیر -->
    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-header-custom"><span><?= icon('clock', 17) ?> فعالیت‌های اخیر</span></div>
        <div class="card-body p-0">
          <?php if ($logs): ?>
            <?php foreach ($logs as $log): ?>
              <div class="list-group-item">
                <div class="avatar bg-secondary"><?= icon('activity', 15) ?></div>
                <div>
                  <div class="fw-semibold" style="font-size:.87rem"><?= e($log['detail'] ?: $log['action']) ?></div>
                  <small class="text-muted"><?= e(fa_datetime($log['created_at'])) ?></small>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="text-muted text-center mb-0 py-4">فعالیتی ثبت نشده است.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-1">
    <!-- آخرین دانشجویان -->
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header-custom">
          <span><?= icon('user-plus', 17) ?> آخرین دانشجویان ثبت‌شده</span>
          <a class="btn btn-sm btn-outline-dark" href="<?= e(url('students/index')) ?>">مشاهده همه</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr><th>#</th><th>نام</th><th>شماره دانشجویی</th><th>دوره</th><th>آمادگی</th><th>تاریخ ثبت</th></tr>
              </thead>
              <tbody>
                <?php if ($latest): $i = 0; foreach ($latest as $r): $i++; ?>
                <tr>
                  <td><?= fa_num($i) ?></td>
                  <td>
                    <div style="display:flex;align-items:center;gap:.5rem">
                      <div class="avatar"><?= e(fa_initial($r['first_name'])) ?></div>
                      <?= e($r['first_name'] . ' ' . $r['last_name']) ?>
                    </div>
                  </td>
                  <td><?= $r['student_no'] ? fa_num($r['student_no']) : '—' ?></td>
                  <td><?= e($r['period_title']) ?></td>
                  <td><span class="badge badge-status bg-<?= fitness_class($r['fitness_level'] ?? null) ?>"><?= e(fitness_fa($r['fitness_level'] ?? null)) ?></span></td>
                  <td><?= e(fa_date($r['created_at'])) ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center text-muted py-4">دانشجویی ثبت نشده است.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- برترین‌ها + توزیع آمادگی -->
    <div class="col-lg-4">
      <div class="card mb-4">
        <div class="card-header-custom"><span><?= icon('medal', 17) ?> برترین دانشجویان (میانگین نمرات)</span></div>
        <div class="card-body">
          <?php if ($topList): foreach ($topList as $t): $r = $t['row']; ?>
            <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.8rem">
              <div class="avatar bg-primary"><?= e(fa_initial($r['first_name'])) ?></div>
              <div style="flex:1">
                <div class="fw-semibold" style="font-size:.87rem"><?= e($r['first_name'] . ' ' . $r['last_name']) ?> <small class="text-muted">(<?= e($r['period_title']) ?>)</small></div>
                <div class="progress"><div class="progress-bar" style="width:<?= (int)round($t['avg'] * 100 / 20) ?>%"></div></div>
              </div>
              <span class="badge bg-primary badge-status"><?= fa_num($t['avg'], 2) ?></span>
            </div>
          <?php endforeach; else: ?>
            <p class="text-muted text-center mb-0">هنوز نمره‌ای ثبت نشده است.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="card">
        <div class="card-header-custom"><span><?= icon('activity', 17) ?> توزیع سطح آمادگی جسمانی</span></div>
        <div class="card-body">
          <?php
          $fitMap = ['excellent' => 'عالی', 'good' => 'خوب', 'average' => 'متوسط', 'weak' => 'ضعیف'];
          $fitCls = ['excellent' => 'bg-success', 'good' => 'bg-info', 'average' => 'bg-warning', 'weak' => 'bg-danger'];
          $dist = [];
          foreach ($stats['fitness_dist'] ?? [] as $d) { $dist[$d['fitness_level']] = (int)$d['cnt']; }
          $fitTotal = array_sum($dist) ?: 1;
          ?>
          <?php foreach ($fitMap as $key => $lbl): $cnt = $dist[$key] ?? 0; ?>
            <div class="mb-2">
              <div style="display:flex;justify-content:space-between;font-size:.83rem">
                <span><?= e($lbl) ?></span><span class="text-muted"><?= fa_num($cnt) ?> نفر (<?= fa_percent($cnt * 100 / $fitTotal) ?>)</span>
              </div>
              <div class="progress"><div class="progress-bar <?= $fitCls[$key] ?>" style="width:<?= (int)round($cnt * 100 / $fitTotal) ?>%"></div></div>
            </div>
          <?php endforeach; ?>
          <hr>
          <div style="display:flex;justify-content:space-between;font-size:.85rem">
            <span>اعضای تیم‌های ورزشی</span>
            <span class="fw-bold"><?= fa_num($stats['team_yes'] ?? 0) ?> نفر</span>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:.85rem">
            <span>میانگین نمرات ارزشیابی</span>
            <span class="fw-bold"><?= $avgEval !== null ? fa_num($avgEval, 2) : '—' ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
