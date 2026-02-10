<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (empty($_SESSION['user'])){
    header('Location: ../auth/login.php'); exit;
}

$loket_list = mysqli_query($conn, "SELECT * FROM loket ORDER BY id_loket");
$selected_loket = $_GET['loket'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $action = $_POST['action'] ?? '';
    $loket = intval($_POST['loket']);
    if ($action === 'panggil'){
        // ambil antrian menunggu tertua
        $q = mysqli_query($conn, "SELECT * FROM antrian WHERE status='menunggu' AND id_loket=$loket ORDER BY waktu_ambil ASC LIMIT 1");
        if ($a = mysqli_fetch_assoc($q)){
            mysqli_query($conn, "UPDATE antrian SET status='dipanggil', waktu_panggil=NOW() WHERE id_antrian=".intval($a['id_antrian']));
        }
    } elseif ($action === 'selesai'){
        $id = intval($_POST['id']);
        mysqli_query($conn, "UPDATE antrian SET status='selesai', waktu_selesai=NOW() WHERE id_antrian=$id");
    } elseif ($action === 'lewati'){
        $id = intval($_POST['id']);
        mysqli_query($conn, "UPDATE antrian SET status='lewati' WHERE id_antrian=$id");
    }
}

$loket_id = $selected_loket ? intval($selected_loket) : null;

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/custom.css">
  <title>Petugas - Panggil</title>
  <style>
    .petugas-container {
      min-height: 100vh;
      padding: 40px 20px;
    }
    .control-panel {
      background-color: rgba(26, 26, 46, 0.8);
      padding: 30px;
      border-radius: 15px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      margin-bottom: 40px;
    }
    .display-section {
      background-color: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(240, 147, 251, 0.1) 100%);
      padding: 40px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      margin-bottom: 30px;
    }
    .current-number {
      font-size: 4rem;
      font-weight: 700;
      letter-spacing: 8px;
      color: #667eea;
      text-align: center;
      margin: 30px 0;
      text-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    .queue-list {
      max-height: 400px;
      overflow-y: auto;
    }
    .button-group {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      justify-content: center;
      margin: 20px 0;
    }
    .section-title {
      font-size: 1.4rem;
      font-weight: 700;
      margin: 30px 0 20px 0;
      color: white;
    }
  </style>
</head>
<body>
  <div class="petugas-container">
    <h1 style="margin-bottom: 30px; text-align: center;">⚙️ Petugas/Admin</h1>
    
    <div class="control-panel">
      <label class="form-label" style="font-size: 1.1rem; margin-bottom: 15px;">Pilih Loket :</label>
      <form method="get" class="d-flex gap-2">
        <select name="loket" class="form-select" onchange="this.form.submit()" style="max-width: 300px;">
          <option value="">-- Pilih Loket --</option>
          <?php 
            $all_lokets = mysqli_fetch_all($loket_list, MYSQLI_ASSOC);
            foreach($all_lokets as $lk): 
          ?>
            <option value="<?php echo $lk['id_loket'];?>" <?php if($selected_loket==$lk['id_loket']) echo 'selected';?>><?php echo htmlspecialchars($lk['nama_loket'].' ('.$lk['kode_loket'].')');?></option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <?php if($loket_id): ?>
      <form method="post" style="text-align: center; margin-bottom: 30px;">
        <input type="hidden" name="loket" value="<?php echo $loket_id;?>">
        <button name="action" value="panggil" class="btn btn-primary btn-lg">📢 Panggil Berikutnya</button>
      </form>

      <div class="display-section">
        <h3 class="section-title">Nomor Sedang Dipanggil</h3>
        <?php
          $cur = mysqli_query($conn, "SELECT * FROM antrian WHERE id_loket=$loket_id AND status='dipanggil' ORDER BY waktu_panggil DESC LIMIT 1");
          if ($c = mysqli_fetch_assoc($cur)){
            echo '<div class="current-number">'.$c['nomor_antrian'].'</div>';
            ?>
            <div class="button-group">
              <form method="post" class="d-inline">
                <input type="hidden" name="id" value="<?php echo $c['id_antrian'];?>">
                <button name="action" value="selesai" class="btn btn-success btn-lg">✓ Selesai</button>
              </form>
              <form method="post" class="d-inline">
                <input type="hidden" name="id" value="<?php echo $c['id_antrian'];?>">
                <button name="action" value="lewati" class="btn btn-danger btn-lg">✕ Lewati</button>
              </form>
            </div>
            <?php
          } else {
            echo '<div style="text-align: center; color: rgba(255, 255, 255, 0.7); font-size: 1.1rem; padding: 30px;">Tidak ada yang sedang dipanggil.</div>';
          }
        ?>
      </div>

      <div class="display-section">
        <h3 class="section-title">Antrian Menunggu</h3>
        <div class="queue-list">
          <?php
            $waiting = mysqli_query($conn, "SELECT * FROM antrian WHERE id_loket=$loket_id AND status='menunggu' ORDER BY waktu_ambil ASC LIMIT 20");
            $wait_count = 0;
            echo '<ul class="list-group">';
            while($w = mysqli_fetch_assoc($waiting)){
              $wait_count++;
              echo '<li class="list-group-item">';
              echo '<strong>'.$w['nomor_antrian'].'</strong> <small class="text-muted">('.$wait_count.')</small>';
              echo '<br><small class="text-muted">'. date('H:i', strtotime($w['waktu_ambil'])) .'</small>';
              echo '</li>';
            }
            if($wait_count === 0) {
              echo '<li class="list-group-item" style="text-align: center; color: rgba(255, 255, 255, 0.7);">Tidak ada antrian menunggu</li>';
            }
            echo '</ul>';
          ?>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-info" style="text-align: center; font-size: 1.1rem; padding: 30px;">
        🔔 Pilih loket untuk mulai memanggil antrian.
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
