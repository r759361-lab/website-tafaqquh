<?php
require_once "../db.php"; // koneksi database

// Inisialisasi error
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = trim($_POST['judul']);
    $isi = trim($_POST['isi']);
    $gambar = $_FILES['gambar'];

    // Validasi
    if (empty($judul) || empty($isi)) {
        $error = "Judul dan isi berita wajib diisi.";
    } else {
        // Upload gambar (opsional)
        $namaFile = null;
        if ($gambar['name']) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            $namaFile = time() . "_" . basename($gambar['name']);
            $targetFile = $targetDir . $namaFile;

            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($fileType, $allowedTypes)) {
                $error = "Format file tidak diperbolehkan. Gunakan JPG, PNG, atau GIF.";
            } elseif ($gambar['size'] > 2 * 1024 * 1024) {
                $error = "Ukuran file terlalu besar (maks 2MB).";
            } elseif (!move_uploaded_file($gambar['tmp_name'], $targetFile)) {
                $error = "Gagal mengunggah gambar.";
            }
        }

        if (empty($error)) {
            $stmt = $pdo->prepare("INSERT INTO berita (judul, isi, gambar, created_at) VALUES (:judul, :isi, :gambar, NOW())");
            $stmt->execute([
                ':judul' => $judul,
                ':isi' => $isi,
                ':gambar' => $namaFile
            ]);

            $success = "Berita berhasil ditambahkan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
    <link rel="stylesheet" href="../../assets/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Tambah Berita</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Isi Berita</label>
            <textarea name="isi" class="form-control" rows="6" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar (opsional)</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</body>
</html>
