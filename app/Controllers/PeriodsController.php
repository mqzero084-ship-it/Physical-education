<?php
/**
 * کنترلر دوره‌ها — والد دانشجویان (۱۴۰۱ / ۱۴۰۲ / ۱۴۰۳)
 * ایجاد / ویرایش / آرشیو / بازگردانی / حذف
 */
declare(strict_types=1);

class PeriodsController extends Controller
{
    public function index(): void
    {
        $this->render('periods/index', ['periods' => Period::all()]);
    }

    /** ایجاد دوره جدید */
    public function create(): void
    {
        if (!$this->isPost()) { $this->redirect('periods/index'); }
        $this->checkCsrf();

        $title = $this->post('title');
        $year  = (int)en_digits($this->post('year'));
        $desc  = $this->post('description') ?: null;

        $errors = [];
        if ($title === '') { $errors['title'] = 'عنوان دوره را وارد کنید.'; }
        if ($year < 1300 || $year > 1500) { $errors['year'] = 'سال دوره (شمسی) نامعتبر است.'; }
        if ($year >= 1300 && $year <= 1500 && Period::yearExists($year)) { $errors['year'] = 'دوره‌ای با این سال از قبل وجود دارد.'; }

        if ($errors) {
            keep_errors($errors);
            $this->rememberOld($_POST);
            flash('danger', reset($errors));
            $this->redirect('periods/index');
        }

        $id = Period::create($title, $year, 'active', $desc);
        ActivityLog::add('period_create', "ایجاد دوره «{$title}» ({$year})");
        flash('success', 'دوره «' . $title . '» ایجاد شد.');
        $this->redirect('periods/index');
    }

    /** ویرایش دوره */
    public function update(): void
    {
        if (!$this->isPost()) { $this->redirect('periods/index'); }
        $this->checkCsrf();
        $id = $this->getInt('id');

        $period = Period::find($id);
        if (!$period) { flash('danger', 'دوره یافت نشد.'); $this->redirect('periods/index'); }

        $title = $this->post('title');
        $year  = (int)en_digits($this->post('year'));
        $desc  = $this->post('description') ?: null;

        $errors = [];
        if ($title === '') { $errors['title'] = 'عنوان دوره را وارد کنید.'; }
        if ($year < 1300 || $year > 1500) { $errors['year'] = 'سال دوره (شمسی) نامعتبر است.'; }
        if ($year >= 1300 && $year <= 1500 && Period::yearExists($year, $id)) { $errors['year'] = 'دوره دیگری با این سال وجود دارد.'; }

        if ($errors) {
            flash('danger', reset($errors));
            $this->redirect('periods/index');
        }

        Period::update($id, $title, $year, $desc);
        ActivityLog::add('period_update', "ویرایش دوره «{$title}»");
        flash('success', 'دوره با موفقیت به‌روزرسانی شد.');
        $this->redirect('periods/index');
    }

    /** آرشیو / فعال‌سازی دوره */
    public function archive(): void
    {
        if (!$this->isPost()) { $this->redirect('periods/index'); }
        $this->checkCsrf();
        $id = $this->getInt('id');
        $period = Period::find($id);
        if (!$period) { flash('danger', 'دوره یافت نشد.'); $this->redirect('periods/index'); }

        $newStatus = $period['status'] === 'active' ? 'archived' : 'active';
        Period::setStatus($id, $newStatus);
        ActivityLog::add('period_' . $newStatus, "تغییر وضعیت دوره «{$period['title']}» به " . ($newStatus === 'active' ? 'فعال' : 'آرشیو'));
        flash('success', $newStatus === 'active'
            ? 'دوره از آرشیو خارج و فعال شد.'
            : 'دوره آرشیو شد؛ دانشجویان آن فقط خواندنی می‌مانند.');
        $this->redirect('periods/index');
    }

    /** حذف دوره به همراه تمام دانشجویان آن */
    public function delete(): void
    {
        if (!$this->isPost()) { $this->redirect('periods/index'); }
        $this->checkCsrf();
        $id = $this->getInt('id');
        $period = Period::find($id);
        if (!$period) { flash('danger', 'دوره یافت نشد.'); $this->redirect('periods/index'); }

        $count = (int)Database::val('SELECT COUNT(*) FROM students WHERE period_id = ?', [$id]);
        Period::delete($id);
        ActivityLog::add('period_delete', "حذف دوره «{$period['title']}» به همراه {$count} دانشجو");
        flash('success', 'دوره «' . e($period['title']) . '» به همراه ' . fa_num($count) . ' دانشجو حذف شد.');
        $this->redirect('periods/index');
    }
}
