<?php
declare(strict_types=1);

/** C = (P + K) mod 26,  P = (C - K) mod 26. Kunci diulang. */
final class VigenereCipher implements CipherInterface
{
    public function process(string $data, array $key, bool $decrypt): array
    {
        $text = Alphabet::requireText($data);
        $k    = Alphabet::requireKey($key['key'] ?? '');
        $klen = strlen($k);
        $out  = '';

        for ($i = 0, $n = strlen($text); $i < $n; $i++) {
            $shift = Alphabet::toNum($k[$i % $klen]);
            $out  .= Alphabet::toChar(Alphabet::toNum($text[$i]) + ($decrypt ? -$shift : $shift));
        }

        return ['output' => $out, 'input' => $text, 'keyInfo' => "Kunci: $k (panjang $klen)", 'extra' => []];
    }
}
