<?php
require_once __DIR__ . '/../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_produk'] ?? 0);
    try {
        $q = $pdo->prepare('DELETE FROM produk WHERE id_produk = ?');
        $q->execute([$id]);
        flash('success', 'Produk dihapus dari katalog.');
    } catch (PDOException $ex) {
        flash('error', 'Produk tidak bisa dihapus karena sudah dipakai di riwayat pesanan. Ubah stoknya menjadi 0 sebagai gantinya.');
    }
}
header('Location: ../produk.php');
