<?php
session_start();
require_once "../../config/db.php";
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}
$stmt = $pdo->query("SELECT * FROM berita ORDER BY created_at DESC");
$berita = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Kelola Berita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Daftar Berita</h3>
  <a href="create.php" class="btn btn-success mb-3">Tambah Berita</a>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($berita as $b): ?>
      <tr>
        <td><?= htmlspecialchars($b['judul']); ?></td>
        <td><?= $b['created_at']; ?></td>
        <td>
          <a href="edit.php?id=<?= $b['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="delete.php?id=<?= $b['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus berita?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
