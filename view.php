<?php
include './config.php';
$db = new config();
$pdo = $db->konek();

if (!isset($_GET['id'])) {
    die("ID artikel tidak ditemukan!");
}

$id = $_GET['id'];

$sql = "SELECT * FROM posts WHERE id = :id LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);

$artikel = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$artikel) {
    die("Artikel tidak ditemukan!");
}


$sqlRelated = "SELECT id, judul FROM posts WHERE id != :id ORDER BY id DESC LIMIT 3";
$stmtRelated = $pdo->prepare($sqlRelated);
$stmtRelated->execute(['id' => $id]);
$relatedPosts = $stmtRelated->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($artikel['judul']) ?></title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Hero Section -->
    <header class="bg-danger text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <img src="./assets/img/kartar-removebg-preview.png" alt="Logo Karang Taruna" class="img-fluid" style="max-height: 100px;">
                </div>
                <div class="col-md-10">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 m-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white text-decoration-none">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="#!" class="text-white text-decoration-none">Artikel</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Detail Artikel</li>
                        </ol>
                    </nav>
                    <h1 class="display-5 fw-bold mt-2">Detail Artikel</h1>
                    <p class="lead mb-0">Portal Informasi Karang Taruna Gandasoli</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row">
            <!-- Artikel Utama -->
            <div class="col-lg-8">
                <!-- Navigation -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="index.php" class="btn btn-outline-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                        </svg>
                        Kembali ke Artikel
                    </a>
                </div>

                <!-- Artikel Card -->
                <div class="card border-danger shadow-lg">
                    <div class="card-header bg-danger text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="h4 mb-0"><?= htmlspecialchars($artikel['judul']) ?></h2>
                            <span class="badge bg-light text-danger">ID: <?= $artikel['id'] ?></span>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Metadata Artikel -->
                        <div class="d-flex flex-wrap gap-3 mb-4 text-muted">
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar me-2" viewBox="0 0 16 16">
                                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                                </svg>
                                <?= date('d F Y', strtotime($artikel['created_at'] ?? 'now')) ?>
                            </div>
                            <div class="d-flex align-items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye me-2" viewBox="0 0 16 16">
                                    <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                                    <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
                                </svg>
                                Dilihat oleh banyak orang
                            </div>
                        </div>

                        <!-- Konten Artikel -->
                        <div class="article-content fs-5 lh-lg" style="white-space: pre-line;">
                            <?= htmlspecialchars($artikel['konten']) ?>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Terakhir diperbarui: <?= date('d/m/Y H:i', strtotime($artikel['updated_at'] ?? $artikel['created_at'] ?? 'now')) ?></small>
                            <a href="#top" class="btn btn-sm btn-outline-danger">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5z"/>
                                </svg>
                                Ke Atas
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 mt-5 mt-lg-0">
                <!-- Artikel Terkait -->
                <div class="card border-danger shadow-sm mb-4">
                    <div class="card-header bg-danger text-white">
                        <h3 class="h5 mb-0">Artikel Terkait</h3>
                    </div>
                    <div class="card-body">
                        <?php if(count($relatedPosts) > 0): ?>
                            <div class="list-group">
                                <?php foreach($relatedPosts as $related): ?>
                                    <a href="view.php?id=<?= $related['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <?= htmlspecialchars($related['judul']) ?>
                                        <span class="badge bg-danger rounded-pill">→</span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">Tidak ada artikel terkait</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="card border-danger shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h3 class="h5 mb-0">Informasi</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger" role="alert">
                            <h4 class="alert-heading">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-info-circle me-2" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                                </svg>
                                Karang Taruna Gandasoli
                            </h4>
                            <p>Artikel ini dipublikasikan oleh Karang Taruna Gandasoli sebagai bagian dari portal informasi masyarakat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-danger text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <img src="./assets/img/kartar-removebg-preview.png" alt="Logo" class="mb-3" style="height: 60px;">
                    <p class="mb-0 fw-bold">Karang Taruna Gandasoli</p>
                    <p class="small">Portal Informasi Masyarakat</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-1">© <?= date('Y') ?> Hak Cipta Dilindungi</p>
                    <p class="small mb-0">Semua artikel adalah milik Karang Taruna Gandasoli</p>
                    <a href="index.php" class="text-white text-decoration-none">Kembali ke Beranda →</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>