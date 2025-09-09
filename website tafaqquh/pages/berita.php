<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Berita & Artikel | MTF Darul Ulum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<section class="py-5">
  <div class="container">
    <h1 class="text-success mb-4">Berita & Artikel</h1>
    <div class="row">
      <?php
      if(isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM berita WHERE id=?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row): ?>
          <h2><?= htmlspecialchars($row['judul']); ?></h2>
          <p><small>Diposting: <?= $row['created_at']; ?> | Penulis: <?= htmlspecialchars($row['penulis']); ?></small></p>
          <img src="public/uploads/<?= $row['gambar']; ?>" class="img-fluid mb-3">
          <p><?= nl2br($row['isi']); ?></p>
        <?php endif;
      } else {
        $stmt = $conn->query("SELECT * FROM berita ORDER BY created_at DESC");
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
          <div class="col-md-4 mb-4">
            <div class="card">
              <img src="public/uploads/<?= $row['gambar']; ?>" class="card-img-top">
              <div class="card-body">
                <h5><?= htmlspecialchars($row['judul']); ?></h5>
                <p><?= substr(strip_tags($row['isi']),0,100); ?>...</p>
                <a href="berita.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Baca Selengkapnya</a>
              </div>
            </div>
          </div>
        <?php endwhile;
      }
      ?>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
