<?php
require_once __DIR__ . '/../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_pesanan'] ?? 0);
    try {
        $pdo->beginTransaction();
        $s = $pdo->prepare('SELECT id_produk, jumlah, status_pesanan FROM pesanan WHERE id_pesanan = ? FOR UPDATE');
        $s->execute([$id]);
        $r = $s->fetch();
        if ($r) {
            if ($r['status_pesanan'] !== 'Selesai') {   // pesanan batal: stok dikembalikan
                $b = $pdo->prepare('UPDATE produk SET stok = stok + ? WHERE id_produk = ?');
                $b->execute([$r['jumlah'], $r['id_produk']]);
            }
            $d = $pdo->prepare('DELETE FROM pesanan WHERE id_pesanan = ?');
            $d->execute([$id]);
            flash('success', 'Pesanan dihapus.');
        } else {
            flash('error', 'Pesanan tidak ditemukan.');
        }
        $pdo->commit();
    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        flash('error', 'Pesanan gagal dihapus.');
    }
}
header('Location: ../pesanan.php');
