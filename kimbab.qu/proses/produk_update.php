<?php
require_once __DIR__ . '/../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_produk'] ?? 0);
    $nama = trim($_POST['nama_produk'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? -1);
    $gbr = trim($_POST['gambar'] ?? '');
   if ($gbr !== '' && !preg_match('#^https?://#i', $gbr)) { $gbr = basename($gbr); }

    if ($id < 1 || $nama === '' || $harga < 1 || $stok < 0) {
        flash('error', 'Data produk belum valid.');
        header('Location: ../produk_edit.php?id=' . $id); exit;
    }
    $q = $pdo->prepare('UPDATE produk SET nama_produk = ?, harga = ?, stok = ?, gambar = ? WHERE id_produk = ?');
    $q->execute([$nama, $harga, $stok, $gbr !== '' ? $gbr : null, $id]);
    flash('success', 'Produk diperbarui.');
}
header('Location: ../produk.php');
