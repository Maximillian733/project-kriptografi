# CryptoLab: Project Akhir Kriptografi

Aplikasi web enkripsi/dekripsi dengan 6 algoritma klasik. PHP Native (MVC/OOP), HTML5, CSS3, **tanpa JavaScript**, tanpa Composer, tanpa database.

## Cara menjalankan

Butuh PHP 8.1 atau lebih baru dengan ekstensi `mbstring`, serta browser modern.

**A. PHP built-in server (paling mudah).** Buka terminal di folder `kripto-app`:

    php -d upload_max_filesize=6M -d post_max_size=8M -S localhost:8000 -t public

Buka http://localhost:8000

**B. XAMPP.** Salin folder `kripto-app` ke `C:\xampp\htdocs\`, jalankan Apache, buka http://localhost/kripto-app/

**C. Laragon.** Salin folder ke `C:\laragon\www\`, klik Start All, buka http://localhost/kripto-app/

Untuk file di atas 2 MB pada XAMPP/Laragon, naikkan `upload_max_filesize` dan `post_max_size` di `php.ini`.

Uji otomatis algoritma: `php tests/run.php`

## Struktur folder

    kripto-app/
    ├── index.php                  pengalih ke public/ (XAMPP/Laragon)
    ├── README.md
    ├── app/
    │   ├── bootstrap.php          autoload
    │   ├── Ciphers/
    │   │   ├── CipherInterface.php
    │   │   ├── Alphabet.php       fungsi bantu (bersihkan teks, gcd, invers)
    │   │   ├── VigenereCipher.php
    │   │   ├── AutoKeyVigenereCipher.php
    │   │   ├── ExtendedVigenereCipher.php
    │   │   ├── PlayfairCipher.php
    │   │   ├── AffineCipher.php
    │   │   └── HillCipher.php
    │   ├── Controllers/CipherController.php   form, upload, download, riwayat
    │   ├── Core/View.php                      render, hex dump
    │   └── Views/
    │       ├── layout.php  home.php  cipher.php  history.php  about.php
    │       └── partials/result.php
    ├── config/algorithms.php      nama, teori, cara kerja
    ├── public/
    │   ├── index.php              front controller
    │   └── assets/css/style.css   tema dan animasi
    └── tests/run.php

## Kasus uji (untuk screenshot dan laporan)

| No | Algoritma | Input | Key | Ciphertext | Hasil dekripsi |
|----|-----------|-------|-----|------------|----------------|
| 1 | Vigenere | `ATTACK AT DAWN!` | `LEMON` | `LXFOPVEFRNHR` | `ATTACKATDAWN` |
| 2 | Auto-Key | `ATTACK AT DAWN` | `QUEENLY` | `QNXEPVYTWTWP` | `ATTACKATDAWN` |
| 3 | Extended | `Kripto 2026!` | `kunci` | hex `b6 e7 d7 d3 dd da 95 a0 93 9b a1 96` | `Kripto 2026!` |
| 4 | Playfair | `Hide the gold in the tree stump` | `PLAYFAIR EXAMPLE` | `BMODZBXDNABEKUDMUIXMMOUVIF` | `HIDETHEGOLDINTHETREXESTUMP` |
| 5 | Affine | `AFFINE CIPHER` | a=5, b=8 | `IHHWVCSWFRCP` | `AFFINECIPHER` |
| 6a | Hill 2x2 | `HELP` | `3 3 2 5` | `HIAT` | `HELP` |
| 6b | Hill 3x3 | `ACT` | `GYBNQKURP` | `POH` | `ACT` |

Kasus validasi error: Affine a=13, b=1 (ditolak karena gcd = 13). Hill kunci `2 4 6 8` (ditolak karena determinan tidak koprima dengan 26).

**Uji file biner:** pada Extended Vigenere pilih Upload File, unggah sebuah gambar, Enkripsi, lalu unduh `nama.png.enc`. Unggah file `.enc` itu, pilih Dekripsi dengan kunci sama, lalu unduh. Gambar harus terbuka normal.

## Catatan untuk laporan dan presentasi

- **Cipher 26 huruf** membuang angka, spasi, dan tanda baca. Spasi asli tidak dapat dikembalikan.
- **Playfair:** J diubah menjadi I. Huruf kembar dalam bigram disisipi X (Q jika hurufnya X), teks ganjil ditambah X. Sisipan ini tetap ada pada hasil dekripsi, dan itu sifat algoritmanya.
- **Hill:** konvensi vektor kolom, `C = K·P mod 26`, matriks diisi baris demi baris, A=0. Kekurangan blok diisi X. Ukuran 2x2 sampai 10x10. Jika dosen memakai konvensi vektor baris (`C = P·K`), masukkan transpose matriks.
- **Invers matriks Hill** dihitung dengan Gauss-Jordan memakai langkah Euclid, karena 26 bukan bilangan prima sehingga pembagian biasa tidak selalu bisa dipakai.
- **Extended:** bekerja pada byte. Teks non-ASCII (misalnya é) dihitung sebagai beberapa byte UTF-8. Enter dari textarea terkirim sebagai 2 byte (CR LF).
- **Riwayat** disimpan di PHP session (50 entri terakhir) dan hilang saat session berakhir.
- Cipher klasik mudah dipecahkan, jadi aplikasi ini untuk pembelajaran, bukan untuk mengamankan data penting.
