<?php
/**
 * فرم ویرایش دانشجو
 * متغیرها: $s (شامل physical و supplement), $periods
 */
$pageTitle = 'ویرایش دانشجو';

$ph = $s['physical'] ?? [];
$sp = $s['supplement'] ?? [];

/* اولویت با مقادیر ارسال‌شده قبلی (پس از خطای اعتبارسنجی)، سپس مقادیر دیتابیس */
$v = fn($key, $db) => old($key) !== '' ? old($key) : (string)($db ?? '');
$err = fn(string $key) => error_of($key) ? '<div class="invalid-feedback">' . e(error_of($key)) . '</div>' : '';
$cls = fn(string $key) => error_of($key) ? ' is-invalid' : '';
?>
<div class="card mb-4">
  <div class="card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem">
    <div>
      <h4 class="mb-1"><?= icon('pen', 22) ?> ویرایش: <?= e($s['first_name'] . ' ' . $s['last_name']) ?></h4>
      <p class="text-muted mb-0"><?= e($s['period_title']) ?> — <?= e(grade_fa($s['grade'])) ?></p>
    </div>
    <div style="display:flex;gap:.5rem">
      <a class="btn btn-outline-primary" href="<?= e(url('students/view', ['id' => $s['id']])) ?>"><?= icon('eye', 15) ?> پرونده</a>
      <a class="btn btn-outline-dark" href="<?= e(url('students/index')) ?>"><?= icon('arrow-right', 15) ?> بازگشت</a>
    </div>
  </div>
</div>

<form method="post" action="<?= e(url('students/update')) ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">

  <!-- ======= بخش اصلی ======= -->
  <div class="card mb-4">
    <div class="card-header-custom"><span><?= icon('user', 17) ?> اطلاعات اصلی</span></div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">دوره *</label>
          <select class="form-select<?= $cls('period_id') ?>" name="period_id" required>
            <?php foreach ($periods as $p): ?>
              <option value="<?= (int)$p['id'] ?>" <?= (int)$s['period_id'] === (int)$p['id'] ? 'selected' : '' ?>>
                <?= e($p['title']) ?> (<?= fa_num($p['year']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <?= $err('period_id') ?>
        </div>
        <div class="col-md-4">
          <label class="form-label">سال تحصیلی *</label>
          <select class="form-select<?= $cls('grade') ?>" name="grade">
            <?php for ($g = 1; $g <= 4; $g++): ?>
              <option value="<?= $g ?>" <?= (int)$s['grade'] === $g ? 'selected' : '' ?>><?= e(grade_fa($g)) ?></option>
            <?php endfor; ?>
          </select>
          <?= $err('grade') ?>
        </div>
        <div class="col-md-2">
          <label class="form-label">نام *</label>
          <input type="text" class="form-control<?= $cls('first_name') ?>" name="first_name" value="<?= e($v('first_name', $s['first_name'])) ?>" required>
          <?= $err('first_name') ?>
        </div>
        <div class="col-md-2">
          <label class="form-label">نام خانوادگی *</label>
          <input type="text" class="form-control<?= $cls('last_name') ?>" name="last_name" value="<?= e($v('last_name', $s['last_name'])) ?>" required>
          <?= $err('last_name') ?>
        </div>

        <div class="col-md-3">
          <label class="form-label">نشان</label>
          <input type="text" class="form-control" name="badge" value="<?= e($v('badge', $s['badge'] ?? '')) ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">یگان</label>
          <input type="text" class="form-control" name="unit" value="<?= e($v('unit', $s['unit'] ?? '')) ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">گردان</label>
          <input type="text" class="form-control" name="battalion" value="<?= e($v('battalion', $s['battalion'] ?? '')) ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label">رسته</label>
          <input type="text" class="form-control" name="branch" value="<?= e($v('branch', $s['branch'] ?? '')) ?>">
        </div>

        <div class="col-md-3">
          <label class="form-label">شماره دانشجویی</label>
          <input type="text" class="form-control" name="student_no" value="<?= e($v('student_no', $s['student_no'] ?? '')) ?>" inputmode="numeric">
        </div>
        <div class="col-md-3">
          <label class="form-label">شماره پرسنلی</label>
          <input type="text" class="form-control" name="personnel_no" value="<?= e($v('personnel_no', $s['personnel_no'] ?? '')) ?>" inputmode="numeric">
        </div>
        <div class="col-md-3">
          <label class="form-label">کد ملی</label>
          <input type="text" class="form-control<?= $cls('national_code') ?>" name="national_code" value="<?= e($v('national_code', $s['national_code'] ?? '')) ?>" maxlength="10" inputmode="numeric">
          <?= $err('national_code') ?>
        </div>
        <div class="col-md-3">
          <label class="form-label">نام پدر</label>
          <input type="text" class="form-control" name="father_name" value="<?= e($v('father_name', $s['father_name'] ?? '')) ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label">محل تولد</label>
          <input type="text" class="form-control" name="birth_place" value="<?= e($v('birth_place', $s['birth_place'] ?? '')) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">محل سکونت</label>
          <input type="text" class="form-control" name="residence" value="<?= e($v('residence', $s['residence'] ?? '')) ?>">
        </div>
      </div>
    </div>
  </div>

  <!-- ======= بخش ثانویه ======= -->
  <div class="card mb-4">
    <div class="card-header-custom"><span><?= icon('activity', 17) ?> اطلاعات ثانویه — بدنی و ورزشی</span></div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">قد (سانتی‌متر)</label>
          <input type="number" class="form-control" name="height_cm" value="<?= e($v('height_cm', $ph['height_cm'] ?? '')) ?>" min="100" max="230" step="0.1">
        </div>
        <div class="col-md-3">
          <label class="form-label">وزن (کیلوگرم)</label>
          <input type="number" class="form-control" name="weight_kg" value="<?= e($v('weight_kg', $ph['weight_kg'] ?? '')) ?>" min="30" max="200" step="0.1">
        </div>
        <div class="col-md-3">
          <label class="form-label">سطح آمادگی جسمانی</label>
          <select class="form-select" name="fitness_level">
            <option value="">نامشخص</option>
            <?php foreach (['excellent' => 'عالی', 'good' => 'خوب', 'average' => 'متوسط', 'weak' => 'ضعیف'] as $k => $lbl): ?>
              <option value="<?= $k ?>" <?= ($ph['fitness_level'] ?? '') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">عضویت در تیم ورزشی</label>
          <select class="form-select" name="team_member" id="teamMember">
            <option value="no" <?= ($ph['team_member'] ?? 'no') !== 'yes' ? 'selected' : '' ?>>خیر</option>
            <option value="yes" <?= ($ph['team_member'] ?? 'no') === 'yes' ? 'selected' : '' ?>>بله</option>
          </select>
        </div>

        <div class="col-md-4" id="teamNameBox">
          <label class="form-label">نام تیم ورزشی</label>
          <input type="text" class="form-control<?= $cls('team_name') ?>" name="team_name" value="<?= e($v('team_name', $ph['team_name'] ?? '')) ?>">
          <?= $err('team_name') ?>
        </div>
        <div class="col-md-4">
          <label class="form-label">سطح مسابقات</label>
          <select class="form-select" name="competition_level">
            <option value="">ندارد</option>
            <?php foreach (['team_a' => 'تیم‌های الف', 'aja' => 'آجا', 'nezaja' => 'نزاجا', 'armed_forces' => 'نیروهای مسلح'] as $k => $lbl): ?>
              <option value="<?= $k ?>" <?= ($ph['competition_level'] ?? '') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">رتبه مسابقات</label>
          <input type="number" class="form-control<?= $cls('competition_rank') ?>" name="competition_rank" value="<?= e($v('competition_rank', $ph['competition_rank'] ?? '')) ?>" min="1" max="999">
          <?= $err('competition_rank') ?>
        </div>

        <div class="col-12"><hr style="margin:.4rem 0"><span class="form-label">نمرات ارزشیابی (۰ تا ۲۰)</span></div>
        <?php foreach ([['swim_score', 'شنا'], ['situp_score', 'شکم'], ['run_score', 'دو'], ['pullup_score', 'بارفیکس']] as [$key, $lbl]): ?>
        <div class="col-md-3">
          <label class="form-label"><?= e($lbl) ?></label>
          <input type="number" class="form-control<?= $cls($key) ?>" name="<?= $key ?>" value="<?= e($v($key, $ph[$key] ?? '')) ?>" min="0" max="20" step="0.01">
          <?= $err($key) ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- ======= بخش تکمیلی ======= -->
  <div class="card mb-4">
    <div class="card-header-custom"><span><?= icon('calendar', 17) ?> اطلاعات تکمیلی — مرخصی و حضور</span></div>
    <div class="card-body">
      <div class="row g-3">
        <?php
        $spFields = [
          ['pe_quota',           'سهمیه مرخصی ورزشی'],
          ['pe_quota_used',      'مرخصی مصرف‌شده'],
          ['attendance_total',   'کل جلسات تربیت بدنی'],
          ['attendance_present', 'حضور'],
          ['mountain_total',     'کل تمرینات کوهستان'],
          ['mountain_present',   'حضور کوهستان'],
          ['obstacle_total',     'کل موانع نظامی'],
          ['obstacle_present',   'حضور موانع'],
        ];
        foreach ($spFields as [$key, $lbl]): ?>
        <div class="col-md-3">
          <label class="form-label"><?= e($lbl) ?></label>
          <input type="number" class="form-control<?= $cls($key) ?>" name="<?= $key ?>" value="<?= e($v($key, (int)($sp[$key] ?? 0))) ?>" min="0">
          <?= $err($key) ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div style="display:flex;gap:.6rem;flex-wrap:wrap">
    <button type="submit" class="btn btn-dark btn-lg"><?= icon('save', 17) ?> ذخیره تغییرات</button>
    <a class="btn btn-outline-secondary" href="<?= e(url('students/view', ['id' => $s['id']])) ?>">انصراف</a>
  </div>
</form>

<script>
(function () {
  var tm = document.getElementById('teamMember');
  var box = document.getElementById('teamNameBox');
  function sync() { box.style.display = tm.value === 'yes' ? '' : 'none'; }
  tm.addEventListener('change', sync); sync();
})();
</script>
