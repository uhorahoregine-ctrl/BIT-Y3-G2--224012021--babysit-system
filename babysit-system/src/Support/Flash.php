<?php
namespace App\Support;

class Flash
{
    public static function set(string $type, string $msg): void
    {
        $_SESSION['flash_msg'] = ['type' => $type, 'msg' => $msg];
    }

    public static function get(): ?array
    {
        if (empty($_SESSION['flash_msg'])) {
            return null;
        }
        $data = $_SESSION['flash_msg'];
        unset($_SESSION['flash_msg']);
        return $data;
    }

    public static function setOld(array $values): void
    {
        $_SESSION['old_values'] = $values;
    }

    public static function old(string $key, string $default = ''): string
    {
        $val = $_SESSION['old_values'][$key] ?? $default;
        return is_string($val) ? $val : $default;
    }

    public static function clearOld(): void
    {
        unset($_SESSION['old_values']);
    }
}