<?php include "db_connect.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Pemesanan Tiket</title>
<style>
body { font-family: Arial; background: #fafafa; padding: 20px; }
table { border-collapse: collapse; width: 100%; margin-top: 20px; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
th { background: #1e90ff; color: white; }
</style>
</head>
<body>
<h2>Data Pemesanan Tiket</h2>

<table>
<tr>
  <th>ID</th><th>Pengunjung</th><th>Wisata</th>
  <th>Tanggal</th><th>Jumlah Tiket</th><th>Status</th>
</tr>
<?php
$q = $mysqli->query("SELECT p.id_tiket, g.nama_pengunjung, w.nama_wisata, p.tanggal, p.jumlah_tiket, p.status
                      FROM tiket p
                      JOIN pengunjung g ON p.id_pengunjung=g.id_pengunjung
                      JOIN wisata w ON p.id_wisata=w.id_wisata");
while ($r = $q->fetch_assoc()) {
    echo "<tr>
      <td>{$r['id_pemesanan']}</td>
      <td>{$r['nama_pengunjung']}</td>
      <td>{$r['nama_wisata']}</td>
      <td>{$r['tanggal']}</td>
      <td>{$r['jumlah_tiket']}</td>
      <td>{$r['status']}</td>
    </tr>";
}
?>
</table>
</body>
</html>
