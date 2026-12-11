<?php
/**
 * محاسبات و فرمول‌ها — BMI، BMR، درصد چربی، وزن ایده‌آل + میانگین ارزشیابی
 * متغیرها: $result (null یا آرایه نتیجه)
 */
$pageTitle = 'محاسبات و فرمول‌ها';

$err = fn(string $key) => error_of($key) ? '<div class="invalid-feedback">' . e(error_of($key)) . '</div>' : '';
$cls = fn(string $key) => error_of($key) ? ' is-invalid' : '';
?>
<div class="card mb-4">
  <div class="card-body">
    <h4 class="mb-1"><?= icon('calculator', 22) ?> ماشین‌حساب تربیت بدنی</h4>
    <p class="text-muted mb-0">
      فرمول‌ها — BMI: وزن ÷ قد² | BMR: میفلین-سنت‌جور | درصد چربی: Deurenberg | وزن ایده‌آل: BMI = ۲۲
    </p>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header-custom"><span><?= icon('weight', 17) ?> اطلاعات ورودی</span></div>
      <div class="card-body">
        <form method="post" action="<?= e(url('calculator/index')) ?>">
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">قد (سانتی‌متر) *</label>
              <input type="number" class="form-control<?= $cls('height_cm') ?>" name="height_cm" value="<?= old('height_cm') ?: '175' ?>" min="100" max="230" step="0.1" required>
              <?= $err('height_cm') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">وزن (کیلوگرم) *</label>
              <input type="number" class="form-control<?= $cls('weight_kg') ?>" name="weight_kg" value="<?= old('weight_kg') ?: '70' ?>" min="30" max="200" step="0.1" required>
              <?= $err('weight_kg') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">سن *</label>
              <input type="number" class="form-control<?= $cls('age') ?>" name="age" value="<?= old('age') ?: '21' ?>" min="16" max="70" required>
              <?= $err('age') ?>
            </div>
            <div class="col-md-4">
              <label class="form-label">جنسیت</label>
              <select class="form-select" name="gender">
                <option value="male" <?= old('gender') !== 'female' ? 'selected' : '' ?>>مرد</option>
                <option value="female" <?= old('gender') === 'female' ? 'selected' : '' ?>>زن</option>
              </select>
            </div>
            <div class="col-12"><hr style="margin:.3rem 0"><span class="form-label">نمرات ارزشیابی (اختیاری — ۰ تا ۲۰)</span></div>
            <?php foreach ([['swim_score', 'شنا'], ['situp_score', 'شکم'], ['run_score', 'دو'], ['pullup_score', 'بارفیکس']] as [$key, $lbl]): ?>
            <div class="col-md-3">
              <label class="form-label"><?= e($lbl) ?></label>
              <input type="number" class="form-control<?= $cls($key) ?>" name="<?= $key ?>" value="<?= old($key) ?>" min="0" max="20" step="0.01" placeholder="اختیاری">
              <?= $err($key) ?>
            </div>
            <?php endforeach; ?>
          </div>
          <button type="submit" class="btn btn-dark w-100 mt-3"><?= icon('activity', 16) ?> محاسبه</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header-custom"><span><?= icon('percent', 17) ?> نتیجه محاسبات</span></div>
      <div class="card-body">
        <?php if ($result): ?>
        <div class="result-box">
          <div class="result-value mb-2"><?= fa_num($result['bmi'], 1) ?> — <?= e($result['bmi_lbl']) ?></div>
          <small class="opacity-75">BMI = وزن (kg) ÷ قد² (m)</small>
          <div class="result-grid mt-3">
            <div>
              <div class="rv"><?= fa_num($result['bmr']) ?></div>
              <div class="rl">BMR (کیلو‌کالری در روز)</div>
            </div>
            <div>
              <div class="rv"><?= fa_num($result['fat'], 1) ?>٪</div>
              <div class="rl">درصد چربی تخمینی</div>
            </div>
            <div>
              <div class="rv"><?= fa_num($result['ideal'], 1) ?></div>
              <div class="rl">وزن ایده‌آل (kg)</div>
            </div>
            <div>
              <div class="rv"><?= $result['avg'] !== null ? fa_num($result['avg'], 2) : '—' ?></div>
              <div class="rl">میانگین ارزشیابی<?= $result['avg_lbl'] ? ' — ' . e($result['avg_lbl']) : '' ?></div>
            </div>
          </div>
        </div>
        <table class="table mt-3">
          <tbody>
            <tr><td>BMI (شاخص توده بدنی)</td><td class="fw-bold"><?= fa_num($result['bmi'], 1) ?> — <?= e($result['bmi_lbl']) ?></td></tr>
            <tr><td>BMR (متابولیسم پایه)</td><td class="fw-bold"><?= fa_num($result['bmr']) ?> kcal</td></tr>
            <tr><td>درصد چربی بدن (Deurenberg)</td><td class="fw-bold"><?= fa_num($result['fat'], 1) ?>٪</td></tr>
            <tr><td>وزن ایده‌آل (BMI = ۲۲)</td><td class="fw-bold"><?= fa_num($result['ideal'], 1) ?> kg</td></tr>
            <tr><td>میانگین نمرات ارزشیابی</td><td class="fw-bold"><?= $result['avg'] !== null ? fa_num($result['avg'], 2) . ' — ' . e($result['avg_lbl']) : '—' ?></td></tr>
          </tbody>
        </table>
        <?php else: ?>
        <div class="result-box">
          <div class="rv mb-2">—</div>
          <small class="opacity-75">اطلاعات فرم را وارد کرده و روی «محاسبه» بزنید.</small>
        </div>
        <p class="text-muted small mt-3 mb-0">
          BMI کمتر از ۱۸.۵: کم‌وزن | ۱۸.۵ تا ۲۵: نرمال | ۲۵ تا ۳۰: اضافه وزن | بیش از ۳۰: چاقی
        </p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
