<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Program & Kurikulum | MTF Darul Ulum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<section class="py-5">
  <div class="container">
    <h1 class="text-success mb-4">Program & Kurikulum</h1>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body text-center">
            <h5 class="card-title text-success">Pengajian Kitab Kuning</h5>
            <p>Memahami kitab klasik sebagai dasar tafaqquh fiddin.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body text-center">
            <h5 class="card-title text-success">Bahasa Arab & Inggris</h5>
            <p>Pembelajaran intensif bahasa untuk menunjang dakwah global.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body text-center">
            <h5 class="card-title text-success">Ekstrakurikuler</h5>
            <p>Kegiatan pramuka, seni islami, olahraga, dan jurnalistik santri.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
