<?php
require_once __DIR__ . '/../config/koneksi.php';

$loket_res = mysqli_query($conn, "SELECT * FROM loket ORDER BY id_loket ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id_loket = intval($_POST['id_loket']);
    $today = date('Y-m-d');

    // simple transaction to avoid duplicate numbers
    mysqli_begin_transaction($conn);
    $lk = mysqli_query($conn, "SELECT kode_loket FROM loket WHERE id_loket=$id_loket LIMIT 1");
    $krow = mysqli_fetch_assoc($lk);
    $kode = $krow['kode_loket'] ?? 'X';

    $countRes = mysqli_query($conn, "SELECT COUNT(*) as c FROM antrian WHERE tanggal='$today' AND id_loket=$id_loket");
    $cnt = mysqli_fetch_assoc($countRes)['c'] ?? 0;
    $next = $cnt + 1;
    $nomor = $kode . sprintf('%03d', $next);

    $stmt = sprintf("INSERT INTO antrian (nomor_antrian,id_loket,tanggal,status) VALUES ('%s',%d,'%s','menunggu')",
        mysqli_real_escape_string($conn, $nomor), $id_loket, $today);
    mysqli_query($conn, $stmt);
    mysqli_commit($conn);

    $ticket = $nomor;
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/custom.css">
  <title>Ambil Antrian</title>
  <style>
    .visitor-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .visitor-wrapper {
      width: 100%;
      max-width: 1000px;
    }
    .page-title {
      text-align: center;
      margin-bottom: 50px;
      font-size: 2.5rem;
      font-weight: 700;
    }
    .content-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
      margin-bottom: 40px;
    }
    .ticket-section {
      background-color: rgba(26, 26, 46, 0.8);
      padding: 40px;
      border-radius: 20px;
      text-align: center;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .ticket-section h3 {
      font-size: 1.3rem;
      margin-bottom: 20px;
      color: rgba(255, 255, 255, 0.9);
    }
    .ticket-number {
      font-size: 3.5rem;
      font-weight: 700;
      letter-spacing: 8px;
      color: #667eea;
      margin: 30px 0;
    }
    .ticket-info {
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.95rem;
    }
    .message-section {
      background: linear-gradient(135deg, #667eea 0%, #d32f2f 50%, #ff1744 100%);
      padding: 40px;
      border-radius: 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      min-height: 250px;
      color: white;
    }
    .message-section h2 {
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 20px;
    }
    .form-section {
      background-color: rgba(26, 26, 46, 0.8);
      padding: 40px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .form-section h3 {
      margin-bottom: 25px;
      color: white;
    }
    .button-group {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }
    @media (max-width: 768px) {
      .content-grid {
        grid-template-columns: 1fr;
      }
      .page-title {
        font-size: 1.8rem;
      }
      .ticket-number {
        font-size: 2.5rem;
      }
      .message-section h2 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>
  <div class="visitor-container">
    <div class="visitor-wrapper">
      <h1 class="page-title">⚙️ Ambil Antrian(pengunjung)</h1>
      
      <?php if(!empty($ticket)): ?>
        <div class="content-grid">
          <div class="ticket-section">
            <h3>Nomor Antrian</h3>
            <div class="ticket-number"><?php echo $ticket;?></div>
            <div class="ticket-info">Kesabaran anda dalam mmegantri membantu kami bekerja dengan Maksimal</div>
          </div>
          <div class="message-section">
            <h2>Silahkan Menunggu!</h2>
          </div>
        </div>
      <?php else: ?>
        <div class="content-grid">
          <div class="form-section">
            <h3>Pilih Loket</h3>
            <form method="post">
              <div class="mb-4">
                <select name="id_loket" class="form-select form-select-lg" required>
                  <option value="">-- Pilih Loket --</option>
                  <?php while($l = mysqli_fetch_assoc($loket_res)): ?>
                    <option value="<?php echo $l['id_loket'];?>"><?php echo htmlspecialchars($l['nama_loket'].' ('.$l['kode_loket'].')'); ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
              <div class="button-group">
                <button class="btn btn-primary btn-lg flex-grow-1">Ambil Nomor</button>
                <a class="btn btn-secondary btn-lg" href="../display/index.php">Lihat Display</a>
              </div>
            </form>
          </div>
          <div class="message-section">
            <h2>Silahkan Menunggu!</h2>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
