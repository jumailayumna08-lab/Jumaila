<?php include "db_connect.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Pengunjung</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Ulasan & Komentar</h1>

  <form method="POST">
    Nama: <input type="text" name="nama" required><br>
    Rating (1-5): <input type="number" name="rating" min="1" max="5" required><br>
    Komentar:<br>
    <textarea name="komentar" rows="4" cols="40" required></textarea><br>
    <button type="submit" name="kirim">Kirim</button>
  </form>

  <?php
  if (isset($_POST['kirim'])) {
      $nama = $_POST['nama'];
      $rating = $_POST['rating'];
      $komentar = $_POST['komentar'];

      $sql = "INSERT INTO ulasan (nama_pengunjung, komentar, rating) 
              VALUES ('$nama','$komentar','$rating')";
      if (mysqli_query($conn, $sql)) {
          echo "<p style='color:green;'>Ulasan berhasil dikirim!</p>";
      } else {
          echo "<p style='color:red;'>Gagal kirim ulasan.</p>";
      }
  }
  ?>

  <h2>Daftar Ulasan</h2>
  <?php
  $result = mysqli_query($conn, "SELECT * FROM ulasan ORDER BY id DESC");
  while ($row = mysqli_fetch_assoc($result)) {
      echo "<div class='card'>
              <strong>{$row['nama_pengunjung']}</strong> (Rating: {$row['rating']}/5)<br>
              <p>{$row['komentar']}</p>
            </div><hr>";
  }
  ?>

  <a href="index.php">Kembali ke Beli Tiket</a>
</body>
</html>
