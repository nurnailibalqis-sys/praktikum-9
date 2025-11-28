<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login WARUGO</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>LOGIN WARUGO</h2>
    <form action="proses_login.php" method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn" type="submit">MASUK</button>
    </form>

    <p class="small" style="margin-top:12px; text-align:center;">
        contoh: admin/admin  |  pelanggan/pelanggan
    </p>
</div>
</body>
</html>
