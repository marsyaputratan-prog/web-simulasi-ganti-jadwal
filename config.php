<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ganti_jadwal"; // sesuaikan dengan nama database kamu
$port = 3307;            // port custom kamu

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}
?>