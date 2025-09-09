<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kontak | MTF Darul Ulum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<section class="py-5">
  <div class="container">
    <h1 class="text-success mb-4">Kontak Kami</h1>
    <div class="row">
      <div class="col-md-6">
        <form>
          <div class="mb-3">
            <label>Nama</label>
            <input type="text" class="form-control">
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control">
          </div>
          <div class="mb-3">
            <label>Pesan</label>
            <textarea class="form-control"></textarea>
          </div>
          <button class="btn btn-success">Kirim</button>
        </form>
      </div>
      <div class="col-md-6">
        <h5>Alamat</h5>
        <p>Pondok Pesantren Darul Ulum, Jombang, Jawa Timur</p>
        <p>Email: info@tafaqquh.ac.id | Telp: 08xxxxxxxx</p>
        <iframe src="https://www.google.com/maps/embed?pb=..." 
          width="100%" height="250" style="border:0;" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
