<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kegiatan | MTF Darul Ulum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<section class="py-5">
  <div class="container">
    <h1 class="text-success mb-4">Kegiatan & Acara</h1>
    <div class="row">
      <?php
      $stmt = $conn->query("SELECT * FROM kegiatan ORDER BY tanggal DESC");
      while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="public/uploads/<?= $row['poster']; ?>" class="card-img-top">
            <div class="card-body">
              <h5><?= htmlspecialchars($row['judul']); ?></h5>
              <p><small><?= date('d M Y', strtotime($row['tanggal'])); ?></small></p>
              <p><?= substr(strip_tags($row['deskripsi']),0,100); ?>...</p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
