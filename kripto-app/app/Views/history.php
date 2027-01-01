<section class="card">
    <h2>Log Enkripsi / Dekripsi</h2>
    <?php if (!$history): ?>
        <p class="hint">Belum ada riwayat. Jalankan salah satu algoritma terlebih dahulu.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="log">
                <thead><tr><th>No</th><th>Algoritma</th><th>Mode</th><th>Kunci</th><th>Input</th><th>Output</th><th>Waktu/Tanggal</th></tr></thead>
                <tbody>
                <?php foreach ($history as $i => $h): ?>
                    <tr style="--i:<?= min($i, 15) ?>">
                        <td><?= $i + 1 ?></td>
                        <td><?= View::e($h['algo']) ?></td>
                        <td><span class="tag"><?= $h['mode'] ?></span></td>
                        <td class="mono"><?= View::e($h['key']) ?></td>
                        <td class="mono"><?= View::e($h['input']) ?></td>
                        <td class="mono"><?= View::e($h['output']) ?></td>
                        <td><?= $h['time'] ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <form method="post" action="index.php?page=history" class="actions">
            <input type="hidden" name="csrf" value="<?= $csrf ?>">
            <button class="btn ghost" name="action" value="clear_history">🗑 Hapus Riwayat</button>
        </form>
    <?php endif ?>
</section>
