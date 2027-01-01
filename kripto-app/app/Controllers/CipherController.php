<?php
declare(strict_types=1);

/** Memproses form, riwayat, dan unduhan. Pola POST -> Redirect -> GET. */
final class CipherController
{
    private const MAX_FILE = 5 * 1024 * 1024;
    private const MAX_HISTORY = 50;

    public function __construct(private array $algorithms)
    {
    }

    public function handlePost(): never
    {
        // Jika melebihi post_max_size, PHP mengosongkan $_POST.
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $_SESSION['flash'] = 'Ukuran kiriman melebihi post_max_size pada PHP.';
            $this->redirect((string) ($_GET['page'] ?? 'home'));
        }
        if (!hash_equals($_SESSION['csrf'], $this->post('csrf'))) {
            $_SESSION['flash'] = 'Sesi formulir kedaluwarsa, silakan ulangi.';
            $this->redirect('home');
        }

        $action = $this->post('action');
        $slug = $this->post('algo');

        if ($action === 'clear_history') {
            unset($_SESSION['history']);
            $this->redirect('history');
        }
        if (!isset($this->algorithms[$slug])) {
            $this->redirect('home');
        }

        match ($action) {
            'reset' => $this->reset($slug),
            'reuse' => $this->reuse($slug),
            default => $this->process($slug),
        };
        $this->redirect($slug);
    }

    private function process(string $slug): void
    {
        $form = [
            'mode'   => $this->post('mode') === 'decrypt' ? 'decrypt' : 'encrypt',
            'source' => $this->post('source') === 'file' ? 'file' : 'text',
            'format' => $this->post('format') === 'hex' ? 'hex' : 'plain',
            'text'   => $this->post('text'),
            'key'    => $this->post('key'),
            'a'      => $this->post('a'),
            'b'      => $this->post('b'),
        ];
        $_SESSION['form'][$slug] = $form;
        unset($_SESSION['result'][$slug]);

        try {
            $filename = null;
            if ($form['source'] === 'file') {
                [$data, $filename] = $this->readUpload();
            } else {
                $data = $form['text'];
                if ($slug === 'extended' && $form['format'] === 'hex') {
                    $data = $this->decodeHex($data);
                }
            }

            $decrypt = $form['mode'] === 'decrypt';
            $cipher = new $this->algorithms[$slug]['class']();
            $result = $cipher->process($data, $form, $decrypt);

            $result['mode'] = $form['mode'];
            $result['filename'] = $this->outputName($slug, $filename, $decrypt);
            $result['dropped'] = $slug !== 'extended'
                ? strlen($data) - strlen(Alphabet::clean($data)) : 0;
            // Hanya simpan satu hasil terakhir agar session tidak membengkak.
            $_SESSION['result'] = [$slug => $result];
            $this->log($slug, $form, $result, $filename);
        } catch (InvalidArgumentException $e) {
            $_SESSION['flash'] = $e->getMessage();
        }
    }

    /** @return array{0:string,1:string} [isi, nama file] */
    private function readUpload(): array
    {
        $f = $_FILES['file'] ?? null;
        $error = $f['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) {
            throw new InvalidArgumentException('Pilih file terlebih dahulu.');
        }
        if ($error === UPLOAD_ERR_INI_SIZE || ($error === UPLOAD_ERR_OK && $f['size'] > self::MAX_FILE)) {
            throw new InvalidArgumentException('File terlalu besar (maks. 5 MB dan sesuai upload_max_filesize).');
        }
        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
            throw new InvalidArgumentException('Upload gagal, silakan coba lagi.');
        }
        return [(string) file_get_contents($f['tmp_name']), basename((string) $f['name'])];
    }

    private function decodeHex(string $input): string
    {
        // Terima hex polos maupun hex dump (offset dan kolom ASCII dibuang).
        $hex = preg_replace(['/^\s*[0-9a-fA-F]{8}:/m', '/\|.*\|\s*$/m', '/\s+/'], '', $input);
        if ($hex === '' || strlen($hex) % 2 !== 0 || !ctype_xdigit($hex)) {
            throw new InvalidArgumentException('Format hex tidak valid.');
        }
        return (string) hex2bin($hex);
    }

    private function outputName(string $slug, ?string $source, bool $decrypt): string
    {
        if ($slug !== 'extended') {
            return $slug . ($decrypt ? '_plainteks.txt' : '_cipherteks.txt');
        }
        if ($source === null) {
            return $decrypt ? 'plainteks.bin' : 'cipherteks.bin';
        }
        if (!$decrypt) {
            return "$source.enc";
        }
        // foto.png.enc -> foto.png
        return str_ends_with($source, '.enc') ? substr($source, 0, -4) : "dekripsi_$source";
    }

    private function log(string $slug, array $form, array $result, ?string $filename): void
    {
        $short = function (string $s): string {
            if (!View::isText($s)) {
                return 'hex:' . bin2hex(substr($s, 0, 20)) . (strlen($s) > 20 ? '...' : '');
            }
            return mb_strlen($s) > 40 ? mb_substr($s, 0, 40) . '...' : $s;
        };
        $key = $slug === 'affine' ? "a={$form['a']}, b={$form['b']}" : $form['key'];

        $_SESSION['history'] ??= [];
        array_unshift($_SESSION['history'], [
            'algo'   => $this->algorithms[$slug]['name'],
            'mode'   => $form['mode'] === 'decrypt' ? 'Dekripsi' : 'Enkripsi',
            'key'    => $short($key),
            'input'  => $filename !== null ? "[file] $filename" : $short($result['input']),
            'output' => $short($result['output']),
            'time'   => date('d/m/Y H:i:s'),
        ]);
        $_SESSION['history'] = array_slice($_SESSION['history'], 0, self::MAX_HISTORY);
    }

    private function reset(string $slug): void
    {
        unset($_SESSION['form'][$slug], $_SESSION['result'][$slug]);
    }

    /** Jadikan hasil sebagai masukan dengan mode kebalikannya. */
    private function reuse(string $slug): void
    {
        $result = $_SESSION['result'][$slug] ?? null;
        if ($result === null || !isset($_SESSION['form'][$slug])) {
            return;
        }
        $form = &$_SESSION['form'][$slug];
        $out = $result['output'];
        $asHex = $slug === 'extended' && (!View::isText($out) || str_contains($out, "\r") || str_contains($out, "\n"));
        if (strlen($out) > 100_000) {
            $_SESSION['flash'] = 'Hasil terlalu besar untuk kotak teks. Unduh lalu upload kembali.';
            return;
        }
        $form['mode'] = $result['mode'] === 'encrypt' ? 'decrypt' : 'encrypt';
        $form['source'] = 'text';
        $form['format'] = $asHex ? 'hex' : 'plain';
        $form['text'] = $asHex ? implode(' ', str_split(bin2hex($out), 2)) : $out;
        unset($_SESSION['result'][$slug]);
    }

    public function download(string $slug): never
    {
        $result = $_SESSION['result'][$slug] ?? null;
        if ($result === null) {
            $this->redirect('home');
        }
        $name = preg_replace('/[^\w.\- ]/u', '_', $result['filename']) ?: 'hasil.bin';
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . strlen($result['output']));
        header('X-Content-Type-Options: nosniff');
        echo $result['output'];
        exit;
    }

    private function post(string $name): string
    {
        $v = $_POST[$name] ?? '';
        return is_string($v) ? $v : '';
    }

    private function redirect(string $page): never
    {
        $anchor = isset($_SESSION['result'][$page]) ? '#hasil' : '';
        header('Location: index.php?page=' . urlencode($page) . $anchor, true, 303);
        exit;
    }
}
