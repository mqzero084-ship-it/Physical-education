<?php
/**
 * کنترلر تنظیمات سامانه
 */
declare(strict_types=1);

class SettingsController extends Controller
{
    public function index(): void
    {
        $this->render('settings/index', ['settings' => Setting::all()]);
    }

    public function save(): void
    {
        if (!$this->isPost()) { $this->redirect('settings/index'); }
        $this->checkCsrf();

        $keys = ['academy_name', 'pe_center', 'default_pe_quota', 'academic_year_note'];
        foreach ($keys as $key) {
            if (isset($_POST[$key])) {
                Setting::set($key, trim((string)$_POST[$key]));
            }
        }
        ActivityLog::add('settings_update', 'به‌روزرسانی تنظیمات سامانه');
        flash('success', 'تنظیمات با موفقیت ذخیره شد.');
        $this->redirect('settings/index');
    }
}
