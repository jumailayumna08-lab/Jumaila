<?php include "db_connect.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Dokumentasi</title>
<style>
body { font-family: Arial; background: #fafafa; padding: 20px; }
table { border-collapse: collapse; width: 100%; margin-top: 20px; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
th { background: #1e90ff; color: white; }
input, button { padding: 8px; }
</style>
</head>
<body>
<h2>Kelola Dokumentasi Wisata</h2>

<form action="" method="post" enctype="multipart/form-data">
  <select name="id_wisata" required>
    <option value="">-- Pilih Wisata --</option>
    <?php
    $data = $koneksi->query("SELECT * FROM wisata");
    while ($d = $data->fetch_assoc()) {
        echo "<option value='{$d['id_wisata']}'>{$d['nama_wisata']}</option>";
    }
    ?>
  </select>
  <input type="file" name="gambar" accept="image/*" required>
  <button name="upload">Upload</button>
</form>

<?php
if (isset($_POST['upload'])) {
    $id_wisata = $_POST['id_wisata'];
    $nama_file = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $folder = "../uploads/" . $nama_file;

    move_uploaded_file($tmp, $folder);
    $koneksi->query("INSERT INTO dokumentasi (id_wisata, file) VALUES ('$id_wisata', '$nama_file')");
    echo "<meta http-equiv='refresh' content='0'>";
}
?>

<table>
<tr><th>ID</th><th>Wisata</th><th>File</th><th>Aksi</th></tr>
<?php
$q = $koneksi->query("SELECT d.id_dok, w.nama_wisata, d.file 
                      FROM dokumentasi d JOIN wisata w ON d.id_wisata=w.id_wisata");
while ($r = $q->fetch_assoc()) {
    echo "<tr>
            <td>{$r['id_dok']}</td>
            <td>{$r['nama_wisata']}</td>
            <td><img src='../uploads/{$r['file']}' width='100'></td>
            <td><a href='?hapus={$r['id_dok']}'>Hapus</a></td>
          </tr>";
}
?>
</table>
</body>
</html>
