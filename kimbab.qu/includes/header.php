<?php $judul = $judul ?? 'Kimbab.qu'; $halaman = $halaman ?? ''; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> | Kimbab.qu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>
<header class="topbar">
  <div class="wrap topbar-in">
    <a class="brand" href="index.php">Kimbab.<span>qu</span></a>
    <nav class="nav" aria-label="Menu utama">
      <a href="index.php"   class="<?= $halaman === 'menu' ? 'aktif' : '' ?>">Menu</a>
      <a href="pesan.php"   class="<?= $halaman === 'pesan' ? 'aktif' : '' ?>">Buat Pesanan</a>
      <a href="pesanan.php" class="<?= $halaman === 'pesanan' ? 'aktif' : '' ?>">Riwayat Pesanan</a>
      <a href="produk.php"  class="<?= $halaman === 'produk' ? 'aktif' : '' ?>">Kelola Produk</a>
    </nav>
  </div>
</header>
<main class="wrap">
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($f['tipe']) ?>" role="status"><?= e($f['pesan']) ?></div>
<?php endif; ?>
