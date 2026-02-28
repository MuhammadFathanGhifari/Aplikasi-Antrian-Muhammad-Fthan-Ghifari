<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-body">
<header class="app-header">
    <div class="logo">Pilkasis</div>
    <nav class="main-nav">
        <a href="index.php?action=dashboard" class="nav-link active">Dashboard</a>
        <a href="index.php?action=hasil" class="nav-link">Hasil</a>
        <a href="index.php?action=logout" class="nav-link logout">Logout</a>
    </nav>
</header>
<main class="dashboard-content">
    <h2>Halo, <?php echo htmlspecialchars($_SESSION['user']['username']); ?> (<?php echo htmlspecialchars($_SESSION['user']['role']); ?>)</h2>
    <section class="candidate-list">
        <?php foreach ($kandidatList as $k): ?>
            <div class="candidate-card">
                <div class="candidate-name"><?php echo htmlspecialchars($k['nama']); ?></div>
            </div>
        <?php endforeach; ?>
    </section>
    <div class="actions">
        <a href="index.php?action=vote" class="btn-primary">Mulai Voting</a>
        <a href="index.php?action=hasil" class="btn-secondary">Lihat Hasil</a>
    </div>
</main>
</body>
</html>
