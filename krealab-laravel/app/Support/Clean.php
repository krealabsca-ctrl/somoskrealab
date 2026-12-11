<?php

namespace App\Support;

/** Limpieza de texto que viene de formularios públicos. */
class Clean
{
    /** Una sola línea: sin saltos ni caracteres de control (evita inyección de cabeceras). */
    public static function line(mixed $value, int $max): string
    {
        $v = (string) ($value ?? '');
        $v = preg_replace('/[\x00-\x1F\x7F\x{200B}-\x{200F}\x{2028}\x{2029}]/u', ' ', $v) ?? '';
        $v = preg_replace('/\s+/u', ' ', $v) ?? '';

        return mb_substr(trim($v), 0, $max);
    }

    /** Texto multilínea: conserva saltos de línea, quita el resto de caracteres de control. */
    public static function text(mixed $value, int $max): string
    {
        $v = str_replace(["\r\n", "\r"], "\n", (string) ($value ?? ''));
        $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
        $v = preg_replace("/\n{3,}/", "\n\n", $v) ?? '';

        return mb_substr(trim($v), 0, $max);
    }
}
