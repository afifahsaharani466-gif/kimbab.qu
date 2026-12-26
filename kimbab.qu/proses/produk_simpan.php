<?php
require_once __DIR__ . '/../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_produk'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? -1);
    $gbr = trim($_POST['gambar'] ?? '');
    if ($gbr !== '' && !preg_match('#^https?://#i', $gbr)) { $gbr = basename($gbr); }

    if ($nama === '' || $harga < 1 || $stok < 0) {
        flash('error', 'Nama, harga, dan stok produk belum valid.');
    } else {
        $q = $pdo->prepare('INSERT INTO produk (nama_produk, harga, stok, gambar) VALUES (?, ?, ?, ?)');
        $q->execute([$nama, $harga, $stok, $gbr !== '' ? $gbr : null]);
        flash('success', 'Produk ' . $nama . ' ditambahkan.');
    }
}
header('Location: ../produk.php');
