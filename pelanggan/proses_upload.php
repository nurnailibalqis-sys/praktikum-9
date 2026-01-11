<?php
session_start();
include "../koneksi.php";

// proteksi login
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'pelanggan') {
    die("Akses ditolak");
}

$nama = trim($_POST['nama']);
$file = $_FILES['foto'];

// validasi upload
if ($file['error'] !== 0) {
    die("Upload error");
}

if ($file['size'] > 2 * 1024 * 1024) {
    die("File terlalu besar");
}

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed = ['jpg','jpeg','png','gif'];

if (!in_array($ext, $allowed)) {
    die("Format tidak diizinkan");
}

// simpan file
$newName = time() . "_" . uniqid() . "." . $ext;
$target  = "../gambar/" . $newName;

if (!move_uploaded_file($file['tmp_name'], $target)) {
    die("Gagal menyimpan file");
}

// simpan DB
$stmt = $mysqli->prepare(
    "INSERT INTO upload_foto (user_id, nama_gambar, file_gambar)
     VALUES (?, ?, ?)"
);
$stmt->bind_param(
    "iss",
    $_SESSION['id'],
    $nama,
    $newName
);
$stmt->execute();

echo "UPLOAD BERHASIL";
