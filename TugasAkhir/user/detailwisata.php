<?php
include 'connect.php';

// Cek parameter id_wisata atau id
if (isset($_GET['id_wisata'])) {
    $id_wisata = intval($_GET['id_wisata']);
} elseif (isset($_GET['id'])) {
    $id_wisata = intval($_GET['id']);
} else {
    header("Location: tampilan.php?error=ID+tidak+ditemukan");
    exit();
}

// Ambil data wisata
$sql = "SELECT * FROM wisata WHERE id_wisata = ? OR id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ii", $id_wisata, $id_wisata);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: tampilan.php?error=wisata+tidak+ditemukan");
    exit();
}

$wisata = $result->fetch_assoc();
$stmt->close();
?>
