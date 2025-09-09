<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Madrasah Tafaqquh Fiddin – Ponpes Darul Ulum Jombang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">MTF – Darul Ulum</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="program.php">Program</a></li>
          <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
          <li class="nav-item"><a class="nav-link" href="kegiatan.php">Kegiatan</a></li>
          <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="pendaftaran.php">Pendaftaran</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <header class="bg-light py-5 text-center">
    <div class="container">
      <h1 class="fw-bold text-success">Selamat Datang di Madrasah Tafaqquh Fiddin</h1>
      <p class="lead">Pusat Ilmu & Akhlak – Pondok Pesantren Darul Ulum Jombang</p>
      <a href="pendaftaran.php" class="btn btn-success">Daftar Sekarang</a>
    </div>
  </header>

  <!-- Berita Terbaru -->
  <section class="py-5">
    <div class="container">
      <h2 class="mb-4 text-success">Berita Terbaru</h2>
      <div class="row">
        <?php
        $stmt = $conn->query("SELECT * FROM berita ORDER BY created_at DESC LIMIT 3");
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
          <div class="col-md-4">
            <div class="card mb-4">
              <img src="public/uploads/<?= htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['judul']); ?></h5>
                <p class="card-text"><?= substr(strip_tags($row['isi']),0,100); ?>...</p>
                <a href="berita.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-success">Baca Selengkapnya</a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-light py-3 text-center">
    <small>&copy; <?= date('Y'); ?> Madrasah Tafaqquh Fiddin – Ponpes Darul Ulum Jombang</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
