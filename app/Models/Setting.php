<?php
declare(strict_types=1);

class Setting
{
    private static ?array $cache = null;

    private static function load(): void
    {
        if (self::$cache === null) {
            self::$cache = [];
            try {
                foreach (Database::all('SELECT `key`, `value` FROM settings') as $row) {
                    self::$cache[$row['key']] = (string)$row['value'];
                }
            } catch (Throwable $e) {
                self::$cache = [];
            }
        }
    }

    public static function get(string $key, string $default = ''): string
    {
        self::load();
        return self::$cache[$key] ?? $default;
    }

    public static function all(): array
    {
        self::load();
        return self::$cache;
    }

    public static function set(string $key, string $value): void
    {
        Database::q(
            'INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
            [$key, $value]
        );
        self::load();
        self::$cache[$key] = $value;
    }
}
