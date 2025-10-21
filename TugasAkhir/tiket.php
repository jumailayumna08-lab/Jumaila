<?php include "db_connect.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beli Tiket Wisata</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Daftar Objek Wisata</h1>
  <table border="1" cellpadding="8">
    <tr>
      <th>Nama Wisata</th>
      <th>Harga Tiket</th>
      <th>Aksi</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM wisata");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['nama']}</td>
                <td>Rp " . number_format($row['harga']) . "</td>
                <td>
                  <form action='' method='POST'>
                    <input type='hidden' name='wisata_id' value='{$row['id']}'>
                    Nama: <input type='text' name='nama' required>
                    Jumlah: <input type='number' name='jumlah' min='1' required>
                    <input type='date' name='tanggal' required>
                    <button type='submit' name='beli'>Beli</button>
                  </form>
                </td>
              </tr>";
    }
    ?>
  </table>

  <?php
  if (isset($_POST['beli'])) {
      $nama   = $_POST['nama'];
      $wisata = $_POST['wisata_id'];
      $jumlah = $_POST['jumlah'];
      $tgl    = $_POST['tanggal'];

      $insert = "INSERT INTO pemesanan (nama_pengunjung, wisata_id, jumlah, tanggal) 
                 VALUES ('$nama','$wisata','$jumlah','$tgl')";
      if (mysqli_query($conn, $insert)) {
          echo "<p style='color:green;'>Tiket berhasil dipesan!</p>";
      } else {
          echo "<p style='color:red;'>Gagal pesan tiket.</p>";
      }
  }
  ?>

  <hr>
  <a href="ulasan.php">Lihat & Tambah Ulasan</a>
</body>
</html>
