<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - WARUGO</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="page">
    <h2>Dashboard Admin</h2>

    <a href="tampil_foto.php" class="btn" style="width:200px; margin:auto;">Lihat Semua Upload Pelanggan</a>

    <div class="logout-box">
        <a href="../logout.php" class="btn">Logout</a>
    </div>
</div>
</body>
</html>
