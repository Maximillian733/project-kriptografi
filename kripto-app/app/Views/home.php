<section class="card hero">
    <h2>Laboratorium Kriptografi Klasik</h2>
    <p>Enkripsi dan dekripsi teks maupun file dengan enam algoritma yang ditulis dari nol dalam PHP. Semua proses berjalan di server, tanpa JavaScript.</p>
</section>
<div class="cards">
    <?php $i = 0; foreach ($algorithms as $s => $a): ?>
        <a class="card algo-card" href="index.php?page=<?= $s ?>" style="--i:<?= $i++ ?>">
            <span class="algo-icon"><?= $a['icon'] ?></span>
            <h3><?= View::e($a['name']) ?></h3>
            <span class="tag"><?= View::e($a['tag']) ?></span>
            <code><?= View::e($a['formula']) ?></code>
        </a>
    <?php endforeach ?>
</div>
