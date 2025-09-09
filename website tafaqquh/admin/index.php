<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Dashboard Admin</a>
    <div>
      <span class="text-white me-3">Halo, <?= $_SESSION['user']; ?></span>
      <a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h3>Menu CRUD</h3>
  <ul>
    <li><a href="berita/index.php">Kelola Berita</a></li>
    <li><a href="#">Kelola Kegiatan</a></li>
    <li><a href="#">Kelola Galeri</a></li>
    <li><a href="#">Kelola Pengumuman</a></li>
  </ul>
</div>
</body>
</html>
