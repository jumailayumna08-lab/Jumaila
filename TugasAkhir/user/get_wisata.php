<?php
// get_destination.php
include 'connect.php';

// Query semua data destinasi
$sql = "SELECT * FROM wisata";
$result = $mysqli->query($sql);

// Cek apakah ada data
if ($result && $result->num_rows > 0) {
    $destinations = [];

    // Ambil semua baris sebagai array asosiatif
    while ($row = $result->fetch_assoc()) {
        $destinations[] = $row;
    }

    // Ubah ke JSON
    echo json_encode($destinations);
} else {
    // Jika kosong
    echo json_encode(['error' => 'Tidak ada destinasi ditemukan']);
}

$mysqli->close();
?>
