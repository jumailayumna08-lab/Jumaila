<?php
// index.php
include 'connect.php';

// Ambil data destinasi dari database
$sql = "SELECT * FROM wisata";
$result = $mysqli->query($sql);
$destinations = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $destinations[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wisata Alam Jawa Timur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {font-family: Arial, sans-serif; margin:0; background:#f4f4f4;}
        header {background:#2e7d32; color:white; padding:15px 0;}
        .container {width:90%; margin:auto;}
        nav ul {list-style:none; display:flex; gap:20px;}
        nav a {color:white; text-decoration:none; font-weight:bold;}
        .hero {text-align:center; padding:50px 0; background:linear-gradient(135deg,#4caf50,#81c784); color:white;}
        .hero .btn {background:white; color:#2e7d32; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:bold;}
        .destinations {padding:40px 0;}
        .destination-grid {display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:20px;}
        .destination-card {background:white; border-radius:10px; overflow:hidden; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        .destination-img {width:100%; height:180px; object-fit:cover;}
        .destination-info {padding:15px;}
        .destination-info h3 {margin:0 0 10px;}
        .btn-detail {display:inline-block; margin-top:10px; padding:8px 12px; background:#2e7d32; color:white; text-decoration:none; border-radius:5px;}
        footer {background:#1b5e20; color:white; padding:30px 0; margin-top:40px;}
        footer ul {list-style:none; padding:0;}
        footer a {color:#a5d6a7; text-decoration:none;}
        .footer-content {display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px;}
        .footer-bottom {text-align:center; margin-top:20px; border-top:1px solid rgba(255,255,255,0.2); padding-top:10px; color:#c8e6c9;}
    </style>
</head>
<body>
<header>
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h1><i class="fas fa-mountain"></i> Wisata Alam Jatim</h1>
            <nav>
                <ul>
                    <li><a href="#">Beranda</a></li>
                    <li><a href="#destinations">Destinasi</a></li>
                    <li><a href="#">Tentang</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>

<section class="hero">
    <div class="container">
        <h1>Jelajahi Keindahan Alam Jawa Timur</h1>
        <p>Temukan destinasi wisata terbaik dengan pemandangan menakjubkan!</p>
        <a href="#destinations" class="btn">Lihat Destinasi</a>
    </div>
</section>

<section class="destinations" id="destinations">
    <div class="container">
        <h2 style="text-align:center;">Destinasi Wisata Populer</h2>
        <div class="destination-grid">
            <?php if(count($destinations) > 0): ?>
                <?php foreach($destinations as $d): ?>
                    <div class="destination-card">
                        <img src="<?php echo htmlspecialchars($d['dokumentasi']); ?>" class="destination-img" alt="<?php echo htmlspecialchars($d['nama_wisata']); ?>">
                        <div class="destination-info">
                            <h3><?php echo htmlspecialchars($d['nama_wisata']); ?></h3>
                            <p><?php echo substr(htmlspecialchars($d['deskripsi']),0,100); ?>...</p>
                            <a href="coba1.php?id_wisata=<?php echo $d['id_wisata']; ?>" class="btn-detail">Lihat Detail</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center;">Belum ada destinasi wisata tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer>
    <div class="container footer-content">
        <div>
            <h3>Tentang Kami</h3>
            <p>Kami menyediakan informasi destinasi wisata alam di Jawa Timur.</p>
        </div>
        <div>
            <h3>Kontak</h3>
            <p><i class="fas fa-phone"></i> 0812-3456-7890</p>
            <p><i class="fas fa-envelope"></i> info@wisatajatim.com</p>
        </div>
        <div>
            <h3>Link Cepat</h3>
            <ul>
                <li><a href="#">Beranda</a></li>
                <li><a href="#destinations">Destinasi</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">&copy; 2025 Wisata Alam Jatim</div>
</footer>
</body>
</html>

<?php $mysqli->close(); ?>
