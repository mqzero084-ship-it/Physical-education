<?php
declare(strict_types=1);

class ActivityLog
{
    public static function add(string $action, string $detail = ''): void
    {
        try {
            Database::q(
                'INSERT INTO activity_logs (admin_id, action, detail) VALUES (?, ?, ?)',
                [admin()['id'] ?? null, $action, $detail]
            );
        } catch (Throwable $e) {
            // ثبت log هرگز نباید صفحه را خراب کند
        }
    }

    public static function latest(int $limit = 6): array
    {
        return Database::all(
            'SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT ' . max(1, min(50, $limit))
        );
    }
}
