<?php
declare(strict_types=1);

/** Aliran kunci = kunci awal + plainteks. */
final class AutoKeyVigenereCipher implements CipherInterface
{
    public function process(string $data, array $key, bool $decrypt): array
    {
        $text   = Alphabet::requireText($data);
        $k      = Alphabet::requireKey($key['key'] ?? '');
        $stream = $k;
        $out    = '';

        for ($i = 0, $n = strlen($text); $i < $n; $i++) {
            $shift = Alphabet::toNum($stream[$i]);
            $ch    = Alphabet::toChar(Alphabet::toNum($text[$i]) + ($decrypt ? -$shift : $shift));
            $out  .= $ch;
            // Yang disambungkan ke aliran kunci selalu PLAINTEKS.
            $stream .= $decrypt ? $ch : $text[$i];
        }

        $used = substr($stream, 0, strlen($text));
        return [
            'output'  => $out,
            'input'   => $text,
            'keyInfo' => "Kunci awal: $k",
            'extra'   => ['Aliran kunci' => $used],
        ];
    }
}
