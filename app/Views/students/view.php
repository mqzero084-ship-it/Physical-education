<?php
/**
 * پرونده کامل دانشجو
 * متغیرها: $s (شامل physical و supplement), $rank
 */
$pageTitle = 'پرونده دانشجو';

$ph  = $s['physical'] ?? [];
$sp  = $s['supplement'] ?? [];
$bmi = calc_bmi($ph['weight_kg'] ?? null, $ph['height_cm'] ?? null);
$avg = eval_average($ph ?: null);

$attT = (int)($sp['attendance_total'] ?? 0);
$attP = (int)($sp['attendance_present'] ?? 0);
$quota  = (int)($sp['pe_quota'] ?? 0);
$used   = (int)($sp['pe_quota_used'] ?? 0);
$mtnT   = (int)($sp['mountain_total'] ?? 0);
$mtnP   = (int)($sp['mountain_present'] ?? 0);
$obsT   = (int)($sp['obstacle_total'] ?? 0);
$obsP   = (int)($sp['obstacle_present'] ?? 0);
$pct = fn(int $p, int $t) => $t > 0 ? round($p * 100 / $t) : null;
$bar = function ($val): string { return 'width:' . min(100, max(0, (int)$val)) . '%'; };
?>
<div class="card mb-4">
  <div class="card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem">
    <div>
      <h4 class="mb-1"><?= icon('user', 22) ?> پرونده: <?= e($s['first_name'] . ' ' . $s['last_name']) ?></h4>
      <p class="text-muted mb-0"><?= e($s['period_title']) ?> — <?= e(grade_fa($s['grade'])) ?> — ثبت: <?= e(fa_date($s['created_at'])) ?></p>
    </div>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap">
      <a class="btn btn-outline-dark" href="<?= e(url('students/edit', ['id' => $s['id']])) ?>"><?= icon('pen', 15) ?> ویرایش</a>
      <a class="btn btn-outline-secondary" href="<?= e(url('students/index')) ?>"><?= icon('arrow-right', 15) ?> بازگشت</a>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- ستون راست: کارت شناسنامه -->
  <div class="col-lg-4">
    <div class="card text-center">
      <div class="card-body" style="padding:1.8rem 1.25rem">
        <div class="avatar avatar-lg bg-primary" style="margin:0 auto .8rem"><?= e(fa_initial($s['first_name'])) ?></div>
        <h4><?= e($s['first_name'] . ' ' . $s['last_name']) ?></h4>
        <p class="text-muted mb-2"><?= $s['student_no'] ? 'شماره دانشجویی: ' . fa_num($s['student_no']) : '—' ?></p>
        <span class="badge badge-status bg-<?= fitness_class($ph['fitness_level'] ?? null) ?>">آمادگی: <?= e(fitness_fa($ph['fitness_level'] ?? null)) ?></span>
        <hr>
        <div class="row text-center" style="row-gap:.6rem">
          <div class="col-4"><div class="fw-bold"><?= $ph['height_cm'] ? fa_num($ph['height_cm']) : '—' ?></div><small class="text-muted">قد (cm)</small></div>
          <div class="col-4"><div class="fw-bold"><?= $ph['weight_kg'] ? fa_num($ph['weight_kg']) : '—' ?></div><small class="text-muted">وزن (kg)</small></div>
          <div class="col-4"><div class="fw-bold"><?= $bmi !== null ? fa_num($bmi, 1) : '—' ?></div><small class="text-muted">BMI</small></div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header-custom">اطلاعات تکمیلی</div>
      <div class="card-body">
        <div class="mb-3">
          <div style="display:flex;justify-content:space-between;font-size:.85rem">
            <span>مرخصی ورزشی</span>
            <span class="fw-bold"><?= fa_num($used) ?> از <?= fa_num($quota) ?></span>
          </div>
          <div class="progress"><div class="progress-bar <?= $quota > 0 && $used >= $quota ? 'bg-danger' : '' ?>" style="<?= $bar($quota ? $used * 100 / $quota : 0) ?>"></div></div>
          <small class="text-muted">باقی‌مانده: <?= fa_num(max(0, $quota - $used)) ?></small>
        </div>
        <div class="mb-3">
          <div style="display:flex;justify-content:space-between;font-size:.85rem">
            <span>حضور کلاس‌ها</span>
            <span class="fw-bold"><?= $attT ? fa_num($attP) . ' از ' . fa_num($attT) : '—' ?></span>
          </div>
          <div class="progress"><div class="progress-bar bg-success" style="<?= $bar($pct($attP, $attT) ?? 0) ?>"></div></div>
          <small class="text-muted">درصد حضور: <?= $pct($attP, $attT) !== null ? fa_percent($pct($attP, $attT)) : '—' ?></small>
        </div>
        <div class="mb-3">
          <div style="display:flex;justify-content:space-between;font-size:.85rem">
            <span>تمرینات کوهستان</span>
            <span class="fw-bold"><?= $mtnT ? fa_num($mtnP) . ' از ' . fa_num($mtnT) : '—' ?></span>
          </div>
          <div class="progress"><div class="progress-bar bg-info" style="<?= $bar($pct($mtnP, $mtnT) ?? 0) ?>"></div></div>
          <small class="text-muted">درصد حضور: <?= $pct($mtnP, $mtnT) !== null ? fa_percent($pct($mtnP, $mtnT)) : '—' ?></small>
        </div>
        <div class="mb-0">
          <div style="display:flex;justify-content:space-between;font-size:.85rem">
            <span>موانع نظامی</span>
            <span class="fw-bold"><?= $obsT ? fa_num($obsP) . ' از ' . fa_num($obsT) : '—' ?></span>
          </div>
          <div class="progress"><div class="progress-bar bg-warning" style="<?= $bar($pct($obsP, $obsT) ?? 0) ?>"></div></div>
          <small class="text-muted">درصد حضور: <?= $pct($obsP, $obsT) !== null ? fa_percent($pct($obsP, $obsT)) : '—' ?></small>
        </div>
      </div>
    </div>
  </div>

  <!-- ستون چپ: مشخصات و نمرات -->
  <div class="col-lg-8">
    <div class="card mb-4">
      <div class="card-header-custom"><span><?= icon('briefcase', 17) ?> مشخصات کامل</span></div>
      <div class="card-body">
        <div class="row g-3" style="font-size:.9rem">
          <div class="col-md-6"><strong>نشان:</strong> <?= e($s['badge'] ?? '') ?: '—' ?></div>
          <div class="col-md-6"><strong>یگان:</strong> <?= e($s['unit'] ?? '') ?: '—' ?></div>
          <div class="col-md-6"><strong>گردان:</strong> <?= e($s['battalion'] ?? '') ?: '—' ?></div>
          <div class="col-md-6"><strong>رسته:</strong> <?= e($s['branch'] ?? '') ?: '—' ?></div>
          <div class="col-md-6"><strong>شماره پرسنلی:</strong> <?= $s['personnel_no'] ? fa_num($s['personnel_no']) : '—' ?></div>
          <div class="col-md-6"><strong>کد ملی:</strong> <?= $s['national_code'] ? fa_num($s['national_code']) : '—' ?></div>
          <div class="col-md-6"><strong>نام پدر:</strong> <?= e($s['father_name'] ?? '') ?: '—' ?></div>
          <div class="col-md-6"><strong>تاریخ ثبت:</strong> <?= e(fa_date($s['created_at'])) ?></div>
          <div class="col-md-6"><strong>محل تولد:</strong> <?= e($s['birth_place'] ?? '') ?: '—' ?></div>
          <div class="col-md-6"><strong>محل سکونت:</strong> <?= e($s['residence'] ?? '') ?: '—' ?></div>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header-custom"><span><?= icon('weight', 17) ?> شاخص‌های بدنی و ورزشی</span></div>
      <div class="card-body">
        <div class="row g-3 text-center mb-3">
          <div class="col-md-3">
            <div style="padding:.9rem;background:#f4f6fb;border-radius:10px">
              <div class="fw-bold" style="font-size:1.3rem;color:var(--accent)"><?= $bmi !== null ? fa_num($bmi, 1) : '—' ?></div>
              <small class="text-muted">BMI</small>
            </div>
          </div>
          <div class="col-md-3">
            <div style="padding:.9rem;background:#f4f6fb;border-radius:10px">
              <div class="fw-bold" style="font-size:1.3rem;color:var(--success)"><?= $bmi !== null ? e(bmi_label((float)$bmi)) : '—' ?></div>
              <small class="text-muted">وضعیت BMI</small>
            </div>
          </div>
          <div class="col-md-3">
            <div style="padding:.9rem;background:#f4f6fb;border-radius:10px">
              <div class="fw-bold" style="font-size:1.3rem"><?= $avg !== null ? fa_num($avg, 2) : '—' ?></div>
              <small class="text-muted">میانگین نمرات</small>
            </div>
          </div>
          <div class="col-md-3">
            <div style="padding:.9rem;background:#f4f6fb;border-radius:10px">
              <div class="fw-bold" style="font-size:1.3rem"><?= ($ph['team_member'] ?? 'no') === 'yes' ? 'عضو تیم' : 'غیرعضو' ?></div>
              <small class="text-muted"><?= e($ph['team_name'] ?? '') ?: 'تیم ورزشی' ?></small>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table">
            <thead><tr><th>آیتم</th><th>نمره</th><th>رتبه در دوره</th><th>شرکت‌کننده</th></tr></thead>
            <tbody>
              <?php
              $items = [
                  ['swim_score',  'شنا',   $rank['items']['swim_score'] ?? null],
                  ['situp_score', 'شکم',   $rank['items']['situp_score'] ?? null],
                  ['run_score',   'دو',    $rank['items']['run_score'] ?? null],
                  ['pullup_score','بارفیکس',$rank['items']['pullup_score'] ?? null],
              ];
              foreach ($items as [$key, $lbl, $ri]): ?>
              <tr>
                <td><?= e($lbl) ?></td>
                <td><?= ($ph[$key] ?? '') !== '' ? fa_num($ph[$key], 2) : '—' ?></td>
                <td>
                  <?php if (!empty($ri['rank'])): ?>
                    <span class="badge bg-primary badge-status"><?= fa_num($ri['rank']) ?> از <?= fa_num($ri['count'] ?? 0) ?></span>
                  <?php else: ?>—<?php endif; ?>
                </td>
                <td><?= isset($ri['count']) ? fa_num($ri['count']) : '—' ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header-custom"><span><?= icon('medal', 17) ?> رتبه‌بندی و مسابقات</span></div>
      <div class="card-body">
        <div class="row g-3" style="font-size:.9rem">
          <div class="col-md-6">
            <strong>رتبه کلی در دوره:</strong>
            <?php if (!empty($rank['overall'])): ?>
              <span class="badge bg-primary badge-status"><?= fa_num($rank['overall']) ?> از <?= fa_num($rank['ranked_count'] ?? 0) ?></span>
            <?php else: ?>— (هنوز نمره‌ای ثبت نشده)<?php endif; ?>
          </div>
          <div class="col-md-6"><strong>سطح مسابقات:</strong> <?= e(comp_level_fa($ph['competition_level'] ?? null)) ?></div>
          <div class="col-md-6"><strong>رتبه مسابقات:</strong> <?= !empty($ph['competition_rank']) ? fa_num($ph['competition_rank']) : '—' ?></div>
          <div class="col-md-6"><strong>تعداد دانشجویان دوره:</strong> <?= fa_num($rank['total'] ?? 0) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>
