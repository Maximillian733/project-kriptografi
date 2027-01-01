<?php
declare(strict_types=1);

// Jalankan: php tests/run.php
require __DIR__ . '/../app/bootstrap.php';

$fail = 0;
function check(string $name, bool $ok): void
{
    global $fail;
    $fail += $ok ? 0 : 1;
    echo ($ok ? '[OK]    ' : '[GAGAL] ') . $name . PHP_EOL;
}

/** Uji enkripsi sesuai harapan DAN dekripsi kembali. */
function vector(string $name, CipherInterface $c, string $plain, array $key, string $cipher, string $back): void
{
    $enc = $c->process($plain, $key, false)['output'];
    $dec = $c->process($enc, $key, true)['output'];
    check("$name enkripsi -> $enc", $enc === $cipher);
    check("$name dekripsi -> $dec", $dec === $back);
}

vector('Vigenere', new VigenereCipher, 'ATTACK AT DAWN!', ['key' => 'LEMON'], 'LXFOPVEFRNHR', 'ATTACKATDAWN');
vector('Auto-Key', new AutoKeyVigenereCipher, 'ATTACK AT DAWN', ['key' => 'QUEENLY'], 'QNXEPVYTWTWP', 'ATTACKATDAWN');
vector('Playfair', new PlayfairCipher, 'Hide the gold in the tree stump', ['key' => 'PLAYFAIR EXAMPLE'],
    'BMODZBXDNABEKUDMUIXMMOUVIF', 'HIDETHEGOLDINTHETREXESTUMP');
vector('Affine', new AffineCipher, 'AFFINE CIPHER', ['a' => '5', 'b' => '8'], 'IHHWVCSWFRCP', 'AFFINECIPHER');
vector('Hill 2x2', new HillCipher, 'HELP', ['key' => '3 3 2 5'], 'HIAT', 'HELP');
vector('Hill 3x3', new HillCipher, 'ACT', ['key' => 'GYBNQKURP'], 'POH', 'ACT');

$ext = new ExtendedVigenereCipher;
$enc = $ext->process('Kripto 2026!', ['key' => 'kunci'], false)['output'];
check('Extended enkripsi -> ' . bin2hex($enc), $ext->process($enc, ['key' => 'kunci'], true)['output'] === 'Kripto 2026!');
$bin = random_bytes(100_000);
$key = ['key' => random_bytes(33)];
check('Extended round-trip 100 KB biner acak',
    $ext->process($ext->process($bin, $key, false)['output'], $key, true)['output'] === $bin);

foreach ([['Affine a=13', new AffineCipher, ['a' => '13', 'b' => '1']],
          ['Hill det genap', new HillCipher, ['key' => '2 4 6 8']],
          ['Vigenere kunci tanpa huruf', new VigenereCipher, ['key' => '123']]] as [$name, $c, $k]) {
    try {
        $c->process('TEST', $k, false);
        check("$name ditolak", false);
    } catch (InvalidArgumentException $e) {
        check("$name ditolak", true);
    }
}

// Hill n x n acak: invers harus mengembalikan plainteks.
$hill = new HillCipher;
mt_srand(7);
for ($n = 2; $n <= 10; $n++) {
    do {
        $values = [];
        for ($i = 0; $i < $n * $n; $i++) {
            $values[] = mt_rand(0, 25);
        }
    } while (Alphabet::gcd($hill->determinant(array_chunk($values, $n)), 26) !== 1);
    $key = ['key' => implode(' ', $values)];
    $plain = substr(str_repeat('KRIPTOGRAFIKLASIK', 20), 0, $n * 6);
    $out = $hill->process($hill->process($plain, $key, false)['output'], $key, true)['output'];
    check("Hill {$n}x{$n} acak round-trip", $out === $plain);
}

echo $fail === 0 ? "\nSEMUA UJI LULUS\n" : "\n$fail UJI GAGAL\n";
exit($fail ? 1 : 0);
