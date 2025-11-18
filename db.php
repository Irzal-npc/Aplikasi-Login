<?php
// db.php - koneksi database menggunakan PDO
$host = 'localhost';
$dbname = 'db_login'; // Ubah sesuai nama database Anda
$username = 'root';   // Ubah jika perlu
$password = '';       // Ubah jika perlu

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jangan tunjukkan detail koneksi di produksi
    die("Koneksi database gagal: " . $e->getMessage());
}
