<?php
declare(strict_types=1);

// Autoload sederhana tanpa Composer.
spl_autoload_register(function (string $class): void {
    foreach (['Ciphers', 'Controllers', 'Core'] as $dir) {
        $file = __DIR__ . "/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

date_default_timezone_set('Asia/Jakarta');
