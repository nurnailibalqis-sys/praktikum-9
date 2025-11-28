v<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'pelanggan') {
    header("Location: ../login.php");
    exit();
}
?>
<h2>Halo Pelanggan, <?php echo $_SESSION['nama']; ?></h2>
<a href="../logout.php">Logout</a>
