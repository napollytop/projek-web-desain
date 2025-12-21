<?php
include './config.php';
$db = new config();
$pdo = $db->konek();

$sql = "SELECT * FROM posts ORDER BY id DESC;";
$stmt = $pdo->query($sql);

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel</title>
    <link rel="stylesheet" href="./assets/css/main.css">
    <!-- BOOTSTRAP CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="./assets/img/kartar-removebg-preview.png" alt="Logo Karang Taruna" height="40" class="me-2">
                <span class="fw-bold">Karang Taruna Gandasoli</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="daftar-artikel.php">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./anggota.php">Anggota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Hero Section -->
    <section class="bg-danger text-white">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold">Karang Taruna Gandasoli</h1>
                    <p class="lead mb-4">Portal informasi dan artikel terbaru dari Karang Taruna Gandasoli. Temukan berbagai informasi kegiatan, berita, dan perkembangan terbaru di lingkungan kami.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="daftar-artikel.php" class="btn btn-light btn-lg px-4">Lihat Artikel</a>
                    </div>
                </div>
                <div class="col-lg-4 text-center mt-4 mt-lg-0">
                    <img src="./assets/img/kartar-removebg-preview.png" alt="Logo Karang Taruna" class="img-fluid" style="max-height: 200px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container py-4" id="artikel">
        <!-- Page Title -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-danger fw-bold">Daftar Artikel Terbaru</h2>
            <div class="badge bg-danger text-white fs-6 p-2">
                Total Artikel: <?php echo count($posts); ?>
            </div>
        </div>

        <!-- Konten artikel -->
        <div class="articles-container">
            <?php if(empty($posts)): ?>
                <div class="alert alert-warning text-center py-4">
                    <h4 class="alert-heading">Tidak ada artikel yang ditemukan</h4>
                    <p>Silakan kembali nanti untuk melihat artikel terbaru.</p>
                </div>
            <?php else: ?>
                <?php foreach($posts as $rows): ?>
                    <div class="article-card card shadow-sm mb-4 border-danger border-top border-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="article-title text-danger h4"><?= htmlspecialchars($rows['judul']) ?></h3>
                                <span class="badge bg-danger">ID: <?= $rows['id'] ?></span>
                            </div>
                            
                            <div class="article-content article-content-preview text-muted mb-3">
                                <?= nl2br(htmlspecialchars(substr($rows['konten'], 0, 200))) ?>...
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Diposting pada: <?= date('d F Y', strtotime($rows['created_at'] ?? 'now')) ?></small>
                                <a href="view.php?id=<?= $rows['id'] ?>" class="read-more-btn btn btn-danger">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Footer -->
        <div class="footer mt-5 pt-4 border-top" id="kontak">
            
            <div class="row">
                <div class="col-md-6">
                    <h4 class="mb-3">Informasi</h4>
                    <p>Email: info@karangtarunagandasoli.id</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted">© <?= date('Y') ?> Daftar Artikel. KarangTaruna Gandasoli.</p>
                    <p class="text-muted small">Portal Informasi Masyarakat Gandasoli</p>
                </div>
            </div>
        </div>
    </div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>