<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Jika belum ada user, buat default admin dengan password 'admin'
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
$row = mysqli_fetch_assoc($res);
if ($row['c'] == 0) {
    $pw = password_hash('admin', PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (username,password,role) VALUES ('admin','".mysqli_real_escape_string($conn,$pw)."','admin')");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='".mysqli_real_escape_string($conn,$username)."' LIMIT 1");
    if ($q && $u = mysqli_fetch_assoc($q)){
        if (password_verify($password, $u['password'])){
            $_SESSION['user'] = ['id'=>$u['id_user'],'username'=>$u['username'],'role'=>$u['role']];
            header('Location: ../index.php'); exit;
        }
    }
    $err = 'Login gagal';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/custom.css">
  <title>Login - Aplikasi Antrian</title>
  <style>
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-wrapper {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0;
      max-width: 800px;
      width: 100%;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,0.7);
    }
    .login-sidebar {
      background: linear-gradient(135deg, #667eea 0%, #d32f2f 50%, #ff1744 100%);
      padding: 60px 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: white;
    }
    .login-sidebar h3 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 30px;
    }
    .login-sidebar-icon {
      font-size: 4rem;
      margin-bottom: 20px;
    }
    .login-form {
      background-color: rgba(26, 26, 46, 0.9);
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .login-form h2 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 30px;
      color: white;
    }
    @media (max-width: 768px) {
      .login-wrapper {
        grid-template-columns: 1fr;
      }
      .login-sidebar {
        padding: 40px 30px;
      }
      .login-form {
        padding: 40px;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-wrapper">
      <div class="login-sidebar">
        <div class="login-sidebar-icon">✦</div>
        <h3>Login Session</h3>
        <p>Masuk sebagai Petugas atau Admin</p>
      </div>
      <div class="login-form">
        <h2>Login</h2>
        <?php if(!empty($err)): ?><div class="alert alert-danger"><?php echo $err;?></div><?php endif;?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username :</label>
            <input name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password :</label>
            <input name="password" type="password" class="form-control" required>
          </div>
          <button class="btn btn-primary btn-lg">Login</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
