<?php
require_once "../db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Ambil nama file gambar biar bisa dihapus juga
    $stmt = $pdo->prepare("SELECT gambar FROM berita WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $berita = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($berita) {
        // Hapus data dari DB
        $deleteStmt = $pdo->prepare("DELETE FROM berita WHERE id = :id");
        $deleteStmt->execute([':id' => $id]);

        // Hapus file gambar kalau ada
        if (!empty($berita['gambar'])) {
            $filePath = "uploads/" . $berita['gambar'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        header("Location: index.php?msg=deleted");
        exit;
    } else {
        header("Location: index.php?msg=notfound");
        exit;
    }
} else {
    header("Location: index.php?msg=invalid");
    exit;
}
