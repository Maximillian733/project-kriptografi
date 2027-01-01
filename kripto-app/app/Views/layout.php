<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::e($title) ?> · CryptoLab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="bg" aria-hidden="true">
    <div class="grid"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
</div>

<div class="shell">
    <aside class="sidebar">
        <div class="side-inner">
        <a class="brand" href="index.php"><span class="brand-mark">&gt;_</span><span>Crypto<b>Lab</b></span></a>
        <nav>
            <a href="index.php" class="<?= $page === 'home' ? 'active' : '' ?>"><i>⌂</i>Beranda</a>
            <p class="nav-label">Algoritma</p>
            <?php foreach ($algorithms as $s => $a): ?>
                <a href="index.php?page=<?= $s ?>" class="<?= $page === $s ? 'active' : '' ?>"><i><?= $a['icon'] ?></i><?= View::e($a['name']) ?></a>
            <?php endforeach ?>
            <p class="nav-label">Lainnya</p>
            <a href="index.php?page=history" class="<?= $page === 'history' ? 'active' : '' ?>"><i>≡</i>Riwayat</a>
            <a href="index.php?page=about" class="<?= $page === 'about' ? 'active' : '' ?>"><i>?</i>Tentang</a>
        </nav>
        </div>
    </aside>

    <main class="page">
        <header class="topbar">
            <div>
                <p class="eyebrow">Project Akhir Kriptografi</p>
                <h1><?= View::e($title) ?></h1>
            </div>
            <span class="badge pulse">SESSION AKTIF</span>
        </header>
        <?php if ($flash): ?>
            <div class="alert" role="alert"><b>ERROR</b> <?= View::e($flash) ?></div>
        <?php endif ?>
        <?= $content ?>
    </main>
</div>
</body>
</html>
