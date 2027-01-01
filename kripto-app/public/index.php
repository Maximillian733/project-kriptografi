<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';
$algorithms = require __DIR__ . '/../config/algorithms.php';

session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

$controller = new CipherController($algorithms);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->handlePost();
}

$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'home';
if ($page === 'download') {
    $controller->download(is_string($_GET['algo'] ?? null) ? $_GET['algo'] : '');
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$shared = ['algorithms' => $algorithms, 'page' => $page, 'flash' => $flash, 'csrf' => $_SESSION['csrf']];

if (isset($algorithms[$page])) {
    View::render('cipher', $shared + [
        'title'  => $algorithms[$page]['name'],
        'slug'   => $page,
        'algo'   => $algorithms[$page],
        'form'   => ($_SESSION['form'][$page] ?? []) + [
            'mode' => 'encrypt', 'source' => 'text', 'format' => 'plain',
            'text' => '', 'key' => '', 'a' => '5', 'b' => '8',
        ],
        'result' => $_SESSION['result'][$page] ?? null,
    ]);
} elseif ($page === 'history') {
    View::render('history', $shared + ['title' => 'Riwayat Proses', 'history' => $_SESSION['history'] ?? []]);
} elseif ($page === 'about') {
    View::render('about', $shared + ['title' => 'Tentang']);
} else {
    $shared['page'] = 'home';
    View::render('home', $shared + ['title' => 'Beranda']);
}
