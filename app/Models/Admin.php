<?php
declare(strict_types=1);

class Admin
{
    public static function findByUsername(string $username): ?array
    {
        return Database::one('SELECT * FROM admins WHERE username = ?', [$username]);
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM admins WHERE id = ?', [$id]);
    }

    public static function updatePassword(int $id, string $hash): bool
    {
        return Database::q('UPDATE admins SET password_hash = ? WHERE id = ?', [$hash, $id])->rowCount() >= 0;
    }

    public static function updateProfile(int $id, string $fullName, string $username, ?string $email): bool
    {
        return Database::q(
            'UPDATE admins SET full_name = ?, username = ?, email = ? WHERE id = ?',
            [$fullName, $username, $email, $id]
        )->rowCount() >= 0;
    }

    public static function touchLogin(int $id): void
    {
        Database::q('UPDATE admins SET last_login = NOW() WHERE id = ?', [$id]);
    }
}
