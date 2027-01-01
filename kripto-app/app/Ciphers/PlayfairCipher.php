<?php
declare(strict_types=1);

/** Playfair 5x5, I dan J digabung. */
final class PlayfairCipher implements CipherInterface
{
    /** Susun 25 huruf: huruf kunci (tanpa duplikat) lalu sisa alfabet. */
    public function buildSquare(string $key): string
    {
        $source = str_replace('J', 'I', $key) . 'ABCDEFGHIKLMNOPQRSTUVWXYZ';
        return implode('', array_unique(str_split($source)));
    }

    /**
     * Bentuk bigram plainteks. Huruf kembar dipisah 'X' (atau 'Q' bila
     * hurufnya X), sisa satu huruf diberi padding dengan aturan yang sama.
     * @return string[]
     */
    private function prepare(string $text): array
    {
        $pairs = [];
        $i = 0;
        $n = strlen($text);
        while ($i < $n) {
            $a = $text[$i];
            $filler = $a === 'X' ? 'Q' : 'X';
            if ($i + 1 >= $n || $text[$i + 1] === $a) {
                $pairs[] = $a . $filler;
                $i += 1;
            } else {
                $pairs[] = $a . $text[$i + 1];
                $i += 2;
            }
        }
        return $pairs;
    }

    public function process(string $data, array $key, bool $decrypt): array
    {
        $text = str_replace('J', 'I', Alphabet::requireText($data));
        $k    = Alphabet::requireKey($key['key'] ?? '');
        $sq   = $this->buildSquare($k);

        if ($decrypt) {
            if (strlen($text) % 2 !== 0) {
                throw new InvalidArgumentException('Cipherteks Playfair harus berjumlah genap.');
            }
            $pairs = str_split($text, 2);
            foreach ($pairs as $p) {
                if ($p[0] === $p[1]) {
                    throw new InvalidArgumentException("Cipherteks tidak valid: bigram kembar '$p'.");
                }
            }
        } else {
            $pairs = $this->prepare($text);
        }

        $step = $decrypt ? 4 : 1; // +4 sama dengan -1 (mod 5)
        $outPairs = [];
        foreach ($pairs as $p) {
            $x = strpos($sq, $p[0]);
            $y = strpos($sq, $p[1]);
            [$r1, $c1, $r2, $c2] = [intdiv($x, 5), $x % 5, intdiv($y, 5), $y % 5];

            if ($r1 === $r2) {          // sebaris: geser kolom
                $c1 = ($c1 + $step) % 5;
                $c2 = ($c2 + $step) % 5;
            } elseif ($c1 === $c2) {    // sekolom: geser baris
                $r1 = ($r1 + $step) % 5;
                $r2 = ($r2 + $step) % 5;
            } else {                    // persegi: tukar kolom
                [$c1, $c2] = [$c2, $c1];
            }
            $outPairs[] = $sq[$r1 * 5 + $c1] . $sq[$r2 * 5 + $c2];
        }

        return [
            'output'  => implode('', $outPairs),
            'input'   => $text,
            'keyInfo' => "Kunci: $k",
            'extra'   => [
                'square'        => $sq,
                'Bigram masukan' => implode(' ', $pairs),
                'Bigram keluaran' => implode(' ', $outPairs),
            ],
        ];
    }
}
