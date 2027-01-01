<?php
declare(strict_types=1);

/**
 * Hill Cipher n x n.  C = K . P mod 26 (P vektor kolom),  P = K^-1 . C mod 26.
 */
final class HillCipher implements CipherInterface
{
    private const MAX_N = 10;

    /**
     * Kunci berupa angka ("3 3 2 5", baris demi baris)
     * atau huruf ("GYBNQKURP", A=0). Banyaknya elemen harus n x n.
     * @return int[][]
     */
    public function parseKey(string $raw): array
    {
        $raw = trim($raw);
        if (preg_match('/^[A-Za-z\s]+$/', $raw)) {
            $values = array_map([Alphabet::class, 'toNum'], str_split(Alphabet::clean($raw)));
        } elseif (preg_match('/^[\d\s,;\-\[\]]+$/', $raw)) {
            preg_match_all('/-?\d+/', $raw, $m);
            $values = array_map(fn($v) => Alphabet::mod((int) $v, 26), $m[0]);
        } else {
            throw new InvalidArgumentException('Kunci Hill harus berupa angka saja atau huruf saja.');
        }

        $count = count($values);
        $n = (int) round(sqrt($count));
        if ($n < 2 || $n * $n !== $count) {
            throw new InvalidArgumentException("Jumlah elemen kunci = $count. Harus kuadrat sempurna (4, 9, 16, ...).");
        }
        if ($n > self::MAX_N) {
            throw new InvalidArgumentException('Ukuran matriks maksimum ' . self::MAX_N . ' x ' . self::MAX_N . '.');
        }
        return array_chunk($values, $n);
    }

    /**
     * Reduksi ke segitiga atas dengan langkah Euclid (aman untuk modulus
     * komposit seperti 26). Mengubah $m, mengembalikan tanda determinan.
     */
    private function triangulate(array &$m, int $n): int
    {
        $sign = 1;
        for ($col = 0; $col < $n; $col++) {
            for ($row = $col + 1; $row < $n; $row++) {
                while ($m[$row][$col] !== 0) {
                    $q = intdiv($m[$col][$col], $m[$row][$col]);
                    foreach ($m[$col] as $j => $v) {
                        $m[$col][$j] = Alphabet::mod($v - $q * $m[$row][$j], 26);
                    }
                    [$m[$col], $m[$row]] = [$m[$row], $m[$col]];
                    $sign = -$sign;
                }
            }
        }
        return $sign;
    }

    public function determinant(array $k): int
    {
        $n = count($k);
        $det = $this->triangulate($k, $n);
        for ($i = 0; $i < $n; $i++) {
            $det = Alphabet::mod($det * $k[$i][$i], 26);
        }
        return $det;
    }

    /** Invers matriks mod 26 (Gauss-Jordan pada [K | I]). */
    public function inverse(array $k): array
    {
        $n = count($k);
        foreach ($k as $i => $row) {
            for ($j = 0; $j < $n; $j++) {
                $k[$i][$n + $j] = $i === $j ? 1 : 0;
            }
        }
        $this->triangulate($k, $n);

        for ($col = $n - 1; $col >= 0; $col--) {
            // det koprima dengan 26, sehingga setiap diagonal punya invers.
            $inv = Alphabet::modInverse($k[$col][$col], 26);
            foreach ($k[$col] as $j => $v) {
                $k[$col][$j] = Alphabet::mod($v * $inv, 26);
            }
            for ($row = 0; $row < $col; $row++) {
                $f = $k[$row][$col];
                foreach ($k[$row] as $j => $v) {
                    $k[$row][$j] = Alphabet::mod($v - $f * $k[$col][$j], 26);
                }
            }
        }
        return array_map(fn($row) => array_slice($row, $n), $k);
    }

    public function process(string $data, array $key, bool $decrypt): array
    {
        $k    = $this->parseKey((string) ($key['key'] ?? ''));
        $n    = count($k);
        $det  = $this->determinant($k);
        $gcd  = Alphabet::gcd($det, 26);
        if ($gcd !== 1) {
            throw new InvalidArgumentException(
                "Matriks tidak dapat dipakai: det mod 26 = $det, gcd($det, 26) = $gcd (harus 1)."
            );
        }
        $inv  = $this->inverse($k);
        $text = Alphabet::requireText($data);

        if (strlen($text) % $n !== 0) {
            if ($decrypt) {
                throw new InvalidArgumentException("Panjang cipherteks harus kelipatan $n.");
            }
            $text .= str_repeat('X', $n - strlen($text) % $n);
        }

        $matrix = $decrypt ? $inv : $k;
        $out = '';
        foreach (str_split($text, $n) as $block) {
            foreach ($matrix as $row) {
                $sum = 0;
                foreach ($row as $j => $v) {
                    $sum += $v * Alphabet::toNum($block[$j]);
                }
                $out .= Alphabet::toChar($sum);
            }
        }

        return [
            'output'  => $out,
            'input'   => $text,
            'keyInfo' => "Matriks {$n}x{$n}, det mod 26 = $det",
            'extra'   => ['matrix' => $k, 'inverse' => $inv],
        ];
    }
}
