<?php
session_start();
if (!isset($_SESSION['nama_adm'])) {
    header("Location: login.php");
    exit;
}

// Koneksi ke database
require_once 'db_connect.php';

// Ambil data wisata
$result = mysqli_query($mysqli, "SELECT * FROM wisata");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Sistem Manajemen Wisata</title>
<style>
:root {
  --primary: #2c7a4d;
  --primary-light: #3a9e5f;
  --secondary: #f39c12;
  --light: #f8f9fa;
  --dark: #343a40;
  --gray: #6c757d;
  --danger: #e74c3c;
  --card-bg: rgba(255, 255, 255, 0.95);
  --shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('backgroundlogin.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
  color: #333;
  line-height: 1.6;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
  flex: 1;
}

/* Header & Navigation */
header {
  background-color: rgba(44, 122, 77, 0.95);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  padding: 15px 0;
  position: sticky;
  top: 0;
  z-index: 100;
  backdrop-filter: blur(10px);
}

nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 20px;
}

.logo {
  display: flex;
  align-items: center;
}

.logo h1 {
  color: white;
  font-size: 1.8rem;
  margin-left: 10px;
  font-weight: 700;
}

.logo-icon {
  font-size: 2rem;
}

.nav-links {
  display: flex;
  list-style: none;
  align-items: center;
}

.nav-links li {
  margin-left: 25px;
}

.nav-links a {
  color: white;
  text-decoration: none;
  font-weight: 600;
  padding: 8px 15px;
  border-radius: 4px;
  transition: all 0.3s ease;
  position: relative;
}

.nav-links a::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0;
  height: 2px;
  background-color: var(--secondary);
  transition: width 0.3s ease;
}

.nav-links a:hover::after {
  width: 100%;
}

.nav-links a:hover {
  color: white;
}

.nav-links a.active {
  background-color: var(--secondary);
}

/* Tombol khusus di navbar */
.nav-links a.nav-btn {
  background-color: var(--secondary);
  border-radius: 5px;
  padding: 8px 15px;
  color: white;
  transition: 0.3s;
}

.nav-links a.nav-btn:hover {
  background-color: #e67e22;
}

/* Welcome Section */
.welcome-section {
  background-color: var(--card-bg);
  border-radius: 15px;
  padding: 30px;
  margin: 30px 0;
  text-align: center;
  box-shadow: var(--shadow);
  border-left: 5px solid var(--secondary);
}

.welcome-section h1 {
  color: var(--primary);
  margin-bottom: 10px;
  font-size: 2.2rem;
}

.welcome-section p {
  color: var(--gray);
  font-size: 1.1rem;
}

/* Dashboard Cards */
.dashboard-cards {
  display: flex;
  gap: 25px;
  justify-content: center;
  align-items: stretch;
  flex-wrap: wrap;
  margin: 30px 0;
}

.card {
  background-color: var(--card-bg);
  border-radius: 15px;
  box-shadow: var(--shadow);
  transition: all 0.3s ease;
  flex: 1 1 250px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 5px;
  background: linear-gradient(to right, var(--primary), var(--secondary));
}

.card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.card-image {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-bottom: 3px solid var(--primary-light);
}

.card-content {
  padding: 20px;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.card h3 {
  color: var(--dark);
  margin-bottom: 10px;
  font-size: 1.3rem;
}

.card p {
  color: var(--gray);
  margin-bottom: 20px;
  line-height: 1.5;
  flex: 1;
}

.btn {
  display: inline-block;
  background-color: var(--primary);
  color: white;
  padding: 10px 20px;
  border-radius: 5px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
  border: none;
  cursor: pointer;
}

.btn:hover {
  background-color: var(--primary-light);
  text-decoration: none;
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

/* Default image styling */
.default-image {
  width: 100%;
  height: 180px;
  background: linear-gradient(135deg, var(--primary-light), var(--primary));
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 3rem;
}

/* Footer */
footer {
  background-color: rgba(44, 122, 77, 0.9);
  color: white;
  text-align: center;
  padding: 20px;
  margin-top: 40px;
  border-radius: 15px 15px 0 0;
  backdrop-filter: blur(10px);
}

/* Responsive */
@media (max-width: 768px) {
  nav {
    flex-direction: column;
  }

  .nav-links {
    margin-top: 15px;
    flex-wrap: wrap;
    justify-content: center;
  }

  .nav-links li {
    margin: 5px;
  }

  .welcome-section h1 {
    font-size: 1.8rem;
  }

  .dashboard-cards {
    flex-direction: column;
  }
}
</style>
</head>
<body>
<header>
  <nav>
    <div class="logo">
      <span class="logo-icon">🏞️</span>
      <h1>Admin Wisata</h1>
    </div>
    <ul class="nav-links">
      <li><a href="index.php" class="active">Dashboard</a></li>
      <li><a href="edit.php" class="nav-btn">Kelola Wisata</a></li>
      <li><a href="pemesanan.php">Pemesanan Tiket</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>
</header>

<div class="container">
  <div class="welcome-section">
    <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_adm']); ?>!</h1>
    <p>Kelola destinasi wisata dan pemesanan tiket dengan mudah</p>
  </div>

  <div class="dashboard-cards">
    <div class="card">
      <div class="default-image">📍</div>
      <div class="card-content">
        <h3>Kelola Wisata</h3>
        <p>Tambah, edit, atau hapus destinasi wisata</p>
        <a href="edit.php" class="btn">Kelola Wisata</a>
      </div>
    </div>
    
    <div class="card">
      <div class="default-image">🎫</div>
      <div class="card-content">
        <h3>Pemesanan Tiket</h3>
        <p>Lihat dan kelola pemesanan tiket wisata</p>
        <a href="pemesanan.php" class="btn">Kelola Pemesanan</a>
      </div>
    </div>
    
    <div class="card">
      <div class="default-image">📊</div>
      <div class="card-content">
        <h3>Laporan</h3>
        <p>Lihat laporan dan statistik pengunjung</p>
        <a href="#" class="btn">Lihat Laporan</a>
      </div>
    </div>
  </div>

  <h2 class="section-title">Destinasi Wisata</h2>
  
  <div class="dashboard-cards">
  <?php if(mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <div class="card">
        <?php if(!empty($row['dokumentasi'])): ?>
          <img src="<?php echo '/' . htmlspecialchars($row['dokumentasi']); ?>" 
               alt="<?php echo htmlspecialchars($row['nama_wisata']); ?>" 
               class="card-image">
        <?php else: ?>
          <div class="no-image" 
               style="display:flex;justify-content:center;align-items:center;
                      height:200px;background:#eee;color:#666;border-radius:10px;">
            Gambar Tidak Tersedia
          </div>
        <?php endif; ?>

        <div class="card-content">
          <h3><?php echo htmlspecialchars($row['nama_wisata']); ?></h3>
          <p><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 80)); ?>...</p>
          <a href="edit.php?id=<?php echo $row['id_wisata']; ?>" class="btn">Edit Wisata</a>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="card" style="grid-column: 1 / -1; text-align: center;">
      <div class="no-image" 
           style="display:flex;justify-content:center;align-items:center;
                  height:200px;background:#eee;color:#666;border-radius:10px;">
        ⚠️
      </div>
      <div class="card-content">
        <h3>Belum Ada Destinasi Wisata</h3>
        <p>Silakan tambahkan destinasi wisata pertama Anda</p>
        <a href="edit.php" class="btn">Tambah Wisata</a>
      </div>
    </div>
  <?php endif; ?>
  </div>
</div>

<footer>
  <p>&copy; <?php echo date('Y'); ?> Sistem Manajemen Wisata. All rights reserved.</p>
</footer>
</body>
</html>
