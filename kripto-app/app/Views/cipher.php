<?php
$isExt = $slug === 'extended';
$checked = fn(bool $c): string => $c ? 'checked' : '';
?>
<section class="card">
    <form method="post" action="index.php?page=<?= $slug ?>" enctype="multipart/form-data" class="cipher-form">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        <input type="hidden" name="algo" value="<?= $slug ?>">

        <div class="row">
            <fieldset>
                <legend>Mode Proses</legend>
                <label class="chip"><input type="radio" name="mode" value="encrypt" <?= $checked($form['mode'] === 'encrypt') ?>><span>🔒 Enkripsi</span></label>
                <label class="chip"><input type="radio" name="mode" value="decrypt" <?= $checked($form['mode'] === 'decrypt') ?>><span>🔓 Dekripsi</span></label>
            </fieldset>
            <fieldset>
                <legend>Tipe Input</legend>
                <label class="chip"><input type="radio" name="source" value="text" id="src-text" <?= $checked($form['source'] === 'text') ?>><span>Ketik Teks</span></label>
                <label class="chip"><input type="radio" name="source" value="file" id="src-file" <?= $checked($form['source'] === 'file') ?>><span>Upload File</span></label>
            </fieldset>
        </div>

        <div class="panel-text">
            <label class="field">
                <span>Teks masukan</span>
                <textarea name="text" rows="6" placeholder="Ketik plainteks atau cipherteks di sini...">
<?= View::e($form['text']) ?></textarea>
            </label>
            <?php if ($isExt): ?>
                <fieldset>
                    <legend>Format teks</legend>
                    <label class="chip"><input type="radio" name="format" value="plain" <?= $checked($form['format'] === 'plain') ?>><span>Plain</span></label>
                    <label class="chip"><input type="radio" name="format" value="hex" <?= $checked($form['format'] === 'hex') ?>><span>Hex</span></label>
                </fieldset>
            <?php endif ?>
        </div>

        <div class="panel-file">
            <label class="field">
                <span>File (teks atau biner, maks. 5 MB)</span>
                <input type="file" name="file">
            </label>
            <?php if (!$isExt): ?>
                <p class="hint">Algoritma ini hanya memproses huruf A-Z. File biner tidak dapat dikembalikan utuh; gunakan Extended Vigenere untuk file biner.</p>
            <?php endif ?>
        </div>

        <?php if ($slug === 'affine'): ?>
            <div class="row">
                <label class="field"><span>Kunci a (koprima dengan 26)</span>
                    <input type="number" name="a" value="<?= View::e($form['a']) ?>" required></label>
                <label class="field"><span>Kunci b (pergeseran)</span>
                    <input type="number" name="b" value="<?= View::e($form['b']) ?>" required></label>
            </div>
        <?php elseif ($slug === 'hill'): ?>
            <label class="field"><span>Matriks kunci: angka per baris, atau huruf (contoh GYBNQKURP)</span>
                <textarea name="key" rows="4" class="mono" placeholder="3 3&#10;2 5" required>
<?= View::e($form['key']) ?></textarea></label>
        <?php else: ?>
            <label class="field"><span>Kunci (panjang bebas)</span>
                <input type="text" name="key" value="<?= View::e($form['key']) ?>" placeholder="Masukkan kunci" autocomplete="off" required></label>
        <?php endif ?>

        <div class="actions">
            <button type="submit" name="action" value="process" class="btn primary">▶ Proses</button>
            <button type="submit" name="action" value="reset" class="btn ghost" formnovalidate>⟲ Reset</button>
        </div>
    </form>
</section>

<?php if ($result): require __DIR__ . '/partials/result.php'; endif ?>

<section class="card theory">
    <h2>Teori &amp; Cara Kerja</h2>
    <span class="tag"><?= View::e($algo['tag']) ?></span>
    <p><?= View::e($algo['theory']) ?></p>
    <code class="formula"><?= View::e($algo['formula']) ?></code>
    <ol>
        <?php foreach ($algo['steps'] as $step): ?><li><?= View::e($step) ?></li><?php endforeach ?>
    </ol>
</section>
