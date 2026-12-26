<?php
require_once 'config/koneksi.php';
$id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare('SELECT ps.*, pr.nama_produk, pr.harga FROM pesanan ps JOIN produk pr ON pr.id_produk = ps.id_produk WHERE ps.id_pesanan = ?');
$s->execute([$id]);
$d = $s->fetch();
$judul = 'Struk Pesanan'; $halaman = 'pesanan';
include 'includes/header.php';
?>
<?php if (!$d): ?>
  <p class="kosong">Pesanan tidak ditemukan.</p>
<?php else: ?>
<div class="struk" id="struk">
  <h1>Dapur Seoul</h1>
  <p class="kecil">Struk pesanan #<?= (int)$d['id_pesanan'] ?><br><?= e(date('d/m/Y H:i', strtotime($d['tanggal_pesan']))) ?></p>
  <hr>
  <p><?= e($d['nama_pelanggan']) ?><br><span class="kecil"><?= e($d['no_hp']) ?></span></p>
  <hr>
  <div class="baris"><span><?= e($d['nama_produk']) ?></span></div>
  <div class="baris"><span><?= (int)$d['jumlah'] ?> x <?= rupiah($d['harga']) ?></span><span><?= rupiah($d['total_harga']) ?></span></div>
  <hr>
  <div class="baris total"><span>Total</span><span><?= rupiah($d['total_harga']) ?></span></div>
  <p class="kecil">Status: <?= e($d['status_pesanan']) ?></p>
  <p class="kecil">Pembayaran: <?= e($d['metode_bayar']) ?></p>
  <p class="kecil">Terima kasih sudah memesan.</p>
</div>
<div class="aksi-struk">
  <button type="button" class="btn" onclick="window.print()">Cetak struk</button>
  <a class="btn btn-garis" href="pesanan.php">Lihat riwayat</a>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
