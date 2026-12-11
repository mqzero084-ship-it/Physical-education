<?php
declare(strict_types=1);

class Period
{
    public static function all(): array
    {
        return Database::all(
            'SELECT p.*, COUNT(s.id) AS student_count
             FROM periods p
             LEFT JOIN students s ON s.period_id = p.id
             GROUP BY p.id
             ORDER BY p.year DESC'
        );
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM periods WHERE id = ?', [$id]);
    }

    public static function active(): ?array
    {
        return Database::one("SELECT * FROM periods WHERE status = 'active' ORDER BY year DESC LIMIT 1");
    }

    public static function yearExists(int $year, int $exceptId = 0): bool
    {
        return (bool)Database::val(
            'SELECT COUNT(*) FROM periods WHERE year = ? AND id != ?',
            [$year, $exceptId]
        );
    }

    public static function create(string $title, int $year, string $status, ?string $desc): int
    {
        Database::q(
            'INSERT INTO periods (title, year, status, description) VALUES (?, ?, ?, ?)',
            [$title, $year, $status, $desc]
        );
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, string $title, int $year, ?string $desc): bool
    {
        return Database::q(
            'UPDATE periods SET title = ?, year = ?, description = ? WHERE id = ?',
            [$title, $year, $desc, $id]
        )->rowCount() >= 0;
    }

    public static function setStatus(int $id, string $status): bool
    {
        return Database::q('UPDATE periods SET status = ? WHERE id = ?', [$status, $id])->rowCount() >= 0;
    }

    /** حذف دوره به همراه تمام دانشجویان و اطلاعات وابسته (Cascade) */
    public static function delete(int $id): bool
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            // رکوردهای ثانویه/تکمیلی با FK Cascade حذف می‌شوند؛ برای اطمینان صریح حذف می‌کنیم
            Database::q('DELETE FROM supplement_records WHERE student_id IN (SELECT id FROM students WHERE period_id = ?)', [$id]);
            Database::q('DELETE FROM physical_records WHERE student_id IN (SELECT id FROM students WHERE period_id = ?)', [$id]);
            Database::q('DELETE FROM students WHERE period_id = ?', [$id]);
            Database::q('DELETE FROM periods WHERE id = ?', [$id]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
