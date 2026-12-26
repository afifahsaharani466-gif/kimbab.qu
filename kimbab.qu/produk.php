<?php
require_once 'config/koneksi.php';
$judul = 'Kelola Produk'; $halaman = 'produk';
$produk = $pdo->query('SELECT * FROM produk ORDER BY id_produk DESC')->fetchAll();
include 'includes/header.php';
?>
<h1 class="judul-hal">Kelola produk</h1>

<div class="dua-kolom">
  <section>
    <h2 class="judul-seksi">Tambah produk baru</h2>
    <form class="form form-produk" action="proses/produk_simpan.php" method="post" novalidate>
      <div class="alert alert-error" hidden></div>
      <label for="nama_produk">Nama produk</label>
      <input type="text" id="nama_produk" name="nama_produk" maxlength="100">
      <label for="harga">Harga (Rp)</label>
      <input type="number" id="harga" name="harga" min="1" step="500">
      <label for="stok">Stok</label>
      <input type="number" id="stok" name="stok" min="0" step="1" value="0">
      <label for="gambar">Nama file gambar (mis. rose-toppoki.jpg)</label>
<input type="text" id="gambar" name="gambar" maxlength="255">
      <button class="btn" type="submit">Simpan produk</button>
    </form>
  </section>

  <section>
    <h2 class="judul-seksi">Daftar produk</h2>
    <?php if (!$produk): ?>
      <p class="kosong">Belum ada produk.</p>
    <?php else: ?>
    <div class="tabel-wrap">
    <table>
      <thead><tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($produk as $p): ?>
        <tr>
          <td><?= e($p['nama_produk']) ?></td>
          <td><?= rupiah($p['harga']) ?></td>
          <td><?= (int)$p['stok'] ?></td>
          <td class="aksi">
            <a class="btn btn-mini btn-garis" href="produk_edit.php?id=<?= (int)$p['id_produk'] ?>">Ubah</a>
            <form action="proses/produk_hapus.php" method="post" class="inline form-hapus"
                  data-pesan="Hapus produk <?= e($p['nama_produk']) ?> dari katalog?">
              <input type="hidden" name="id_produk" value="<?= (int)$p['id_produk'] ?>">
              <button class="btn btn-mini btn-bahaya" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
    <?php endif; ?>
  </section>
</div>
<?php include 'includes/footer.php'; ?>
