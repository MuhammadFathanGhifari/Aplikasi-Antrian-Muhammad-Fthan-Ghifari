<?php
// config/koneksi.php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'webpro_antrian';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die('Database connection error: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

// helper: redirect
function redirect($url){ header('Location: '.$url); exit; }
