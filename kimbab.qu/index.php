<?php
require_once 'config/koneksi.php';
$judul = 'Menu'; $halaman = 'menu';
$produk = $pdo->query('SELECT * FROM produk ORDER BY nama_produk')->fetchAll();
function kategori_produk($nama) {
    $peta = [
        'kimbab'     => ['kimbab', 'gimbap'],
        'gyoza'      => ['gyoza'],
        'tteokbokki' => ['tteokbokki', 'tteokboki', 'toppoki', 'topokki'],
    ];
    foreach ($peta as $kategori => $kata) {
        foreach ($kata as $k) {
            if (stripos($nama, $k) !== false) { return $kategori; }
        }
    }
    return 'lainnya';
}
include 'includes/header.php';
?>
<section class="hero">
  <div class="hero-teks">
    <p class="eyebrow">Kimbab · Gyoza · Tteokbokki</p>
    <h1>Pesan Korean food hangat tanpa antre</h1>
    <p class="hero-sub">Pilih menu favorit Anda, THE BEST K-FOOD IN TOWN</p>
    <div class="hero-aksi">
      <a class="btn" href="pesan.php">Buat Pesanan</a>
      <a class="btn btn-garis" href="#menu">Lihat Menu</a>
    </div>
  </div>

  <figure class="hero-foto" style="position:relative; margin:0; width:100%; max-width:500px; min-width:0; justify-self:end; overflow:hidden; border-radius:1.5rem;">
  <img src="assets/img/rose-toppoki.jpg" alt="Tteokbokki Rose" width="500" height="375"
       style="display:block; width:100%; height:auto; aspect-ratio:4/3; object-fit:cover;">
  <figcaption style="position:absolute; left:0; right:0; bottom:0; padding:3rem 1.5rem 1.2rem; color:#fff; font-weight:600; background:linear-gradient(to top, rgba(59,29,10,.85), transparent);">
    Tteokbokki Rose — saus creamy pedas, dibuat segar setiap hari
  </figcaption>
</figure>
</section>

<div class="menu-head" id="menu">
  <h2 class="judul-seksi">Daftar Menu</h2>
  <div class="filter-menu" role="group" aria-label="Filter kategori menu">
    <button type="button" class="aktif" data-filter="semua" aria-pressed="true">Semua</button>
    <button type="button" data-filter="kimbab" aria-pressed="false">Kimbab</button>
    <button type="button" data-filter="gyoza" aria-pressed="false">Gyoza</button>
    <button type="button" data-filter="tteokbokki" aria-pressed="false">Tteokbokki</button>
  </div>
</div>
<?php if (!$produk): ?>
  <p class="kosong">Belum ada menu. Tambahkan produk lewat halaman Kelola Produk.</p>
<?php else: ?>
<div class="grid-menu">
  <?php foreach ($produk as $p): ?>
  <article class="kartu-menu" data-kategori="<?= e(kategori_produk($p['nama_produk'])) ?>">
    <div class="foto">
      <?php if (!empty($p['gambar'])): ?>
        <?php $src = preg_match('#^https?://#i', $p['gambar']) ? $p['gambar'] : 'assets/img/' . $p['gambar']; ?>
<img src="<?= e($src) ?>" alt="<?= e($p['nama_produk']) ?>" loading="lazy">
      <?php else: ?>
        <span class="foto-kosong" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($p['nama_produk'], 0, 1))) ?></span>
      <?php endif; ?>
    </div>
    <p class="kosong" id="menu-kosong" hidden>Belum ada menu di kategori ini.</p>
    <div class="isi">
      <h3><?= e($p['nama_produk']) ?></h3>
      <p class="harga"><?= rupiah($p['harga']) ?></p>
      <p class="stok <?= $p['stok'] <= 5 ? 'menipis' : '' ?>">
        <?= $p['stok'] > 0 ? 'Sisa stok: ' . (int)$p['stok'] : 'Stok habis' ?>
      </p>
      <?php if ($p['stok'] > 0): ?>
        <a class="btn btn-kecil" href="pesan.php?id=<?= (int)$p['id_produk'] ?>">Pesan</a>
      <?php else: ?>
        <span class="btn btn-kecil btn-mati">Habis</span>
      <?php endif; ?>
    </div>
  </article>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
