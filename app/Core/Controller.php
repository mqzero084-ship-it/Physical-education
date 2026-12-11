<?php
/**
 * کنترلر پایه — رندر ویو، ریدایرکت، JSON و ابزارهای مشترک
 */
declare(strict_types=1);

class Controller
{
    /** رندر یک ویو داخل لایوت */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $file = BASE_PATH . '/app/Views/' . $view . '.php';
        if (!is_file($file)) { throw new RuntimeException("ویو یافت نشد: $view"); }

        extract($data, EXTR_SKIP);
        ob_start();
        include $file;
        $content = ob_get_clean();

        $layoutFile = BASE_PATH . '/app/Views/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) { throw new RuntimeException("لایوت یافت نشد: $layout"); }
        include $layoutFile;
    }

    /** رندر بدون لایوت (برای خروجی‌ها) */
    protected function renderPlain(string $view, array $data = []): void
    {
        $file = BASE_PATH . '/app/Views/' . $view . '.php';
        if (!is_file($file)) { throw new RuntimeException("ویو یافت نشد: $view"); }
        extract($data, EXTR_SKIP);
        include $file;
    }

    protected function redirect(string $route, array $params = []): void
    {
        redirect($route, $params);
    }

    protected function back(): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? url('dashboard/index');
        header('Location: ' . $ref);
        exit;
    }

    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /** اعتبارسنجی توکن CSRF برای درخواست‌های POST */
    protected function checkCsrf(): void
    {
        $token = $_POST['_token'] ?? '';
        if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
            http_response_code(419);
            exit('نشست شما منقضی شده است. لطفاً دوباره تلاش کنید.');
        }
    }

    /** گرفتن مقدار POST و تطهیر آن */
    protected function post(string $key, string $default = ''): string
    {
        $v = $_POST[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    /** گرفتن پارامتر GET */
    protected function get(string $key, string $default = ''): string
    {
        $v = $_GET[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    /** اعداد صحیح POST */
    protected function postInt(string $key, int $default = 0): int
    {
        $v = en_digits($this->post($key, ''));
        return is_numeric($v) ? (int)$v : $default;
    }

    /** اعداد صحیح GET */
    protected function getInt(string $key, int $default = 0): int
    {
        $v = $_GET[$key] ?? '';
        return is_numeric($v) ? (int)$v : $default;
    }

    /** ذخیره مقادیر فرم برای نمایش مجدد */
    protected function rememberOld(array $data): void
    {
        unset($data['_token']);
        $_SESSION['_old'] = $data;
    }
}
