<?php
// Ganti sesuai data database di hosting (lihat panel hosting: MySQL Databases).
$host = 'localhost';      // di InfinityFree biasanya: sqlXXX.infinityfree.com
$db   = 'korean_food';    // di hosting biasanya diawali kode akun, mis. if0_12345_korean_food
$user = 'root';           // di hosting: username database dari panel
$pass = '';               // di hosting: password database

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal. Periksa file config/koneksi.php.');
}

if (session_status() === PHP_SESSION_NONE) { session_start(); }

function e($s)      { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function flash($tipe, $pesan) { $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan]; }
