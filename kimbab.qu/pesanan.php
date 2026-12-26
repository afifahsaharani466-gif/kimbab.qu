<?php
require_once 'config/koneksi.php';
$judul = 'Riwayat Pesanan'; $halaman = 'pesanan';
$daftarStatus = ['Pending', 'Diproses', 'Selesai'];
$status = $_GET['status'] ?? '';
$cari   = trim($_GET['cari'] ?? '');

$sql = 'SELECT ps.*, pr.nama_produk FROM pesanan ps
        JOIN produk pr ON pr.id_produk = ps.id_produk WHERE 1=1';
$par = [];
if (in_array($status, $daftarStatus, true)) { $sql .= ' AND ps.status_pesanan = ?'; $par[] = $status; }
if ($cari !== '') {
    $sql .= ' AND (ps.nama_pelanggan LIKE ? OR ps.no_hp LIKE ?)';
    $par[] = "%$cari%"; $par[] = "%$cari%";
}
$sql .= ' ORDER BY ps.id_pesanan DESC';
$st = $pdo->prepare($sql);
$st->execute($par);
$pesanan = $st->fetchAll();
include 'includes/header.php';
?>
<h1 class="judul-hal">Riwayat pesanan</h1>

<form class="filter" method="get" action="pesanan.php">
  <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama atau nomor HP" aria-label="Cari pesanan">
  <select name="status" aria-label="Filter status">
    <option value="">Semua status</option>
    <?php foreach ($daftarStatus as $s): ?>
      <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-kecil" type="submit">Terapkan</button>
</form>

<?php if (!$pesanan): ?>
  <p class="kosong">Belum ada pesanan yang cocok.</p>
<?php else: ?>
<div class="tabel-wrap">
<table>
  <thead>
    <tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Menu</th><th>Jumlah</th><th>Total</th><th>Metode</th><th>Status</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  <?php foreach ($pesanan as $i => $r): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e(date('d/m/Y H:i', strtotime($r['tanggal_pesan']))) ?></td>
      <td><?= e($r['nama_pelanggan']) ?><br><span class="kecil"><?= e($r['no_hp']) ?></span></td>
      <td><?= e($r['nama_produk']) ?></td>
      <td><?= (int)$r['jumlah'] ?></td>
      <td><?= rupiah($r['total_harga']) ?></td>
      <td><?= e($r['metode_bayar']) ?></td>
      <td>
        <form action="proses/pesanan_status.php" method="post" class="inline">
          <input type="hidden" name="id_pesanan" value="<?= (int)$r['id_pesanan'] ?>">
          <select name="status_pesanan" aria-label="Ubah status" class="badge-<?= strtolower($r['status_pesanan']) ?>">
            <?php foreach ($daftarStatus as $s): ?>
              <option value="<?= $s ?>" <?= $r['status_pesanan'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-mini" type="submit">Simpan</button>
        </form>
      </td>
      <td class="aksi">
        <a class="btn btn-mini btn-garis" href="struk.php?id=<?= (int)$r['id_pesanan'] ?>">Struk</a>
        <form action="proses/pesanan_hapus.php" method="post" class="inline form-hapus"
              data-pesan="Hapus pesanan atas nama <?= e($r['nama_pelanggan']) ?>?">
          <input type="hidden" name="id_pesanan" value="<?= (int)$r['id_pesanan'] ?>">
          <button class="btn btn-mini btn-bahaya" type="submit">Hapus</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<p class="catatan">Pesanan yang belum selesai lalu dihapus akan mengembalikan stok produk.</p>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
