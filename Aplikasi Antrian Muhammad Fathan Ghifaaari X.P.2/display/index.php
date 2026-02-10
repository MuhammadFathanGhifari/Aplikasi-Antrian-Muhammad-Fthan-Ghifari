<?php
require_once __DIR__ . '/../config/koneksi.php';

$lokets = mysqli_query($conn, "SELECT * FROM loket ORDER BY id_loket");

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/custom.css">
  <title>Display Antrian</title>
  <style>
    .display-container {
      min-height: 100vh;
      padding: 40px 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .display-title {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 60px;
      color: white;
    }
    .loket-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }
    .loket-card {
      border-radius: 25px;
      padding: 50px 30px;
      text-align: center;
      min-height: 300px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      font-weight: 500;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6);
      transition: transform 0.3s ease;
    }
    .loket-card:hover {
      transform: scale(1.02);
    }
    .loket-card h3 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 20px;
      color: white;
    }
    .loket-icon {
      font-size: 3rem;
      margin-bottom: 15px;
      opacity: 0.9;
    }
    .loket-number {
      font-size: 3.5rem;
      font-weight: 700;
      margin: 25px 0;
      letter-spacing: 4px;
      color: white;
    }
    .loket-code {
      font-size: 1rem;
      margin-top: 15px;
      opacity: 0.9;
    }
    .loket-card.inactive {
      background-color: rgba(26, 26, 46, 0.8);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
  </style>
  <script>
    // Auto refresh every 5 seconds
    setInterval(()=> location.reload(), 5000);
  </script>
</head>
<body>
  <div class="display-container">
    <h1 class="display-title">📺 Display Antrian</h1>
    <div class="loket-grid">
      <?php 
        $loketArray = mysqli_fetch_all($lokets, MYSQLI_ASSOC);
        foreach($loketArray as $lk):
          $id = $lk['id_loket'];
          $cur = mysqli_query($conn, "SELECT nomor_antrian FROM antrian WHERE id_loket=$id AND status='dipanggil' ORDER BY waktu_panggil DESC LIMIT 1");
          $currow = mysqli_fetch_assoc($cur);
          $hasNumber = !empty($currow['nomor_antrian']);
      ?>
        <div class="loket-card <?php echo $hasNumber ? 'gradient-card-red' : 'loket-card inactive'; ?>">
          <h3><?php echo htmlspecialchars($lk['nama_loket']);?></h3>
          <div class="loket-icon">✦</div>
          <div class="loket-number"><?php echo $currow['nomor_antrian'] ?? '-';?></div>
          <div class="loket-code">Loket: <?php echo htmlspecialchars($lk['kode_loket']);?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>
