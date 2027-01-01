<?php
declare(strict_types=1);

/** C = (aP + b) mod 26,  P = a^-1 (C - b) mod 26. */
final class AffineCipher implements CipherInterface
{
    public function process(string $data, array $key, bool $decrypt): array
    {
        $a = filter_var(trim((string) ($key['a'] ?? '')), FILTER_VALIDATE_INT);
        $b = filter_var(trim((string) ($key['b'] ?? '')), FILTER_VALIDATE_INT);
        if ($a === false || $b === false) {
            throw new InvalidArgumentException('Nilai a dan b harus berupa bilangan bulat.');
        }

        $gcd = Alphabet::gcd($a, 26);
        if ($gcd !== 1) {
            throw new InvalidArgumentException(
                "Nilai a = $a tidak koprima dengan 26 (gcd = $gcd). "
                . 'Pilih salah satu: 1, 3, 5, 7, 9, 11, 15, 17, 19, 21, 23, 25.'
            );
        }

        $text = Alphabet::requireText($data);
        $a    = Alphabet::mod($a, 26);
        $b    = Alphabet::mod($b, 26);
        $inv  = Alphabet::modInverse($a, 26);
        $out  = '';

        for ($i = 0, $n = strlen($text); $i < $n; $i++) {
            $x = Alphabet::toNum($text[$i]);
            $out .= Alphabet::toChar($decrypt ? $inv * ($x - $b) : $a * $x + $b);
        }

        return [
            'output'  => $out,
            'input'   => $text,
            'keyInfo' => "a = $a, b = $b (mod 26)",
            'extra'   => ['Invers a (a^-1 mod 26)' => (string) $inv],
        ];
    }
}
