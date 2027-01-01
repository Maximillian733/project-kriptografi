<?php
$dec = $result['mode'] === 'decrypt';
$inLabel  = $dec ? 'Ciphertext (input)' : 'Plaintext (input)';
$outLabel = $dec ? 'Plaintext (output)' : 'Ciphertext (output)';
$extra = $result['extra'];
$unit = $slug === 'extended' ? 'byte' : 'karakter';

$matrixTable = function (array $m, string $caption): void { ?>
    <figure>
        <figcaption><?= View::e($caption) ?></figcaption>
        <table class="matrix">
            <?php $i = 0; foreach ($m as $row): ?>
                <tr><?php foreach ($row as $v): ?><td style="--i:<?= $i++ ?>"><?= View::e((string) $v) ?></td><?php endforeach ?></tr>
            <?php endforeach ?>
        </table>
    </figure>
<?php };
?>
<section class="card result" id="hasil">
    <div class="result-head">
        <h2>Hasil <?= $dec ? 'Dekripsi' : 'Enkripsi' ?></h2>
        <span class="badge pulse">BERHASIL</span>
    </div>

    <p class="keyinfo"><?= View::e($result['keyInfo']) ?></p>
    <?php if ($result['dropped'] > 0): ?>
        <p class="hint"><?= (int) $result['dropped'] ?> karakter non-alfabet dibuang dari masukan.</p>
    <?php endif ?>

    <h3><?= $inLabel ?> · <?= strlen($result['input']) ?> <?= $unit ?></h3>
    <pre class="output in"><?= View::preview($result['input']) ?></pre>

    <h3><?= $outLabel ?> · <?= strlen($result['output']) ?> <?= $unit ?></h3>
    <?php if ($slug === 'extended'): ?>
        <?php if (View::isText($result['output'])): ?><pre class="output"><?= View::preview($result['output']) ?></pre><?php endif ?>
        <pre class="output hex"><?= View::e(View::hexDump($result['output'])) ?></pre>
    <?php else: ?>
        <pre class="output"><?= View::preview($result['output']) ?></pre>
    <?php endif ?>

    <div class="matrices">
        <?php
        if (isset($extra['square'])) {
            $matrixTable(array_map('str_split', str_split($extra['square'], 5)), 'Matriks Kunci Playfair 5×5 (I = J)');
        }
        if (isset($extra['matrix'])) {
            $matrixTable($extra['matrix'], 'Matriks Kunci K');
            $matrixTable($extra['inverse'], 'Invers K⁻¹ mod 26');
        }
        ?>
    </div>

    <?php foreach ($extra as $label => $value): if (is_string($value) && $label !== 'square'): ?>
        <h3><?= View::e($label) ?></h3>
        <pre class="output small"><?= View::preview($value) ?></pre>
    <?php endif; endforeach ?>

    <form method="post" action="index.php?page=<?= $slug ?>" class="actions">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        <input type="hidden" name="algo" value="<?= $slug ?>">
        <a class="btn primary" href="index.php?page=download&amp;algo=<?= $slug ?>">⬇ Download <?= $slug === 'extended' ? 'file biner' : '.txt' ?></a>
        <button class="btn ghost" name="action" value="reuse">⇄ Pakai hasil sebagai input</button>
    </form>
    <p class="hint">Nama file: <code><?= View::e($result['filename']) ?></code></p>
</section>
