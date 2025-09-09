<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pendaftaran | MTF Darul Ulum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/navbar.php'; ?>

<section class="py-5">
  <div class="container">
    <h1 class="text-success mb-4">Pendaftaran Santri Baru</h1>
    <?php
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
      $nama = $_POST['nama'];
      $email = $_POST['email'];
      $telepon = $_POST['telepon'];
      $stmt = $conn->prepare("INSERT INTO pendaftaran(nama,email,telepon) VALUES (?,?,?)");
      $stmt->execute([$nama,$email,$telepon]);
      echo "<div class='alert alert-success'>Pendaftaran berhasil disimpan.</div>";
    }
    ?>
    <form method="post">
      <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>No. Telepon</label>
        <input type="text" name="telepon" class="form-control" required>
      </div>
      <button class="btn btn-success">Daftar</button>
    </form>
  </div>
</section>

<?php include 'partials/footer.php'; ?>
</body>
</html>
