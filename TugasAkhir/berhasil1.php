<?php
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['nama_adm'])) {
    header('Location: login.php?error=' . urlencode('Silakan login terlebih dahulu.'));
    exit;
}

// Ambil nama admin dari session
$nama = htmlspecialchars($_SESSION['nama_adm']);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Berhasil Login - Sistem Manajemen Wisata</title>
<style>
  /* VARIABEL WARNA WISATA */
  :root {
    --primary: #2e7d32;      /* Hijau alam */
    --primary-light: #4caf50;
    --primary-dark: #1b5e20;
    --secondary: #ff9800;    /* Oranye matahari terbenam */
    --accent: #2196f3;       /* Biru langit */
    --text: #333333;
    --text-light: #666666;
    --background: #f5f9f2;   /* Hijau sangat muda */
    --white: #ffffff;
    --shadow: rgba(46, 125, 50, 0.2);
    --success: #4caf50;
  }

  /* STYLING UTAMA */
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;
  }

  /* EFEK LATAR ALAM */
  body::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(76, 175, 80, 0.1) 0%, transparent 25%),
        radial-gradient(circle at 80% 20%, rgba(255, 152, 0, 0.1) 0%, transparent 25%),
        radial-gradient(circle at 40% 40%, rgba(33, 150, 243, 0.05) 0%, transparent 30%);
    z-index: -1;
  }

  /* KOTAK UTAMA */
  .wrap {
    max-width: 700px;
    margin: 20px;
    background: var(--white);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px var(--shadow);
    text-align: center;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(76, 175, 80, 0.2);
    animation: slideUp 1s ease-out;
  }

  /* DEKORASI ALAM PADA KOTAK */
  .wrap::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
  }

  .wrap::after {
    content: "";
    position: absolute;
    bottom: -30px;
    right: -30px;
    width: 150px;
    height: 150px;
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="%234caf50" opacity="0.1" d="M50,10 C70,10 90,30 90,50 C90,70 70,90 50,90 C30,90 10,70 10,50 C10,30 30,10 50,10 Z"/></svg>') no-repeat;
    background-size: contain;
    z-index: 0;
  }

  /* ANIMASI */
  @keyframes slideUp {
    0% { transform: translateY(50px); opacity: 0; }
    100% { transform: translateY(0); opacity: 1; }
  }

  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
  }

  @keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0); }
  }

  /* ICON SUKSES */
  .success-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: pulse 2s infinite, float 4s ease-in-out infinite;
    box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
  }

  .success-icon svg {
    width: 50px;
    height: 50px;
    fill: white;
  }

  /* JUDUL */
  h1 {
    color: var(--primary);
    margin-bottom: 15px;
    font-size: 32px;
    font-weight: 600;
    position: relative;
    display: inline-block;
  }

  h1::after {
    content: "";
    position: absolute;
    bottom: -8px;
    left: 25%;
    width: 50%;
    height: 3px;
    background: linear-gradient(90deg, transparent, var(--secondary), transparent);
  }

  /* TEKS */
  p {
    color: var(--text);
    font-size: 18px;
    line-height: 1.6;
    margin-bottom: 30px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
  }

  /* TOMBOL */
  .button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-top: 20px;
    padding: 14px 30px;
    border-radius: 10px;
    text-decoration: none;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: white;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s;
    box-shadow: 0 4px 15px var(--shadow);
    position: relative;
    overflow: hidden;
    z-index: 1;
  }

  .button::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: 0.5s;
    z-index: -1;
  }

  .button:hover {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
    box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
    transform: translateY(-3px);
    color: white;
  }

  .button:hover::before {
    left: 100%;
  }

  .button:active {
    transform: translateY(-1px);
  }

  /* ICON PANAH PADA TOMBOL */
  .button svg {
    width: 20px;
    height: 20px;
    margin-left: 8px;
    fill: white;
    transition: transform 0.3s;
  }

  .button:hover svg {
    transform: translateX(5px);
  }

  /* FOOTER */
  .footer {
    margin-top: 40px;
    font-size: 12px;
    color: var(--text-light);
    border-top: 1px solid rgba(0,0,0,0.1);
    padding-top: 15px;
  }

  /* RESPONSIVE */
  @media (max-width: 600px) {
    .wrap {
      padding: 30px 20px;
      margin: 15px;
    }
    
    h1 {
      font-size: 26px;
    }
    
    p {
      font-size: 16px;
    }
    
    .success-icon {
      width: 80px;
      height: 80px;
    }
    
    .success-icon svg {
      width: 40px;
      height: 40px;
    }
  }
</style>
</head>
<body>
  <div class="wrap">
    <!-- Icon Sukses -->
    <div class="success-icon">
      <svg viewBox="0 0 24 24">
        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
      </svg>
    </div>
    
    <h1>Selamat datang, <?= $nama ?>!</h1>
    <p>Anda berhasil login sebagai administrator sistem manajemen objek wisata. Sekarang Anda dapat mengelola data wisata, pengunjung, dan konten website.</p>
    
    <a class="button" href="index.php">
      Lanjutkan ke Dashboard
      <svg viewBox="0 0 24 24">
        <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
      </svg>
    </a>
    
    <div class="footer"> 
      Login pada: <?= date('d/m/Y H:i') ?>
    </div>
  </div>
</body>
</html>