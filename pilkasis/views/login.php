<!DOCTYPE html>
<html>
<head>
    <title>Login Pilkasis</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
<div class="login-container">
    <div class="login-brand">
        <h1>Login Session</h1>
        <div class="brand-icon">★</div>
    </div>
    <div class="login-form-wrapper">
        <h2>Login</h2>
        <?php if (isset($error)) echo '<p class="error">'.$error.'</p>'; ?>
        <form method="post" action="index.php?action=login" class="login-form">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn-primary">Login</button>
        </form>
    </div>
</div>
</body>
</html>
