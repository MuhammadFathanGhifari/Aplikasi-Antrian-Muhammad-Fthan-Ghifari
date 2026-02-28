<?php
require_once __DIR__ . '/../config/Database.php';

$db = Database::getConnection();

// create tables
$db->exec(
"CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    status_memilih TINYINT DEFAULT 0
) ENGINE=InnoDB;"
);

$db->exec(
"CREATE TABLE IF NOT EXISTS kandidat (
    id_kandidat INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    foto VARCHAR(255),
    visi TEXT,
    misi TEXT
) ENGINE=InnoDB;"
);

$db->exec(
"CREATE TABLE IF NOT EXISTS voting (
    id_voting INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_kandidat INT NOT NULL,
    waktu_vote DATETIME,
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_kandidat) REFERENCES kandidat(id_kandidat)
) ENGINE=InnoDB;"
);

// insert default users
$passAdmin = password_hash('admin123', PASSWORD_DEFAULT);
$passSiswa = password_hash('siswa123', PASSWORD_DEFAULT);
$stmt = $db->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?,?,?)");
$stmt->execute(['admin', $passAdmin, 'admin']);
$stmt->execute(['siswa1', $passSiswa, 'siswa']);

// insert sample candidates
$stmt2 = $db->prepare("INSERT IGNORE INTO kandidat (nama) VALUES (?)");
$stmt2->execute(['Calon A']);
$stmt2->execute(['Calon B']);

echo "Seeding complete\n";
