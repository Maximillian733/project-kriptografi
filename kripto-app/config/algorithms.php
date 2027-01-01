<?php
// Daftar algoritma: judul, kelas, teori, dan contoh.
return [
    'vigenere' => [
        'name' => 'Vigenere Cipher', 'icon' => 'V', 'class' => VigenereCipher::class,
        'tag' => '26 huruf', 'formula' => 'C = (P + K) mod 26  |  P = (C - K) mod 26',
        'theory' => 'Cipher substitusi polialfabetik. Setiap huruf plainteks digeser sejauh nilai huruf kunci (A=0 ... Z=25). Kunci diulang sampai sepanjang pesan.',
        'steps' => ['Buang karakter non-alfabet.', 'Ulangi kunci sepanjang teks.', 'Jumlahkan (enkripsi) atau kurangkan (dekripsi) mod 26.'],
    ],
    'autokey' => [
        'name' => 'Auto-Key Vigenere', 'icon' => 'A', 'class' => AutoKeyVigenereCipher::class,
        'tag' => '26 huruf', 'formula' => 'Aliran kunci = KUNCI + PLAINTEKS',
        'theory' => 'Varian Vigenere yang tidak mengulang kunci. Setelah kunci awal habis, plainteks itu sendiri menjadi kunci sehingga periode kunci hilang.',
        'steps' => ['Buang karakter non-alfabet.', 'Enkripsi: sambung kunci dengan plainteks.', 'Dekripsi: tiap huruf hasil dekripsi langsung disambung ke aliran kunci.'],
    ],
    'extended' => [
        'name' => 'Extended Vigenere', 'icon' => 'E', 'class' => ExtendedVigenereCipher::class,
        'tag' => '256 byte', 'formula' => 'C = (P + K) mod 256  |  P = (C - K) mod 256',
        'theory' => 'Vigenere yang bekerja pada seluruh nilai byte 0-255, sehingga file apa pun (gambar, PDF, ZIP) dapat dienkripsi dan dikembalikan utuh.',
        'steps' => ['Baca data sebagai deretan byte tanpa membuang apa pun.', 'Ulangi byte kunci sepanjang data.', 'Jumlahkan atau kurangkan mod 256.'],
    ],
    'playfair' => [
        'name' => 'Playfair Cipher', 'icon' => 'P', 'class' => PlayfairCipher::class,
        'tag' => 'Digraf 5x5', 'formula' => 'Sebaris: geser kanan | Sekolom: geser bawah | Persegi: tukar kolom',
        'theory' => 'Mengenkripsi pasangan huruf (bigram) memakai matriks 5x5 dari kunci. I dan J digabung. Dekripsi membalik arah geser. Huruf X sisipan tetap ada pada hasil dekripsi.',
        'steps' => ['Susun matriks: huruf unik kunci lalu sisa alfabet.', 'Bentuk bigram; huruf kembar disisipi X (Q jika hurufnya X).', 'Terapkan aturan baris, kolom, atau persegi.'],
    ],
    'affine' => [
        'name' => 'Affine Cipher', 'icon' => 'F', 'class' => AffineCipher::class,
        'tag' => 'Kunci (a, b)', 'formula' => 'C = (aP + b) mod 26  |  P = a⁻¹(C - b) mod 26',
        'theory' => 'Substitusi monoalfabetik dengan fungsi linear. Nilai a harus koprima dengan 26 agar memiliki invers sehingga pesan dapat didekripsi.',
        'steps' => ['Validasi gcd(a, 26) = 1.', 'Enkripsi: kalikan dengan a lalu tambah b.', 'Dekripsi: kurangi b lalu kalikan invers a.'],
    ],
    'hill' => [
        'name' => 'Hill Cipher', 'icon' => 'H', 'class' => HillCipher::class,
        'tag' => 'Matriks n×n', 'formula' => 'C = K·P mod 26  |  P = K⁻¹·C mod 26',
        'theory' => 'Cipher blok berbasis aljabar linear. Teks dipecah menjadi vektor kolom berukuran n lalu dikalikan matriks kunci. Syaratnya gcd(det K, 26) = 1.',
        'steps' => ['Susun matriks kunci n×n dan cek determinan.', 'Pecah teks menjadi blok n huruf (padding X).', 'Kalikan tiap blok dengan K (atau K⁻¹) mod 26.'],
    ],
];
