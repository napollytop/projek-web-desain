<?php
include './config.php';

$db = new config();
$pdo = $db->konek();

/* ambil semua artikel */
$sql = "SELECT id, judul, konten, created_at FROM posts ORDER BY id DESC";
$stmt = $pdo->query($sql);
$artikels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-danger">Daftar Artikel</h1>
        
    </div>

    <?php if (empty($artikels)): ?>
        <div class="alert alert-warning">
            <p class="mb-0">Belum ada artikel.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($artikels as $artikel): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-danger">
                        <div class="card-body">
                            <h5 class="card-title text-danger"><?= htmlspecialchars($artikel['judul']) ?></h5>
                            <p class="card-text"><?= nl2br(htmlspecialchars(substr($artikel['konten'], 0, 150))) ?>...</p>
                        </div>
                        <div class="card-footer bg-white border-top-0 d-flex justify-content-between align-items-center">
                            <small class="text-muted"><?= $artikel['created_at'] ?></small>
                            <a href="view.php?id=<?= $artikel['id'] ?>" class="btn btn-danger btn-sm">Baca</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
   
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>