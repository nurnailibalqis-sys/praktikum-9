<?php
session_start();

// Cek role admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include "../koneksi.php";

// ==================== Pagination ====================
$limit = 3; // jumlah foto per halaman
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Ambil total foto
$total_result = $mysqli->query("SELECT COUNT(*) as total FROM upload_foto");
$total_row = $total_result->fetch_assoc();
$total = $total_row['total'];
$total_pages = ceil($total / $limit);

// Ambil foto sesuai halaman
$result = $mysqli->query("SELECT * FROM upload_foto ORDER BY id DESC LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Galeri Pelanggan - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .gallery-table img {
            width: 120px;
        }
        .pagination {
            margin-top: 20px;
        }
        .pagination a {
            padding: 6px 12px;
            margin: 0 4px;
            border: 1px solid #ccc;
            text-decoration: none;
            color: #333;
        }
        .pagination a.active {
            font-weight: bold;
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>

<div class="page">
    <h2>Semua Upload Pelanggan</h2>

    <table class="table gallery-table">
        <tr>
            <th>No</th>
            <th>Nama Gambar</th>
            <th>Foto</th>
            <th>Waktu Upload</th>
            <th>Aksi</th>
        </tr>

        <?php $no = $offset + 1; while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlentities($row['nama_gambar']) ?></td>
            <td>
                <img src="../gambar/<?= htmlentities($row['file_gambar']) ?>" alt="<?= htmlentities($row['nama_gambar']) ?>">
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

    <!-- Pagination -->
    <div class="pagination">
        <?php if($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>">Prev</a>
        <?php endif; ?>

        <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if($page < $total_pages): ?>
            <a href="?page=<?= $page + 1 ?>">Next</a>
        <?php endif; ?>
    </div>

    <a href="index.php" class="btn" style="width:auto; margin-top:16px;">Kembali</a>
</div>

</body>
</html>
