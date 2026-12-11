<?php
/**
 * لیست دانشجویان — فیلتر، صفحه‌بندی، عملیات گروهی، خروجی
 * متغیرها: $rows, $total, $page, $pages, $filters, $periods
 */
$pageTitle = 'لیست دانشجویان';

$qs = array_filter($filters, fn($v) => $v !== '' && $v !== null && $v !== 0);
$exportParams = $qs;
?>
<div class="filter-bar">
  <form method="get" action="index.php">
    <input type="hidden" name="r" value="students/index">
    <div class="row g-3 align-items-end">
      <div class="col-md-3">
        <label class="form-label" for="q">جستجو</label>
        <input type="text" class="form-control" id="q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="نام، شماره دانشجویی، کد ملی...">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="period_id">دوره</label>
        <select class="form-select" id="period_id" name="period_id">
          <option value="">همه دوره‌ها</option>
          <?php foreach ($periods as $p): ?>
            <option value="<?= (int)$p['id'] ?>" <?= (int)($filters['period_id'] ?? 0) === (int)$p['id'] ? 'selected' : '' ?>>
              <?= e($p['title']) ?> (<?= fa_num($p['year']) ?>)<?= $p['status'] === 'archived' ? ' — آرشیو' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="grade">سال تحصیلی</label>
        <select class="form-select" id="grade" name="grade">
          <option value="">همه</option>
          <?php for ($g = 1; $g <= 4; $g++): ?>
            <option value="<?= $g ?>" <?= (int)($filters['grade'] ?? 0) === $g ? 'selected' : '' ?>><?= e(grade_fa($g)) ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label" for="team_level">سطح مسابقات</label>
        <select class="form-select" id="team_level" name="team_level">
          <option value="">همه</option>
          <?php foreach (['team_a' => 'تیم‌های الف', 'aja' => 'آجا', 'nezaja' => 'نزاجا', 'armed_forces' => 'نیروهای مسلح'] as $k => $lbl): ?>
            <option value="<?= $k ?>" <?= ($filters['team_level'] ?? '') === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2" style="display:flex;gap:.5rem">
        <button type="submit" class="btn btn-dark" style="flex:1"><?= icon('filter', 15) ?> فیلتر</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('students/index')) ?>" title="حذف فیلترها"><?= icon('rotate', 16) ?></a>
      </div>
    </div>
  </form>
</div>

<!-- عملیات گروهی + جدول -->
<form method="post" action="<?= e(url('students/bulk', $qs)) ?>" id="bulkForm">
  <?= csrf_field() ?>

  <div class="bulk-bar" id="bulkBar">
    <span class="count-chip"><span id="bulkCount">۰</span> نفر انتخاب شده</span>
    <select class="form-select" name="bulk_action" style="width:auto;min-width:170px">
      <option value="present">ثبت حضور (+۱ جلسه)</option>
      <option value="absent">ثبت غیبت (+۱ جلسه)</option>
      <option value="use_quota">مصرف یک مرخصی ورزشی</option>
      <option value="delete">حذف انتخاب‌شده‌ها</option>
    </select>
    <button type="submit" class="btn btn-sm"><?= icon('check', 15) ?> اجرا</button>
    <span class="small opacity-75" style="margin-inline-start:auto">دقت کنید: عملیات گروهی برگشت‌پذیر نیست.</span>
  </div>

  <div class="card">
    <div class="card-header-custom">
      <span><?= icon('users', 17) ?> <?= fa_num($total) ?> دانشجو</span>
      <div style="display:flex;gap:.5rem;flex-wrap:wrap">
        <a class="btn btn-sm btn-outline-success" href="<?= e(url('students/export', $exportParams + ['format' => 'csv'])) ?>"><?= icon('file', 15) ?> CSV</a>
        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('students/export', $exportParams + ['format' => 'excel'])) ?>"><?= icon('grid', 15) ?> Excel</a>
        <a class="btn btn-sm btn-outline-dark" href="<?= e(url('students/export', $exportParams + ['format' => 'pdf'])) ?>" target="_blank"><?= icon('file', 15) ?> PDF (چاپ)</a>
        <a class="btn btn-sm btn-dark" href="<?= e(url('students/add')) ?>"><?= icon('plus', 15) ?> افزودن</a>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover" id="studentsTable">
          <thead>
            <tr>
              <th><input type="checkbox" class="form-check-input" id="selectAll"></th>
              <th>#</th>
              <th>نام و نام خانوادگی</th>
              <th>دوره</th>
              <th>سال تحصیلی</th>
              <th>رسته / گردان</th>
              <th>BMI</th>
              <th>آمادگی</th>
              <th>حضور</th>
              <th class="no-print">عملیات</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows): $i = ($page - 1) * 10; foreach ($rows as $r): $i++;
              $bmi = calc_bmi($r['weight_kg'] ?? null, $r['height_cm'] ?? null);
              $attT = (int)($r['attendance_total'] ?? 0);
              $attP = (int)($r['attendance_present'] ?? 0);
            ?>
            <tr>
              <td><input type="checkbox" class="form-check-input row-check" name="ids[]" value="<?= (int)$r['id'] ?>"></td>
              <td><?= fa_num($i) ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:.5rem">
                  <div class="avatar"><?= e(fa_initial($r['first_name'])) ?></div>
                  <?= e($r['first_name'] . ' ' . $r['last_name']) ?>
                </div>
                <small class="text-muted"><?= $r['student_no'] ? fa_num($r['student_no']) : '—' ?></small>
              </td>
              <td>
                <?= e($r['period_title']) ?>
                <?php if (($r['period_status'] ?? '') === 'archived'): ?><span class="badge bg-secondary badge-status">آرشیو</span><?php endif; ?>
              </td>
              <td><?= e(grade_fa($r['grade'])) ?></td>
              <td><?= e(($r['branch'] ?? '') ?: '—') ?> <small class="text-muted"><?= e(($r['battalion'] ?? '') ?: '') ?></small></td>
              <td>
                <?php if ($bmi !== null): ?>
                  <span class="badge badge-status bg-<?= bmi_class((float)$bmi) ?>"><?= fa_num($bmi, 1) ?></span>
                  <small class="text-muted"><?= e(bmi_label((float)$bmi)) ?></small>
                <?php else: ?>—<?php endif; ?>
              </td>
              <td><span class="badge badge-status bg-<?= fitness_class($r['fitness_level'] ?? null) ?>"><?= e(fitness_fa($r['fitness_level'] ?? null)) ?></span></td>
              <td>
                <?php if ($attT > 0): ?>
                  <?= fa_num($attP) ?>/<?= fa_num($attT) ?> (<?= fa_percent($attP * 100 / $attT) ?>)
                <?php else: ?>—<?php endif; ?>
              </td>
              <td class="no-print" style="white-space:nowrap">
                <a class="btn btn-sm btn-outline-primary" href="<?= e(url('students/view', ['id' => $r['id']])) ?>" title="مشاهده"><?= icon('eye', 15) ?></a>
                <a class="btn btn-sm btn-outline-dark" href="<?= e(url('students/edit', ['id' => $r['id']])) ?>" title="ویرایش"><?= icon('pen', 15) ?></a>
                <button type="submit" form="delRow<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-danger" title="حذف"><?= icon('trash', 15) ?></button>
              </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="10" class="text-center text-muted py-5">دانشجویی با این فیلترها یافت نشد.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($pages > 1): ?>
      <nav class="pagination">
        <?php
          $mk = fn($p, $lbl, $dis = false) => '<a class="page-link ' . ($p === $page ? 'active' : '') . ($dis ? ' disabled' : '') . '" href="' . e(url('students/index', array_merge($qs, ['page' => $p]))) . '">' . $lbl . '</a>';
          echo $mk(max(1, $page - 1), 'قبلی', $page <= 1);
          for ($p = 1; $p <= $pages; $p++) { echo $mk($p, fa_num($p)); }
          echo $mk(min($pages, $page + 1), 'بعدی', $page >= $pages);
        ?>
      </nav>
      <?php endif; ?>
    </div>
  </div>
</form>

<?php if ($rows): foreach ($rows as $r): ?>
<form method="post" action="<?= e(url('students/delete')) ?>" id="delRow<?= (int)$r['id'] ?>" data-confirm="دانشجو «<?= e($r['first_name'] . ' ' . $r['last_name']) ?>» حذف شود؟">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
</form>
<?php endforeach; endif; ?>
