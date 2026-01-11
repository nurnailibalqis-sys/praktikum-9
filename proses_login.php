<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$stmt = $mysqli->prepare(
    "SELECT id, username, nama, role FROM users WHERE username=? AND password=?"
);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 1) {
    $user = $res->fetch_assoc();

    // 🔥 SESSION WAJIB LENGKAP
    $_SESSION['id']       = $user['id'];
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
    echo "<script>alert('Username / Password salah');location='login.php';</script>";
}
