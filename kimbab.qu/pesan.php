<?php
require_once 'config/koneksi.php';
$judul = 'Buat Pesanan'; $halaman = 'pesan';
$produk  = $pdo->query('SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk')->fetchAll();
$dipilih = (int)($_GET['id'] ?? 0);

function gambar_src($g) {
    if (empty($g)) { return ''; }
    return preg_match('#^https?://#i', $g) ? $g : 'assets/img/' . $g;
}

// Foto QRIS: simpan di assets/img/ dengan nama qris.jpg (boleh juga qris.png / qris.jpeg / qris.webp)
$qris = null;
foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
    if (file_exists(__DIR__ . "/assets/img/qris.$ext")) { $qris = "assets/img/qris.$ext"; break; }
}
include 'includes/header.php';
?>
<div class="hal-head">
  <div>
    <h1 class="judul-hal">Buat Pesanan</h1>
    <p class="hal-sub">Isi data pemesan dan pilih menu. Total harga dihitung otomatis dan stok langsung berkurang saat pesanan dikirim.</p>
  </div>
  <a class="btn btn-garis" href="index.php">Kembali ke Menu</a>
</div>

<?php if (!$produk): ?>
  <p class="kosong">Semua menu sedang habis. Silakan kembali lagi nanti.</p>
<?php else: ?>
<form id="form-pesan" class="pesan-grid" action="proses/pesan_simpan.php" method="post" novalidate>

  <section class="kartu-form">
    <div id="pesan_error" class="alert alert-error" hidden></div>

    <label for="nama_pelanggan">Nama Pelanggan</label>
    <input type="text" id="nama_pelanggan" name="nama_pelanggan" maxlength="100" placeholder="Contoh: Siti Rahmawati" autocomplete="name">

    <label for="no_hp">Nomor HP</label>
    <input type="tel" id="no_hp" name="no_hp" maxlength="15" placeholder="Contoh: 081234567890" inputmode="numeric" autocomplete="tel">
    <small class="bantuan">Masukkan 8–15 digit angka tanpa spasi atau tanda hubung.</small>

    <label for="id_produk">Pilih Menu</label>
    <select id="id_produk" name="id_produk">
      <option value="">-- Pilih menu makanan --</option>
      <?php foreach ($produk as $p): ?>
        <option value="<?= (int)$p['id_produk'] ?>"
                data-nama="<?= e($p['nama_produk']) ?>"
                data-harga="<?= (int)$p['harga'] ?>"
                data-stok="<?= (int)$p['stok'] ?>"
                data-gambar="<?= e(gambar_src($p['gambar'])) ?>"
                <?= $dipilih === (int)$p['id_produk'] ? 'selected' : '' ?>>
          <?= e($p['nama_produk']) ?> - <?= rupiah($p['harga']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="jumlah">Jumlah Porsi</label>
    <div class="stepper">
      <button type="button" id="kurang" aria-label="Kurangi jumlah">&minus;</button>
      <input type="number" id="jumlah" name="jumlah" min="1" step="1" value="1" inputmode="numeric">
      <button type="button" id="tambah" aria-label="Tambah jumlah">+</button>
    </div>

    <fieldset class="metode">
      <legend>Metode Pembayaran</legend>

      <label class="opsi-bayar">
        <input type="radio" name="metode_bayar" value="Bayar di Tempat" checked>
        <span>Bayar di Tempat<small>Bayar tunai saat pesanan diambil atau diterima.</small></span>
      </label>

      <label class="opsi-bayar">
        <input type="radio" name="metode_bayar" value="QRIS">
        <span>QRIS<small>Scan kode QRIS, bayar sesuai total, lalu simpan bukti pembayaran.</small></span>
      </label>

      <div id="panel-qris" class="panel-qris" hidden>
        <?php if ($qris): ?>
          <img src="<?= e($qris) ?>" alt="Kode QRIS Dapur Seoul">
          <p>Scan kode QRIS ini, bayar sesuai total, lalu tunjukkan bukti pembayaran saat pesanan diambil.</p>
        <?php else: ?>
          <p>Foto QRIS belum dipasang. Simpan fotonya di <strong>assets/img/qris.jpg</strong>.</p>
        <?php endif; ?>
      </div>
    </fieldset>

    <div class="total-box">
      <span>Total Bayar</span>
      <strong id="total_tampil">Rp 0</strong>
    </div>

    <div class="aksi-form">
      <button type="submit" class="btn">Kirim Pesanan</button>
      <a class="btn btn-garis" href="index.php">Batal</a>
    </div>
  </section>

  <aside class="kartu-ringkas" aria-label="Ringkasan pesanan">
    <h2>Ringkasan Pesanan</h2>
    <div class="ringkas-foto">
      <span id="r_inisial">DS</span>
      <img id="r_foto" src="" alt="" hidden>
    </div>
    <h3 id="r_nama">Belum memilih menu</h3>
    <dl class="ringkas-list">
      <div><dt>Harga Satuan</dt><dd id="r_harga">Rp 0</dd></div>
      <div><dt>Sisa Stok</dt><dd id="r_stok">—</dd></div>
      <div><dt>Jumlah Pesan</dt><dd id="r_jumlah">1 porsi</dd></div>
      <div><dt>Metode Bayar</dt><dd id="r_metode">Bayar di Tempat</dd></div>
      <div><dt>Total Bayar</dt><dd id="r_total" class="oranye">Rp 0</dd></div>
    </dl>
  </aside>
</form>
<?php endif; ?>
<script>
(function () {
  const form = document.getElementById('form-pesan');
  if (!form) return;

  const el = id => document.getElementById(id);
  const menu = el('id_produk');
  const jumlah = el('jumlah');
  const rupiah = n => 'Rp ' + n.toLocaleString('id-ID');

  function perbarui() {
    const opsi = menu.options[menu.selectedIndex];
    const ada = menu.value !== '';
    const nama = ada ? opsi.dataset.nama : 'Belum memilih menu';
    const harga = ada ? Number(opsi.dataset.harga) : 0;
    const stok = ada ? Number(opsi.dataset.stok) : 0;
    const gambar = ada ? opsi.dataset.gambar : '';
    const qty = Math.max(parseInt(jumlah.value, 10) || 0, 0);
    const metode = form.querySelector('input[name="metode_bayar"]:checked').value;

    el('r_nama').textContent = nama;
    el('r_harga').textContent = rupiah(harga);
    el('r_stok').textContent = ada ? stok + ' porsi' : '—';
    el('r_jumlah').textContent = qty + ' porsi';
    el('r_metode').textContent = metode;
    el('r_total').textContent = rupiah(harga * qty);
    el('total_tampil').textContent = rupiah(harga * qty);

    el('r_foto').hidden = !gambar;
    el('r_inisial').hidden = !!gambar;
    if (gambar) {
      el('r_foto').src = gambar;
      el('r_foto').alt = nama;
    }
    el('panel-qris').hidden = metode !== 'QRIS';
  }

  function ubahJumlah(selisih) {
    const opsi = menu.options[menu.selectedIndex];
    const maks = menu.value ? Number(opsi.dataset.stok) : 999;
    const baru = (parseInt(jumlah.value, 10) || 0) + selisih;
    jumlah.value = Math.min(Math.max(baru, 1), maks);
    perbarui();
  }

  el('kurang').onclick = () => ubahJumlah(-1);
  el('tambah').onclick = () => ubahJumlah(1);
  menu.addEventListener('change', () => ubahJumlah(0));
  jumlah.addEventListener('input', perbarui);
  form.querySelectorAll('input[name="metode_bayar"]').forEach(r => r.addEventListener('change', perbarui));

  perbarui();
})();
</script>
<?php include 'includes/footer.php'; ?>