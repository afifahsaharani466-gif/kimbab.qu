<?php
require_once 'config/koneksi.php';
$id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare('SELECT * FROM produk WHERE id_produk = ?');
$s->execute([$id]);
$p = $s->fetch();
if (!$p) { flash('error', 'Produk tidak ditemukan.'); header('Location: produk.php'); exit; }
$judul = 'Ubah Produk'; $halaman = 'produk';
include 'includes/header.php';
?>
<h1 class="judul-hal">Ubah produk</h1>
<form class="form form-produk" action="proses/produk_update.php" method="post" novalidate>
  <div class="alert alert-error" hidden></div>
  <input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>">
  <label for="nama_produk">Nama produk</label>
  <input type="text" id="nama_produk" name="nama_produk" maxlength="100" value="<?= e($p['nama_produk']) ?>">
  <label for="harga">Harga (Rp)</label>
  <input type="number" id="harga" name="harga" min="1" step="500" value="<?= (int)$p['harga'] ?>">
  <label for="stok">Stok</label>
  <input type="number" id="stok" name="stok" min="0" step="1" value="<?= (int)$p['stok'] ?>">
  <label for="gambar">Nama file gambar (mis. rose-toppoki.jpg)</label>
<input type="text" id="gambar" name="gambar" maxlength="255" value="<?= e($p['gambar']) ?>">
  <div class="aksi-form">
    <button class="btn" type="submit">Simpan perubahan</button>
    <a class="btn btn-garis" href="produk.php">Batal</a>
  </div>
</form>
<?php include 'includes/footer.php'; ?>
