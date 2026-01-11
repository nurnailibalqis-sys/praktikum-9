<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: ../login.php");
    exit();
}
include "../koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pelanggan - Upload WARUGO</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="page">
    <h2>Halo, <?php echo htmlentities($_SESSION['nama']); ?></h2>
    <p>Silakan upload gambar Anda di bawah ini:</p>

    <form action="proses_upload.php" method="post" enctype="multipart/form-data" class="form-inline">
        <input type="text" name="nama" placeholder="Nama gambar" required>
        <input type="file" name="foto" accept="image/*" required>
        <button class="btn" type="submit">UPLOAD</button>
    </form>

    <p style="margin-top:20px;"><a class="btn" style="width:auto;" href="../logout.php">Logout</a></p>
</div>

</body>
</html>
