<?php
session_start();
include "koneksi.php";

// Validasi sederhana
if (!isset($_POST['username'], $_POST['password'])) {
    header("Location: login.php");
    exit;
}

$username = $_POST['username'];
$password = md5($_POST['password']); // mengikuti praktikum (MD5), untuk produksi pakai password_hash()

$stmt = $mysqli->prepare("SELECT id, username, nama, role FROM users WHERE username=? AND password=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows === 1) {
    $user = $res->fetch_assoc();
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama']     = $user['nama'];
    $_SESSION['role']     = $user['role'];

    if ($user['role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: pelanggan/index.php");
    }
    exit;
} else {
    echo "<script>alert('Login gagal: Username / Password salah');window.location='login.php';</script>";
    exit;
}
?>
