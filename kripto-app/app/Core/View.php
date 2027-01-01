<?php
declare(strict_types=1);

final class View
{
    private const DUMP_LIMIT = 2048;   // byte yang ditampilkan pada hex dump
    private const TEXT_LIMIT = 5000;

    public static function render(string $view, array $vars = []): void
    {
        extract($vars);
        ob_start();
        require __DIR__ . "/../Views/$view.php";
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layout.php';
    }

    public static function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Format: 00000000: c9 6d 66 ...  |.mf| */
    public static function hexDump(string $data): string
    {
        $lines = [];
        $len = min(strlen($data), self::DUMP_LIMIT);
        for ($i = 0; $i < $len; $i += 16) {
            $chunk = substr($data, $i, min(16, $len - $i));
            $hex = implode(' ', str_split(bin2hex($chunk), 2));
            $ascii = preg_replace('/[^\x20-\x7e]/', '.', $chunk);
            $lines[] = sprintf('%08x: %-47s  |%s|', $i, $hex, $ascii);
        }
        if (strlen($data) > $len) {
            $lines[] = '... (' . (strlen($data) - $len) . ' byte lagi, unduh file untuk hasil lengkap)';
        }
        return implode("\n", $lines);
    }

    public static function isText(string $data): bool
    {
        return preg_match('//u', $data) === 1
            && preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $data) !== 1;
    }

    /** Teks ditampilkan apa adanya; data biner diganti titik. */
    public static function preview(string $data): string
    {
        if (!self::isText($data)) {
            $data = preg_replace('/[^\x20-\x7e\n]/', '.', substr($data, 0, self::DUMP_LIMIT));
        }
        if (strlen($data) > self::TEXT_LIMIT) {
            $data = substr($data, 0, self::TEXT_LIMIT) . ' ... (dipotong)';
        }
        return self::e($data);
    }
}
