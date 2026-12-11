<?php
/**
 * کنترلر احراز هویت — ورود مدیر، خروج، بازیابی رمز عبور
 * (فقط ورود مدیر وجود دارد؛ ثبت‌نام در سامانه امکان‌پذیر نیست)
 */
declare(strict_types=1);

class AuthController extends Controller
{
    /** فرم ورود + پردازش */
    public function login(): void
    {
        if ($this->isPost()) {
            $this->checkCsrf();
            $username = $this->post('username');
            $password = $this->post('password');

            $errors = [];
            if ($username === '') { $errors['username'] = 'نام کاربری را وارد کنید.'; }
            if ($password === '')  { $errors['password'] = 'رمز عبور را وارد کنید.'; }

            $admin = null;
            if (!$errors) {
                $admin = Admin::findByUsername($username);
                if (!$admin || !password_verify($password, $admin['password_hash'])) {
                    $errors['password'] = 'نام کاربری یا رمز عبور نادرست است.';
                    ActivityLog::add('login_failed', 'تلاش ناموفق ورود با نام کاربری: ' . $username);
                }
            }

            if ($errors) {
                keep_errors($errors);
                $this->rememberOld(['username' => $username]);
                $this->back();
            }

            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin'] = [
                'id'        => (int)$admin['id'],
                'username'  => $admin['username'],
                'full_name' => $admin['full_name'],
                'email'     => $admin['email'],
            ];
            Admin::touchLogin((int)$admin['id']);
            ActivityLog::add('login', 'ورود موفق مدیر: ' . $admin['full_name']);
            flash('success', 'خوش آمدید، ' . $admin['full_name'] . '!');
            $this->redirect('dashboard/index');
        }

        $this->render('auth/login', [], 'auth');
    }

    /** خروج */
    public function logout(): void
    {
        ActivityLog::add('logout', 'خروج مدیر: ' . (admin()['full_name'] ?? ''));
        session_unset();
        session_destroy();
        session_name(config('app.session', 'PE_SESS'));
        session_start();
        flash('info', 'با موفقیت از سامانه خارج شدید.');
        redirect('auth/login');
    }

    /**
     * بازیابی رمز عبور (کاملاً آفلاین — بدون ایمیل)
     * مرحله ۱: نام کاربری  →  مرحله ۲: تأیید هویت (ایمیل ثبت‌شده)  →  مرحله ۳: رمز جدید
     */
    public function forgot(): void
    {
        $step = 1;
        $admin = null;

        // مرحله ۲ — بررسی نام کاربری
        if ($this->isPost() && $this->post('step') === 'username') {
            $this->checkCsrf();
            $username = $this->post('username');
            $admin = Admin::findByUsername($username);
            if (!$admin) {
                flash('danger', 'کاربری با این نام کاربری یافت نشد.');
                $this->rememberOld(['username' => $username]);
                $this->back();
            }
            $_SESSION['_reset_id'] = (int)$admin['id'];
            $step = 2;
        }

        // مرحله ۳ — تأیید ایمیل ثبت‌شده
        if ($this->isPost() && $this->post('step') === 'verify') {
            $this->checkCsrf();
            $id = (int)($_SESSION['_reset_id'] ?? 0);
            $admin = Admin::find($id);
            $email = trim((string)$this->post('email'));
            if (!$admin) {
                flash('danger', 'درخواست نامعتبر است. دوباره تلاش کنید.');
                redirect('auth/forgot');
            }
            if ($email === '' || strcasecmp($email, (string)$admin['email']) !== 0) {
                flash('danger', 'ایمیل واردشده با ایمیل ثبت‌شده این حساب مطابقت ندارد.');
                $step = 2;
            } else {
                $step = 3;
            }
        }

        // مرحله ۴ — ثبت رمز جدید
        if ($this->isPost() && $this->post('step') === 'reset') {
            $this->checkCsrf();
            $id = (int)($_SESSION['_reset_id'] ?? 0);
            $admin = Admin::find($id);
            $pass1 = $this->post('password');
            $pass2 = $this->post('password2');

            $errors = [];
            if (strlen($pass1) < 6) { $errors['password'] = 'رمز عبور باید حداقل ۶ کاراکتر باشد.'; }
            if ($pass1 !== $pass2)  { $errors['password2'] = 'تکرار رمز عبور مطابقت ندارد.'; }

            if (!$admin || $errors) {
                flash('danger', $errors ? reset($errors) : 'درخواست نامعتبر است.');
                $step = 3;
            } else {
                Admin::updatePassword($id, password_hash($pass1, PASSWORD_DEFAULT));
                unset($_SESSION['_reset_id']);
                ActivityLog::add('password_reset', 'بازیابی رمز عبور برای: ' . $admin['username']);
                flash('success', 'رمز عبور با موفقیت تغییر کرد. اکنون وارد شوید.');
                redirect('auth/login');
            }
        }

        $this->render('auth/forgot', ['step' => $step], 'auth');
    }
}
