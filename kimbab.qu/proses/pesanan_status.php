<?php
require_once __DIR__ . '/../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id_pesanan'] ?? 0);
    $st = $_POST['status_pesanan'] ?? '';
    if ($id > 0 && in_array($st, ['Pending', 'Diproses', 'Selesai'], true)) {
        $q = $pdo->prepare('UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?');
        $q->execute([$st, $id]);
        flash('success', 'Status pesanan diubah menjadi ' . $st . '.');
    } else {
        flash('error', 'Status tidak valid.');
    }
}
header('Location: ../pesanan.php');
