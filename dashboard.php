<?php
// dashboard.php
session_start();

// Jika belum login, redirect ke login.php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Dashboard - Aplikasi Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>Ini adalah halaman dashboard yang hanya dapat diakses pengguna yang sudah login.</p>
    <p>User ID: <?php echo htmlspecialchars($_SESSION['user_id']); ?></p>
    <p><a href="logout.php">Logout</a></p>
</div>
</body>
</html>
