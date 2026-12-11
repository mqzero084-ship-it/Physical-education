<?php
/**
 * فرم افزودن دانشجو — سه بخش: اصلی / ثانویه / تکمیلی
 * متغیرها: $periods, $selectedPeriod
 */
$pageTitle = 'افزودن دانشجو';

$f = fn(string $key) => old($key);
$err = fn(string $key) => error_of($key) ? '<div class="invalid-feedback">' . e(error_of($key)) . '</div>' : '';
$cls = fn(string $key) => error_of($key) ? ' is-invalid' : '';
?>
<div class="card mb-4">
  <div class="card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem">
    <div>
      <h4 class="mb-1"><?= icon('user-plus', 22) ?> ثبت دانشجوی جدید</h4>
      <p class="text-muted mb-0">اطلاعات در سه بخش وارد می‌شود؛ بخش اصلی الزامی است.</p>
    </div>
    <a class="btn btn-outline-dark" href="<?= e(url('students/index')) ?>"><?= icon('arrow-right', 15) ?> بازگشت به لیست</a>
  </div>
</div>

<form method="post" action="<?= e(url('students/create')) ?>">
  <?= csrf_field() ?>

  <!-- ======= بخش اصلی ======= -->
  <div class="card mb-4">
    <div class="card-header-custom"><span><?= icon('user', 17) ?> اطلاعات اصلی</span></div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">دوره (سال ورودی) *</label>
          <select class="form-select<?= $cls('period_id') ?>" name="period_id" required>
            <option value="">انتخاب کنید</option>
            <?php foreach ($periods as $p): ?>
              <option value="<?= (int)$p['id'] ?>" <?= (int)$selectedPeriod === (int)$p['id'] || (int)$f('period_id') === (int)$p['id'] ? 'selected' : '' ?>>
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
              <option value="<?= $g ?>" <?= (string)$f('grade') === (string)$g ? 'selected' : '' ?>><?= e(grade_fa($g)) ?></option>
            <?php endfor; ?>
          </select>
          <?= $err('grade') ?>
        </div>
        <div class="col-md-2">
          <label class="form-label">نام *</label>
          <input type="text" class="form-control<?= $cls('first_name') ?>" name="first_name" value="<?= $f('first_name') ?>" required>
          <?= $err('first_name') ?>
        </div>
        <div class="col-md-2">
          <label class="form-label">نام خانوادگی *</label>
          <input type="text" class="form-control<?= $cls('last_name') ?>" name="last_name" value="<?= $f('last_name') ?>" required>
          <?= $err('last_name') ?>
        </div>

        <div class="col-md-3">
          <label class="form-label">نشان</label>
          <input type="text" class="form-control" name="badge" value="<?= $f('badge') ?>" placeholder="مثلاً درجه یک">
        </div>
        <div class="col-md-3">
          <label class="form-label">یگان</label>
          <input type="text" class="form-control" name="unit" value="<?= $f('unit') ?>" placeholder="مثلاً یگان ۱ دانشگاه افسری">
        </div>
        <div class="col-md-3">
          <label class="form-label">گردان</label>
          <input type="text" class="form-control" name="battalion" value="<?= $f('battalion') ?>" placeholder="مثلاً گردان امام حسین (ع)">
        </div>
        <div class="col-md-3">
          <label class="form-label">رسته</label>
          <input type="text" class="form-control" name="branch" value="<?= $f('branch') ?>" placeholder="مثلاً پیاده / زرهی">
        </div>

        <div class="col-md-3">
          <label class="form-label">شماره دانشجویی</label>
          <input type="text" class="form-control" name="student_no" value="<?= $f('student_no') ?>" inputmode="numeric">
        </div>
        <div class="col-md-3">
          <label class="form-label">شماره پرسنلی</label>
          <input type="text" class="form-control" name="personnel_no" value="<?= $f('personnel_no') ?>" inputmode="numeric">
        </div>
        <div class="col-md-3">
          <label class="form-label">کد ملی</label>
          <input type="text" class="form-control<?= $cls('national_code') ?>" name="national_code" value="<?= $f('national_code') ?>" maxlength="10" inputmode="numeric">
          <?= $err('national_code') ?>
        </div>
        <div class="col-md-3">
          <label class="form-label">نام پدر</label>
          <input type="text" class="form-control" name="father_name" value="<?= $f('father_name') ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label">محل تولد</label>
          <input type="text" class="form-control" name="birth_place" value="<?= $f('birth_place') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">محل سکونت</label>
          <input type="text" class="form-control" name="residence" value="<?= $f('residence') ?>">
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
          <input type="number" class="form-control" name="height_cm" value="<?= $f('height_cm') ?>" min="100" max="230" step="0.1">
        </div>
        <div class="col-md-3">
          <label class="form-label">وزن (کیلوگرم)</label>
          <input type="number" class="form-control" name="weight_kg" value="<?= $f('weight_kg') ?>" min="30" max="200" step="0.1">
        </div>
        <div class="col-md-3">
          <label class="form-label">سطح آمادگی جسمانی</label>
          <select class="form-select" name="fitness_level">
            <option value="">نامشخص</option>
            <?php foreach (['excellent' => 'عالی', 'good' => 'خوب', 'average' => 'متوسط', 'weak' => 'ضعیف'] as $k => $lbl): ?>
              <option value="<?= $k ?>" <?= $f('fitness_level') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">عضویت در تیم ورزشی</label>
          <select class="form-select" name="team_member" id="teamMember">
            <option value="no" <?= $f('team_member') !== 'yes' ? 'selected' : '' ?>>خیر</option>
            <option value="yes" <?= $f('team_member') === 'yes' ? 'selected' : '' ?>>بله</option>
          </select>
        </div>

        <div class="col-md-4" id="teamNameBox">
          <label class="form-label">نام تیم ورزشی</label>
          <input type="text" class="form-control<?= $cls('team_name') ?>" name="team_name" value="<?= $f('team_name') ?>" placeholder="مثلاً تیم والیبال">
          <?= $err('team_name') ?>
        </div>
        <div class="col-md-4">
          <label class="form-label">سطح مسابقات</label>
          <select class="form-select" name="competition_level">
            <option value="">ندارد</option>
            <?php foreach (['team_a' => 'تیم‌های الف', 'aja' => 'آجا', 'nezaja' => 'نزاجا', 'armed_forces' => 'نیروهای مسلح'] as $k => $lbl): ?>
              <option value="<?= $k ?>" <?= $f('competition_level') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">رتبه مسابقات</label>
          <input type="number" class="form-control<?= $cls('competition_rank') ?>" name="competition_rank" value="<?= $f('competition_rank') ?>" min="1" max="999">
          <?= $err('competition_rank') ?>
        </div>

        <div class="col-12"><hr style="margin:.4rem 0"><span class="form-label">نمرات ارزشیابی (۰ تا ۲۰)</span></div>
        <div class="col-md-3">
          <label class="form-label">شنا</label>
          <input type="number" class="form-control<?= $cls('swim_score') ?>" name="swim_score" value="<?= $f('swim_score') ?>" min="0" max="20" step="0.01">
          <?= $err('swim_score') ?>
        </div>
        <div class="col-md-3">
          <label class="form-label">شکم</label>
          <input type="number" class="form-control<?= $cls('situp_score') ?>" name="situp_score" value="<?= $f('situp_score') ?>" min="0" max="20" step="0.01">
          <?= $err('situp_score') ?>
        </div>
        <div class="col-md-3">
          <label class="form-label">دو</label>
          <input type="number" class="form-control<?= $cls('run_score') ?>" name="run_score" value="<?= $f('run_score') ?>" min="0" max="20" step="0.01">
          <?= $err('run_score') ?>
        </div>
        <div class="col-md-3">
          <label class="form-label">بارفیکس</label>
          <input type="number" class="form-control<?= $cls('pullup_score') ?>" name="pullup_score" value="<?= $f('pullup_score') ?>" min="0" max="20" step="0.01">
          <?= $err('pullup_score') ?>
        </div>
      </div>
    </div>
  </div>

  <!-- ======= بخش تکمیلی ======= -->
  <div class="card mb-4">
    <div class="card-header-custom"><span><?= icon('calendar', 17) ?> اطلاعات تکمیلی — مرخصی و حضور</span></div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">سهمیه مرخصی ورزشی</label>
          <input type="number" class="form-control" name="pe_quota" value="<?= $f('pe_quota') ?: e(setting('default_pe_quota', '6')) ?>" min="0">
        </div>
        <div class="col-md-3">
          <label class="form-label">مرخصی مصرف‌شده</label>
          <input type="number" class="form-control" name="pe_quota_used" value="<?= $f('pe_quota_used') ?: '0' ?>" min="0">
        </div>
        <div class="col-md-3">
          <label class="form-label">کل جلسات تربیت بدنی</label>
          <input type="number" class="form-control" name="attendance_total" value="<?= $f('attendance_total') ?: '0' ?>" min="0">
        </div>
        <div class="col-md-3">
          <label class="form-label">حضور</label>
          <input type="number" class="form-control<?= $cls('attendance_present') ?>" name="attendance_present" value="<?= $f('attendance_present') ?: '0' ?>" min="0">
          <?= $err('attendance_present') ?>
        </div>

        <div class="col-md-3">
          <label class="form-label">کل تمرینات کوهستان</label>
          <input type="number" class="form-control" name="mountain_total" value="<?= $f('mountain_total') ?: '0' ?>" min="0">
        </div>
        <div class="col-md-3">
          <label class="form-label">حضور کوهستان</label>
          <input type="number" class="form-control<?= $cls('mountain_present') ?>" name="mountain_present" value="<?= $f('mountain_present') ?: '0' ?>" min="0">
          <?= $err('mountain_present') ?>
        </div>
        <div class="col-md-3">
          <label class="form-label">کل موانع نظامی</label>
          <input type="number" class="form-control" name="obstacle_total" value="<?= $f('obstacle_total') ?: '0' ?>" min="0">
        </div>
        <div class="col-md-3">
          <label class="form-label">حضور موانع</label>
          <input type="number" class="form-control<?= $cls('obstacle_present') ?>" name="obstacle_present" value="<?= $f('obstacle_present') ?: '0' ?>" min="0">
          <?= $err('obstacle_present') ?>
        </div>
      </div>
    </div>
  </div>

  <div style="display:flex;gap:.6rem;flex-wrap:wrap">
    <button type="submit" class="btn btn-dark btn-lg"><?= icon('save', 17) ?> ثبت دانشجو</button>
    <a class="btn btn-outline-secondary" href="<?= e(url('students/index')) ?>">انصراف</a>
  </div>
</form>

<script>
/* نمایش/مخفی کردن نام تیم بر اساس عضویت */
(function () {
  var tm = document.getElementById('teamMember');
  var box = document.getElementById('teamNameBox');
  function sync() { box.style.display = tm.value === 'yes' ? '' : 'none'; }
  tm.addEventListener('change', sync); sync();
})();
</script>
