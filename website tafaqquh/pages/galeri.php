<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Galeri | MTF Darul Ulum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<section class="py-5">
  <div class="container">
    <h1 class="text-success mb-4">Galeri</h1>
    <div class="row">
      <?php
      $stmt = $conn->query("SELECT * FROM galeri ORDER BY created_at DESC");
      while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="col-md-3 mb-4">
          <div class="card shadow-sm">
            <img src="public/uploads/<?= $row['file']; ?>" class="card-img-top">
            <div class="card-body text-center">
              <p><?= htmlspecialchars($row['judul']); ?></p>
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
