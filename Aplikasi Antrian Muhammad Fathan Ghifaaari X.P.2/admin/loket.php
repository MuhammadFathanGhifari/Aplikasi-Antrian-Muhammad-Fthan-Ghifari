<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'){
    header('Location: ../auth/login.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kode = mysqli_real_escape_string($conn, $_POST['kode']);
    mysqli_query($conn, "INSERT INTO loket (nama_loket,kode_loket) VALUES ('$nama','$kode')");
}

$loket = mysqli_query($conn, "SELECT * FROM loket ORDER BY id_loket");

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/custom.css">
  <title>Admin - Loket</title>
  <style>
    .admin-container {
      min-height: 100vh;
      padding: 40px 20px;
    }
    .admin-panel {
      background-color: rgba(26, 26, 46, 0.8);
      padding: 40px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      max-width: 800px;
      margin: 0 auto;
    }
    .form-group {
      display: grid;
      grid-template-columns: 1fr 150px 150px;
      gap: 15px;
      margin-bottom: 30px;
      align-items: end;
    }
    .loket-table-container {
      margin-top: 40px;
    }
    .section-title {
      font-size: 1.6rem;
      font-weight: 700;
      margin-bottom: 20px;
      color: white;
    }
  </style>
</head>
<body>
  <div class="admin-container">
    <div class="admin-panel">
      <h1 style="margin-bottom: 40px; text-align: center;">⚙️ Kelola Loket</h1>
      
      <h3 class="section-title">Tambah Loket Baru</h3>
      <form method="post">
        <div class="form-group">
          <input name="nama" class="form-control" placeholder="Nama Loket (contoh: Loket Umum)" required>
          <input name="kode" class="form-control" placeholder="Kode (A,B,C..)" maxlength="5" required>
          <button class="btn btn-primary btn-lg">Tambah</button>
        </div>
      </form>

      <div class="loket-table-container">
        <h3 class="section-title">Daftar Loket</h3>
        <div style="overflow-x: auto;">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Nama Loket</th>
                <th>Kode</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $count = 1;
                while($l = mysqli_fetch_assoc($loket)): 
              ?>
                <tr>
                  <td><?php echo $count++;?></td>
                  <td><?php echo htmlspecialchars($l['nama_loket']);?></td>
                  <td><strong><?php echo htmlspecialchars($l['kode_loket']);?></strong></td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
