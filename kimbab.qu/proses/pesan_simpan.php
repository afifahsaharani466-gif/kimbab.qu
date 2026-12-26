<?php
require_once __DIR__ . '/../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../pesan.php'); exit; }

$nama = trim($_POST['nama_pelanggan'] ?? '');
$hp   = trim($_POST['no_hp'] ?? '');
$idp  = (int)($_POST['id_produk'] ?? 0);
$jml  = (int)($_POST['jumlah'] ?? 0);
$metode = $_POST['metode_bayar'] ?? '';

if ($nama === '' || !preg_match('/^\+?[0-9]{8,15}$/', $hp) || $idp < 1 || $jml < 1
    || !in_array($metode, ['Bayar di Tempat', 'QRIS'], true)) {
    flash('error', 'Data pesanan belum lengkap atau tidak valid.');
    header('Location: ../pesan.php'); exit;
}

try {
    $pdo->beginTransaction();
    $s = $pdo->prepare('SELECT nama_produk, harga, stok FROM produk WHERE id_produk = ? FOR UPDATE');
    $s->execute([$idp]);
    $p = $s->fetch();
    if (!$p) { throw new RuntimeException('Produk tidak ditemukan.'); }
    if ($jml > (int)$p['stok']) {
        throw new RuntimeException('Jumlah melebihi stok. Sisa stok ' . $p['nama_produk'] . ': ' . (int)$p['stok'] . '.');
    }
    $total = (int)$p['harga'] * $jml;   // total selalu dihitung ulang di server

   $in = $pdo->prepare('INSERT INTO pesanan (nama_pelanggan, no_hp, id_produk, jumlah, total_harga, metode_bayar, status_pesanan)
                     VALUES (?, ?, ?, ?, ?, ?, "Pending")');
$in->execute([$nama, $hp, $idp, $jml, $total, $metode]);
    $idBaru = (int)$pdo->lastInsertId();

    // Fitur tambahan: stok berkurang otomatis
    $up = $pdo->prepare('UPDATE produk SET stok = stok - ? WHERE id_produk = ?');
    $up->execute([$jml, $idp]);

    $pdo->commit();
    flash('success', 'Pesanan berhasil dibuat.');
    header('Location: ../struk.php?id=' . $idBaru); exit;
} catch (RuntimeException $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    flash('error', $ex->getMessage());
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    flash('error', 'Pesanan gagal disimpan. Coba lagi.');
}
header('Location: ../pesan.php');
