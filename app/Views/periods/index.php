<?php
/**
 * مدیریت دوره‌ها (والد دانشجویان)
 * متغیرها: $periods
 */
$pageTitle = 'دوره‌ها';
?>
<div class="card mb-4">
  <div class="card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem">
    <div>
      <h4 class="mb-1"><?= icon('calendar', 22) ?> دوره‌های ورودی</h4>
      <p class="text-muted mb-0">هر دوره (سال ورودی) والد دانشجویان خود است؛ با حذف دوره، تمام دانشجویان آن نیز حذف می‌شوند.</p>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- فرم ایجاد دوره -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header-custom"><span><?= icon('plus', 17) ?> ایجاد دوره جدید</span></div>
      <div class="card-body">
        <form method="post" action="<?= e(url('periods/create')) ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">عنوان دوره *</label>
            <input type="text" class="form-control <?= error_of('title') ? 'is-invalid' : '' ?>" name="title" value="<?= old('title') ?>" placeholder="مثلاً دوره ۱۴۰۴" required>
            <?php if (error_of('title')): ?><div class="invalid-feedback"><?= e(error_of('title')) ?></div><?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label">سال (شمسی) *</label>
            <input type="number" class="form-control <?= error_of('year') ? 'is-invalid' : '' ?>" name="year" value="<?= old('year') ?: '1404' ?>" min="1300" max="1500" required>
            <?php if (error_of('year')): ?><div class="invalid-feedback"><?= e(error_of('year')) ?></div><?php endif; ?>
            <small class="text-muted">هر سال فقط یک دوره می‌تواند داشته باشد.</small>
          </div>
          <div class="mb-3">
            <label class="form-label">توضیحات</label>
            <textarea class="form-control" name="description" rows="2"><?= old('description') ?></textarea>
          </div>
          <button type="submit" class="btn btn-dark w-100"><?= icon('save', 16) ?> ایجاد دوره</button>
        </form>
      </div>
    </div>
  </div>

  <!-- لیست دوره‌ها -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header-custom"><span><?= icon('grid', 17) ?> <?= fa_num(count($periods)) ?> دوره</span></div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr><th>دوره</th><th>سال</th><th>وضعیت</th><th>دانشجویان</th><th>توضیحات</th><th class="no-print">عملیات</th></tr>
            </thead>
            <tbody>
              <?php if ($periods): foreach ($periods as $p): ?>
              <tr>
                <td class="fw-bold"><?= e($p['title']) ?></td>
                <td><?= fa_num($p['year']) ?></td>
                <td>
                  <?php if ($p['status'] === 'active'): ?>
                    <span class="badge badge-status bg-success">فعال</span>
                  <?php else: ?>
                    <span class="badge badge-status bg-secondary">آرشیو</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="<?= e(url('students/index', ['period_id' => $p['id']])) ?>"><?= fa_num($p['student_count']) ?> نفر</a>
                </td>
                <td class="text-muted small" style="max-width:260px;white-space:normal"><?= e($p['description'] ?? '') ?: '—' ?></td>
                <td class="no-print" style="white-space:nowrap">
                  <button type="button" class="btn btn-sm btn-outline-dark" onclick="toggleEdit('<?= (int)$p['id'] ?>')" title="ویرایش"><?= icon('pen', 15) ?></button>
                  <form method="post" action="<?= e(url('periods/archive')) ?>" style="display:inline" data-confirm="<?= $p['status'] === 'active' ? 'این دوره آرشیو شود؟ دانشجویان آن فقط خواندنی می‌مانند.' : 'این دوره از آرشیو خارج و فعال شود؟' ?>">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button type="submit" class="btn btn-sm <?= $p['status'] === 'active' ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="<?= $p['status'] === 'active' ? 'آرشیو' : 'فعال‌سازی' ?>">
                      <?= icon($p['status'] === 'active' ? 'archive' : 'check', 15) ?>
                    </button>
                  </form>
                  <form method="post" action="<?= e(url('periods/delete')) ?>" style="display:inline" data-confirm="دوره «<?= e($p['title']) ?>» به همراه <?= fa_num($p['student_count']) ?> دانشجو حذف شود؟ این عملیات برگشت‌پذیر نیست!">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف"><?= icon('trash', 15) ?></button>
                  </form>
                </td>
              </tr>
              <tr id="editRow<?= (int)$p['id'] ?>" style="display:none;background:#fbfcfe">
                <td colspan="6" style="padding:1rem 1.25rem">
                  <form method="post" action="<?= e(url('periods/update')) ?>" class="row g-2 align-items-end" style="margin:0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <div class="col-md-4">
                      <label class="form-label">عنوان</label>
                      <input type="text" class="form-control" name="title" value="<?= e($p['title']) ?>" required>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">سال</label>
                      <input type="number" class="form-control" name="year" value="<?= (int)$p['year'] ?>" min="1300" max="1500" required>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">توضیحات</label>
                      <input type="text" class="form-control" name="description" value="<?= e($p['description'] ?? '') ?>">
                    </div>
                    <div class="col-md-2" style="display:flex;gap:.4rem">
                      <button type="submit" class="btn btn-dark" style="flex:1"><?= icon('save', 15) ?> ذخیره</button>
                      <button type="button" class="btn btn-outline-secondary" onclick="toggleEdit('<?= (int)$p['id'] ?>')">لغو</button>
                    </div>
                  </form>
                </td>
              </tr>
              <?php endforeach; else: ?>
              <tr><td colspan="6" class="text-center text-muted py-5">هنوز دوره‌ای ایجاد نشده است. برای ثبت دانشجو ابتدا یک دوره بسازید.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function toggleEdit(id) {
  var row = document.getElementById('editRow' + id);
  if (!row) return;
  row.style.display = row.style.display === 'none' ? '' : 'none';
}
</script>
