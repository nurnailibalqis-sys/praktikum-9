<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include "../koneksi.php";
$result = $mysqli->query("SELECT * FROM upload_foto ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Galeri Pelanggan - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="page">
    <h2>Semua Upload Pelanggan</h2>

    <table class="table">
        <tr>
            <th>No</th>
            <th>Nama Gambar</th>
            <th>Foto</th>
            <th>Waktu Upload</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlentities($row['nama_gambar']) ?></td>
            <td>
                <img src="../gambar/<?= htmlentities($row['file_gambar']) ?>" width="120">
            </td>
            <td><?= $row['upload_at'] ?></td>
            <td>
                <a href="delete.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Hapus data ini?')"
                   class="btn btn-red">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="index.php" class="btn" style="width:auto; margin-top:16px;">Kembali</a>
</div>

</body>
</html>
