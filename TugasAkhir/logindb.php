<?php
// logindb.php
session_start();
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$nama = isset($_POST['nama_adm']) ? trim($_POST['nama_adm']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($nama === '' || $password === '') {
    header('Location: login.php?error=' . urlencode('Nama dan password wajib diisi.'));
    exit;
}

// prepared statement
$stmt = $mysqli->prepare("SELECT nama_adm, password FROM admin WHERE nama_adm = ? LIMIT 1");
if (!$stmt) {
    header('Location: login.php?error=' . urlencode('Terjadi kesalahan server.'));
    exit;
}

$stmt->bind_param('s', $nama);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    header('Location: login.php?error=' . urlencode('Nama atau password salah.'));
    exit;
}

$stmt->bind_result($nama_db, $password_db);
$stmt->fetch();

// Cek apakah password di database sudah di-hash atau belum
if (password_verify($password, $password_db) || $password === $password_db) {
    // login berhasil
    session_regenerate_id(true);
    $_SESSION['nama_adm'] = $nama_db;
    $stmt->close();
    $mysqli->close();
    header('Location: berhasil1.php');
    exit;
} else {
    // login gagal
    $stmt->close();
    $mysqli->close();
    header('Location: login.php?error=' . urlencode('Nama atau password salah.'));
    exit;
}
?>
