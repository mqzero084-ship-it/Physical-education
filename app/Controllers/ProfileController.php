<?php
/**
 * کنترلر پروفایل مدیر — نمایش و ویرایش اطلاعات + تغییر رمز
 */
declare(strict_types=1);

class ProfileController extends Controller
{
    public function index(): void
    {
        $this->render('profile/index', ['me' => Admin::find((int)$_SESSION['admin_id'])]);
    }

    /** ویرایش اطلاعات */
    public function update(): void
    {
        if (!$this->isPost()) { $this->redirect('profile/index'); }
        $this->checkCsrf();

        $fullName = $this->post('full_name');
        $username = $this->post('username');
        $email    = $this->post('email') ?: null;
        $id       = (int)$_SESSION['admin_id'];

        $errors = [];
        if ($fullName === '') { $errors['full_name'] = 'نام و نام خانوادگی را وارد کنید.'; }
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) { $errors['username'] = 'نام کاربری باید ۳ تا ۵۰ کاراکتر لاتین باشد.'; }
        if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors['email'] = 'ایمیل معتبر نیست.'; }
        $existing = Admin::findByUsername($username);
        if ($existing && (int)$existing['id'] !== $id) { $errors['username'] = 'این نام کاربری قبلاً استفاده شده است.'; }

        if ($errors) {
            keep_errors($errors);
            $this->rememberOld($_POST);
            flash('danger', reset($errors));
            $this->redirect('profile/index');
        }

        Admin::updateProfile($id, $fullName, $username, $email);
        $_SESSION['admin'] = [
            'id' => $id, 'username' => $username, 'full_name' => $fullName, 'email' => $email,
        ];
        ActivityLog::add('profile_update', 'به‌روزرسانی پروفایل مدیر');
        flash('success', 'پروفایل با موفقیت به‌روزرسانی شد.');
        $this->redirect('profile/index');
    }

    /** تغییر رمز عبور */
    public function password(): void
    {
        if (!$this->isPost()) { $this->redirect('profile/index'); }
        $this->checkCsrf();

        $me   = Admin::find((int)$_SESSION['admin_id']);
        $cur  = $this->post('current_password');
        $new  = $this->post('new_password');
        $new2 = $this->post('new_password2');

        $errors = [];
        if (!password_verify($cur, $me['password_hash'])) { $errors['current_password'] = 'رمز عبور فعلی نادرست است.'; }
        if (strlen($new) < 6) { $errors['new_password'] = 'رمز جدید باید حداقل ۶ کاراکتر باشد.'; }
        if ($new !== $new2)   { $errors['new_password2'] = 'تکرار رمز جدید مطابقت ندارد.'; }

        if ($errors) {
            keep_errors($errors);
            flash('danger', reset($errors));
            $this->redirect('profile/index');
        }

        Admin::updatePassword((int)$me['id'], password_hash($new, PASSWORD_DEFAULT));
        ActivityLog::add('password_change', 'تغییر رمز عبور توسط مدیر');
        flash('success', 'رمز عبور با موفقیت تغییر کرد.');
        $this->redirect('profile/index');
    }
}
