<?php
// login.php
session_start();
if (isset($_SESSION['admin_nama'])) {
    header('Location: berhasil.php');
    exit;
}
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Admin - Sistem Manajemen Wisata</title>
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
    --error: #f44336;
  }

  /* LATAR DAN TATA LETAK UTAMA */
  body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); /* Gradien hijau alam */
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      margin: 0;
      position: relative;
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
          radial-gradient(circle at 10% 20%, rgba(76, 175, 80, 0.1) 0%, transparent 20%),
          radial-gradient(circle at 90% 80%, rgba(255, 152, 0, 0.1) 0%, transparent 20%),
          radial-gradient(circle at 50% 50%, rgba(33, 150, 243, 0.05) 0%, transparent 30%);
      z-index: -1;
  }

  /* ANIMASI */
  @keyframes slideUp {
      0% { transform: translateY(100px); opacity: 0; }
      100% { transform: translateY(0); opacity: 1; }
  }

  @keyframes float {
      0% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0); }
  }

  @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
  }

  .login-wrapper {
      animation: slideUp 1.2s ease-out, float 6s ease-in-out infinite 1.5s;
  }

  /* KOTAK LOGIN */
  .login-box {
      background: var(--white);
      padding: 40px 35px;
      width: 380px;
      border-radius: 20px;
      box-shadow: 0 15px 35px var(--shadow);
      border: 1px solid rgba(76, 175, 80, 0.2);
      text-align: center;
      position: relative;
      overflow: hidden;
  }

  /* DEKORASI ALAM PADA KOTAK LOGIN */
  .login-box::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
  }

  .login-box::after {
      content: "";
      position: absolute;
      bottom: 0;
      right: 0;
      width: 100px;
      height: 100px;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="%234caf50" opacity="0.1" d="M50,10 C70,10 90,30 90,50 C90,70 70,90 50,90 C30,90 10,70 10,50 C10,30 30,10 50,10 Z"/></svg>') no-repeat;
      background-size: contain;
      z-index: 0;
  }

  /* JUDUL */
  h2 {
      color: var(--primary);
      margin-bottom: 25px;
      font-size: 28px;
      font-weight: 600;
      position: relative;
      display: inline-block;
  }

  h2::after {
      content: "";
      position: absolute;
      bottom: -8px;
      left: 25%;
      width: 50%;
      height: 3px;
      background: linear-gradient(90deg, transparent, var(--secondary), transparent);
  }

  /* ICON WISATA */
  .icon-container {
      margin-bottom: 20px;
  }

  .icon-container svg {
      width: 80px;
      height: 80px;
      fill: var(--primary);
      opacity: 0.8;
  }

  /* FORM LOGIN */
  form {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 100%;
      position: relative;
      z-index: 1;
  }

  .input-group {
      width: 100%;
      margin-bottom: 20px;
      position: relative;
  }

  label {
      align-self: flex-start;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 8px;
      margin-left: 5px;
      display: block;
      font-size: 14px;
  }

  input {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 5px;
      border: 2px solid #c8e6c9;
      border-radius: 10px;
      font-size: 15px;
      transition: all 0.3s;
      box-sizing: border-box;
      background-color: #f9fffa;
  }

  input:focus {
      border-color: var(--primary-light);
      box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
      outline: none;
      background-color: var(--white);
  }

  /* ICON INPUT */
  .input-icon {
      position: absolute;
      right: 15px;
      top: 38px;
      color: var(--primary-light);
  }

  /* TOMBOL LOGIN */
  button {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      border: none;
      border-radius: 10px;
      color: white;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      box-shadow: 0 4px 15px var(--shadow);
      margin-top: 10px;
      position: relative;
      overflow: hidden;
  }

  button::before {
      content: "";
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: 0.5s;
  }

  button:hover {
      background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
      box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
      transform: translateY(-3px);
  }

  button:hover::before {
      left: 100%;
  }

  button:active {
      transform: translateY(-1px);
  }

  /* PESAN ERROR */
  .err {
      color: var(--error);
      font-size: 14px;
      margin-bottom: 15px;
      padding: 10px;
      background-color: #ffebee;
      border-radius: 8px;
      border-left: 4px solid var(--error);
      width: 100%;
      box-sizing: border-box;
      text-align: left;
  }

  /* FOOTER */
  .footer {
      margin-top: 25px;
      font-size: 12px;
      color: var(--text-light);
  }

  /* RESPONSIVE */
  @media (max-width: 480px) {
      .login-box {
          width: 90%;
          padding: 30px 25px;
      }
      
      h2 {
          font-size: 24px;
      }
  }
</style>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-box">
      <div class="icon-container">
        <!-- Icon objek wisata (pohon dan gunung) -->
        <svg viewBox="0 0 100 100">
          <path d="M50,10 L60,30 L70,20 L80,40 L90,25 L95,50 L85,65 L75,55 L65,70 L55,60 L45,75 L35,65 L25,80 L15,65 L5,50 L10,25 L20,40 L30,20 L40,30 Z"/>
          <circle cx="30" cy="40" r="5" fill="#4caf50"/>
          <circle cx="50" cy="35" r="7" fill="#4caf50"/>
          <circle cx="70" cy="40" r="5" fill="#4caf50"/>
        </svg>
      </div>
      
      <h2>Login Admin Wisata</h2>
      
      <?php if($error): ?>
        <div class="err"><?= $error ?></div>
      <?php endif; ?>

      <form action="logindb.php" method="post">
        <div class="input-group">
          <label for="nama_adm">Nama Pengguna</label>
          <input type="text" id="nama_adm" name="nama_adm" required autofocus placeholder="Masukkan nama pengguna">
          <div class="input-icon">👤</div>
        </div>

        <div class="input-group">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi">
        </div>

        <button type="submit">Masuk ke Sistem</button>
      </form>
      
      <div class="footer">
        &copy; <?= date('Y') ?> Sistem Manajemen Objek Wisata
      </div>
    </div>
  </div>
</body>
</html>