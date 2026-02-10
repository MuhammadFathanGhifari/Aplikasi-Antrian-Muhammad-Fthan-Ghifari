<?php
session_start();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/custom.css">
  <title>Aplikasi Antrian - Home</title>
  <style>
    .hero-section {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 40px 20px;
    }
    .hero-title {
      font-size: 4rem;
      font-weight: 700;
      margin-bottom: 60px;
      text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin-bottom: 60px;
      width: 100%;
      max-width: 1000px;
    }
    .feature-card {
      padding: 40px 30px;
      text-align: center;
      min-height: 200px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .feature-card h4 {
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 15px;
    }
    .footer-info {
      position: fixed;
      bottom: 0;
      width: 100%;
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 20px;
      padding: 20px;
      text-align: center;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="hero-section">
    <h1 class="hero-title">⚙️ Aplikasi Antrian</h1>
    
    <div class="feature-grid">
      <div class="gradient-card feature-card">
        <h4>Pengunjung - Ambil nomor</h4>
        <p style="margin-bottom: 15px;">Ambil nomor antrian dengan mudah</p>
        <a class="btn btn-light btn-sm" href="pengunjung/ambil_antrian.php" style="align-self: center;">Buka</a>
      </div>
      
      <div class="gradient-card feature-card">
        <h4>Petugas/Admin</h4>
        <p style="margin-bottom: 15px;">Kelola dan panggil antrian</p>
        <a class="btn btn-light btn-sm" href="auth/login.php" style="align-self: center;">Login</a>
      </div>
      
      <div class="gradient-card feature-card">
        <h4>Tampilan Display</h4>
        <p style="margin-bottom: 15px;">Lihat nomor yang dipanggil</p>
        <a class="btn btn-light btn-sm" href="display/index.php" style="align-self: center;">Buka</a>
      </div>
    </div>

    <?php if(!empty($_SESSION['user'])): ?>
      <div class="dark-card" style="padding: 30px; max-width: 400px; margin-top: 30px;">
        <p style="margin-bottom: 15px;"><strong>Login sebagai:</strong> <?php echo htmlspecialchars($_SESSION['user']['username']); ?></p>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
          <a class="btn btn-sm btn-danger" href="auth/logout.php">Logout</a>
          <?php if($_SESSION['user']['role']==='admin'): ?>
            <a class="btn btn-sm btn-primary" href="admin/loket.php">Kelola Loket</a>
          <?php endif; ?>
          <a class="btn btn-sm btn-primary" href="petugas/panggil.php">Petugas - Panggil</a>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <div class="footer-info">
    <div>Fathan Ghifari</div>
    <div>-</div>
    <div>Muhammad Fathan Ghifari</div>
  </div>
</body>
</html>
