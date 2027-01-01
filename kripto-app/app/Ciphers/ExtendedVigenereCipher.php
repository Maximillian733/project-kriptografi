<?php
declare(strict_types=1);

/** Vigenere pada byte 0-255. Tidak ada byte yang dibuang. */
final class ExtendedVigenereCipher implements CipherInterface
{
    public function process(string $data, array $key, bool $decrypt): array
    {
        $k = (string) ($key['key'] ?? '');
        if ($k === '') {
            throw new InvalidArgumentException('Kunci tidak boleh kosong.');
        }
        if ($data === '') {
            throw new InvalidArgumentException('Masukan kosong.');
        }

        $klen = strlen($k);
        $out  = $data; // ukuran sama, ditimpa per byte (hemat memori)
        for ($i = 0, $n = strlen($data); $i < $n; $i++) {
            $shift   = ord($k[$i % $klen]);
            $out[$i] = chr((ord($data[$i]) + ($decrypt ? 256 - $shift : $shift)) % 256);
        }

        return ['output' => $out, 'input' => $data, 'keyInfo' => "Kunci: $k ($klen byte)", 'extra' => []];
    }
}
