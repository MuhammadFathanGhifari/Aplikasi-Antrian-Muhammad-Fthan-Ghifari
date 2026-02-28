<!DOCTYPE html>
<html>
<head>
    <title>Voting</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h2>Voting</h2>
<?php if (isset($error)) echo '<p style="color:red;">'.$error.'</p>'; ?>
<form method="post" action="index.php?action=vote">
    <?php if (!empty($kandidatList) && is_array($kandidatList)): ?>
        <?php foreach ($kandidatList as $k): ?>
            <label class="candidate-option">
                <input type="radio" name="kandidat" value="<?php echo htmlspecialchars($k['id_kandidat']); ?>" required>
                <?php echo htmlspecialchars($k['nama']); ?>
            </label><br>
        <?php endforeach; ?>
        <button type="submit" class="btn-primary">Pilih</button>
    <?php else: ?>
        <p>Tidak ada kandidat tersedia.</p>
    <?php endif; ?>
</form>
</body>
</html>