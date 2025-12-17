<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

include '../config.php';

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = (int) $_GET['id'];

$db = new config();
$pdo = $db->konek();

$sql = "SELECT * FROM posts WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo "Artikel tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-danger">Edit Artikel</h1>
        <a href="dashboard.php" class="btn btn-outline-danger btn-sm">← Kembali</a>
    </div>

    <!-- Form Edit -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="./update.php">
                <input type="hidden" name="id" value="<?= $post['id']; ?>">

                <!-- Judul -->
                <div class="mb-3">
                    <label for="judul" class="form-label fw-bold">Judul Artikel</label>
                    <input type="text" 
                           class="form-control" 
                           id="judul" 
                           name="judul" 
                           value="<?= htmlspecialchars($post['judul']); ?>" 
                           required>
                </div>

                <!-- Konten -->
                <div class="mb-4">
                    <label for="konten" class="form-label fw-bold">Konten Artikel</label>
                    <textarea class="form-control" 
                              id="konten" 
                              name="konten" 
                              rows="10" 
                              required><?= htmlspecialchars($post['konten']); ?></textarea>
                </div>

                <!-- Tombol -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-danger">Update Artikel</button>
                    <a href="dashboard.php" class="btn btn-outline-danger">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 pt-3 border-top text-center text-muted">
        <small>&copy; <?= date('Y') ?> Admin Panel - Karang Taruna Gandasoli</small>
    </footer>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>