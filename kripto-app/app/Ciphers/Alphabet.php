<?php
declare(strict_types=1);

/** Fungsi bantu untuk cipher 26 huruf. */
final class Alphabet
{
    /** Buang semua selain A-Z, jadikan huruf besar. */
    public static function clean(string $text): string
    {
        return strtoupper((string) preg_replace('/[^A-Za-z]/', '', $text));
    }

    public static function toNum(string $ch): int
    {
        return ord($ch) - 65;
    }

    public static function toChar(int $n): string
    {
        return chr(self::mod($n, 26) + 65);
    }

    /** Modulo yang selalu positif. */
    public static function mod(int $a, int $m): int
    {
        return (($a % $m) + $m) % $m;
    }

    public static function gcd(int $a, int $b): int
    {
        $a = abs($a);
        $b = abs($b);
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return $a;
    }

    /** Invers modulo dengan Extended Euclidean. */
    public static function modInverse(int $a, int $m): int
    {
        [$r0, $r1, $t0, $t1] = [$m, self::mod($a, $m), 0, 1];
        while ($r1 !== 0) {
            $q = intdiv($r0, $r1);
            [$r0, $r1] = [$r1, $r0 - $q * $r1];
            [$t0, $t1] = [$t1, $t0 - $q * $t1];
        }
        if ($r0 !== 1) {
            throw new InvalidArgumentException("$a tidak memiliki invers modulo $m.");
        }
        return self::mod($t0, $m);
    }

    /** Pastikan masukan memiliki minimal satu huruf. */
    public static function requireText(string $data): string
    {
        $clean = self::clean($data);
        if ($clean === '') {
            throw new InvalidArgumentException('Masukan tidak mengandung huruf A-Z sama sekali.');
        }
        return $clean;
    }

    public static function requireKey(string $key): string
    {
        $clean = self::clean($key);
        if ($clean === '') {
            throw new InvalidArgumentException('Kunci harus mengandung minimal satu huruf A-Z.');
        }
        return $clean;
    }
}
