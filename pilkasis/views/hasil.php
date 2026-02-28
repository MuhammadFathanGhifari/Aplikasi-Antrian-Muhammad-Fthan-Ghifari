<!DOCTYPE html>
<html>
<head>
    <title>Hasil Voting</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h2>Hasil Voting</h2>
<table border="1">
    <tr><th>Kandidat</th><th>Suara</th></tr>
    <?php foreach ($results as $r): ?>
        <tr>
            <td><?php echo htmlspecialchars($r['nama']); ?></td>
            <td><?php echo $r['votes']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<p><a href="index.php?action=dashboard">Kembali</a></p>
</body>
</html>