<?php
session_start();
if (!isset($_SESSION['nama_adm'])) {
  header("Location: index.php");
  exit;
}
require_once 'db_connect.php';

// ===========================
// API mode (AJAX Handler)
// ===========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  header('Content-Type: application/json');
  $act = $_POST['action'];
  $ok = false;

  if ($act === 'tambah') {
    $stmt = $mysqli->prepare("INSERT INTO wisata (nama_wisata, deskripsi, jadwal, HTM, dokumentasi, Status) VALUES (?, ?, ?, ?, ?, 'aktif')");
    $stmt->bind_param("sssis", $_POST['nama_wisata'], $_POST['deskripsi'], $_POST['jadwal'], $_POST['HTM'], $_POST['dokumentasi']);
    $ok = $stmt->execute();
  }
  elseif ($act === 'edit') {
    $stmt = $mysqli->prepare("UPDATE wisata SET nama_wisata=?, deskripsi=?, jadwal=?, HTM=?, dokumentasi=? WHERE id_wisata=?");
    $stmt->bind_param("sssisi", $_POST['nama_wisata'], $_POST['deskripsi'], $_POST['jadwal'], $_POST['HTM'], $_POST['dokumentasi'], $_POST['id_wisata']);
    $ok = $stmt->execute();
  }
  elseif ($act === 'hapus') {
    $stmt = $mysqli->prepare("UPDATE wisata SET Status='nonaktif' WHERE id_wisata=?");
    $stmt->bind_param("i", $_POST['id']);
    $ok = $stmt->execute();
  }
  elseif ($act === 'pulih') {
    $stmt = $mysqli->prepare("UPDATE wisata SET Status='aktif' WHERE id_wisata=?");
    $stmt->bind_param("i", $_POST['id']);
    $ok = $stmt->execute();
  }

  echo json_encode(['success' => $ok]);
  exit;
}

// ===========================
// Tampil data
// ===========================
$status = (isset($_GET['status']) && $_GET['status'] == 'nonaktif') ? 'nonaktif' : 'aktif';
$stmt = $mysqli->prepare("SELECT * FROM wisata WHERE Status=? ORDER BY id_wisata DESC");
$stmt->bind_param("s", $status);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Wisata</title>
<style>
body {font-family:Arial;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);margin:0;padding:20px;}
.container {max-width:1100px;margin:auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
h1 {color:#2e7d32;text-align:center;border-bottom:2px solid #e8f5e9;padding-bottom:10px;}
.btn {display:inline-block;padding:8px 14px;border-radius:8px;color:white;text-decoration:none;margin:5px;cursor:pointer;border:none;transition:all .3s;font-weight:bold;}
.btn:hover {transform:translateY(-2px);box-shadow:0 2px 5px rgba(0,0,0,0.2);}
.btn-primary{background:#2e7d32}.btn-warning{background:#ff9800}.btn-danger{background:#f44336}.btn-success{background:#4caf50}.btn-secondary{background:#2196f3}
table{width:100%;border-collapse:collapse;margin-top:15px;box-shadow:0 2px 3px rgba(0,0,0,0.1);}
th,td{border:1px solid #ddd;padding:12px;text-align:left;vertical-align:top;}
th{background:#2e7d32;color:white;}
tr:nth-child(even){background:#f9f9f9}tr:hover{background:#f1f8e9}
.img-container{width:100px;height:70px;overflow:hidden;border-radius:8px;display:flex;align-items:center;justify-content:center;background:#f5f5f5}
.img-container img{max-width:100%;max-height:100%;object-fit:cover}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.5);justify-content:center;align-items:center;z-index:1000}
.modal-content{background:white;padding:25px;border-radius:10px;width:90%;max-width:500px;box-shadow:0 5px 15px rgba(0,0,0,0.3);animation:modalFade .3s}
@keyframes modalFade{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
.alert{position:fixed;top:20px;right:20px;padding:10px 15px;border-radius:5px;color:#fff;display:none;font-weight:bold}
.alert.success{background:#4caf50}.alert.error{background:#f44336}
.form-group{margin-bottom:15px}
.form-group label{display:block;margin-bottom:5px;font-weight:bold;color:#2e7d32}
.form-group input,.form-group textarea{width:100%;padding:8px 10px;border:1px solid #ddd;border-radius:4px;box-sizing:border-box;}
.form-actions{text-align:right;margin-top:15px}
.user-info{background:#e8f5e9;padding:10px;border-radius:5px;margin-bottom:15px;text-align:center}
</style>
</head>
<body>
<div class="container">
  <h1>Kelola Wisata (<?= ucfirst($status) ?>)</h1>
  <div class="user-info">Login sebagai: <b><?= htmlspecialchars($_SESSION['nama_adm']); ?></b></div>

  <div>
    <?php if ($status == 'aktif'): ?>
      <button class="btn btn-primary" onclick="openModal('add')">+ Tambah Wisata</button>
      <a href="?status=nonaktif" class="btn btn-warning">Lihat Nonaktif</a>
    <?php else: ?>
      <a href="kelola_wisata.php" class="btn btn-success">Lihat Aktif</a>
    <?php endif; ?>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </div>

  <table id="tabelWisata">
    <tr>
      <th>ID</th><th>Nama</th><th>Deskripsi</th><th>Jadwal</th><th>HTM</th><th>Gambar</th><th>Aksi</th>
    </tr>
    <?php while($r = $result->fetch_assoc()): ?>
      <tr>
        <td><?=$r['id_wisata']?></td>
        <td><?=htmlspecialchars($r['nama_wisata'])?></td>
        <td><?=htmlspecialchars(substr($r['deskripsi'],0,60))?>...</td>
        <td><?=htmlspecialchars($r['jadwal'])?></td>
        <td>Rp <?=number_format($r['HTM'],0,',','.')?></td>
        <td>
          <?php if ($r['dokumentasi']): ?>
            <div class="img-container">
              <img src="<?=htmlspecialchars($r['dokumentasi'])?>" alt="img" onerror="this.style.display='none';this.parentNode.innerHTML='(gagal)';">
            </div>
          <?php else: ?><span style="color:#777">(tidak ada)</span><?php endif; ?>
        </td>
        <td>
          <?php if ($status=='aktif'): ?>
            <button class="btn btn-warning" onclick="openModal('edit', <?=htmlspecialchars(json_encode($r))?>)">Edit</button>
            <button class="btn btn-danger" onclick="aksi('hapus', <?=$r['id_wisata']?>)">Hapus</button>
          <?php else: ?>
            <button class="btn btn-success" onclick="aksi('pulih', <?=$r['id_wisata']?>)">Pulihkan</button>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>

<!-- Modal Form -->
<div class="modal" id="modal">
  <div class="modal-content">
    <h3 id="modalTitle">Tambah Wisata</h3>
    <form id="formWisata">
      <input type="hidden" name="action" id="action">
      <input type="hidden" name="id_wisata" id="id_wisata">
      <div class="form-group"><label>Nama Wisata</label><input type="text" name="nama_wisata" id="nama_wisata" required></div>
      <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" id="deskripsi" rows="3" required></textarea></div>
      <div class="form-group"><label>Jadwal</label><input type="text" name="jadwal" id="jadwal" required></div>
      <div class="form-group"><label>HTM</label><input type="number" name="HTM" id="HTM" required></div>
      <div class="form-group"><label>URL Gambar</label><input type="text" name="dokumentasi" id="dokumentasi"></div>
      <div class="form-actions">
        <button type="button" class="btn btn-warning" onclick="closeModal()">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="alert" id="alertBox"></div>

<script>
const modal=document.getElementById('modal'),form=document.getElementById('formWisata'),alertBox=document.getElementById('alertBox');

function openModal(mode,data={}){
  modal.style.display='flex';
  document.getElementById('modalTitle').textContent=(mode==='edit'?'Edit':'Tambah')+' Wisata';
  document.getElementById('action').value=mode;
  form.reset();
  if(mode==='edit'){for(let k in data){if(document.getElementById(k))document.getElementById(k).value=data[k];}}
}
function closeModal(){modal.style.display='none';}

form.onsubmit=e=>{
  e.preventDefault();
  fetch('',{method:'POST',body:new FormData(form)}).then(r=>r.json()).then(d=>{
    showAlert(d.success?'Berhasil disimpan!':'Gagal menyimpan!',d.success);
    if(d.success) setTimeout(()=>location.reload(),1200);
  });
}

function aksi(a,id){
  if(confirm('Yakin ingin melanjutkan?')){
    const fd=new FormData();fd.append('action',a);fd.append('id',id);
    fetch('',{method:'POST',body:fd}).then(r=>r.json()).then(d=>{
      showAlert(d.success?'Aksi berhasil!':'Aksi gagal!',d.success);
      if(d.success) setTimeout(()=>location.reload(),1200);
    });
  }
}

function showAlert(msg,ok){
  alertBox.textContent=msg;
  alertBox.className='alert '+(ok?'success':'error');
  alertBox.style.display='block';
  setTimeout(()=>alertBox.style.display='none',1500);
}
window.onclick=e=>{if(e.target===modal)closeModal();}
</script>
</body>
</html>
