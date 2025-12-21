<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include './config.php';
$db = new config();
$pdo = $db->konek();


$sql = "SELECT id, judul, konten, created_at FROM posts ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karang Taruna Gandasoli</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Karang Taruna Gandasoli</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#artikel">Artikel</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="./anggota.php">Anggota</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-danger text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">Selamat Datang di Karang Taruna Gandasoli</h1>
                    <p class="lead mb-4">Wadah pengembangan diri dan pemberdayaan pemuda di lingkungan Gandasoli. Bersama membangun masyarakat yang lebih baik.</p>
                    <a href="#artikel" class="btn btn-outline-light btn-lg">Baca Artikel</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Artikel Terbaru -->
    <section class="bg-light py-5" id="artikel">
        <div class="container">
            <h2 class="text-center text-danger fw-bold mb-5">
                Artikel Terbaru
            </h2>

            <div class="row g-4">

                <?php if (empty($posts)): ?>
                    <div class="col-12">
                        <div class="alert alert-warning text-center">
                            Belum ada artikel.
                        </div>
                    </div>
                <?php else: ?>

                    <?php foreach ($posts as $post): ?>
                        <div class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-body">

                                    <h5 class="card-title text-danger">
                                        <?= htmlspecialchars($post['judul']); ?>
                                    </h5>

                                    <p class="card-text">
                                        <?= nl2br(htmlspecialchars(substr($post['konten'], 0, 150))); ?>...
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            Diposting:
                                            <?= date('d F Y', strtotime($post['created_at'])); ?>
                                        </small>

                                        <a href="view.php?id=<?= $post['id']; ?>"
                                            class="btn btn-danger btn-sm">
                                            Baca Selengkapnya
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

            <div class="text-center mt-4">
                <a href="./blog.php" class="btn btn-outline-danger">
                    Lihat Semua Artikel
                </a>
            </div>
        </div>
    </section>



    <!-- Tentang Kami -->
    <section class="py-5" id="tentang">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="text-danger fw-bold mb-3">Tentang Karang Taruna Gandasoli</h2>
                    <p>Karang Taruna Gandasoli adalah organisasi kepemudaan yang berfungsi sebagai wadah pengembangan generasi muda di lingkungan Gandasoli. Kami berkomitmen untuk membina dan mengembangkan potensi pemuda melalui berbagai kegiatan positif.</p>
                    <p>Visi kami adalah menciptakan pemuda Gandasoli yang berkarakter, berprestasi, dan peduli terhadap lingkungan sekitar.</p>
                    <a href="#" class="btn btn-danger">Pelajari Lebih Lanjut</a>
                </div>

            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section class="bg-danger text-white py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Hubungi Kami</h2>
            <div class="row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h4 class="mb-3">Alamat</h4>
                    <p>Desa Gandasoli<br>Kecamatan Kramatmulya<br>Kabupaten Kuningan</p>
                </div>
                <div class="col-md-6">
                    <h4 class="mb-3">Informasi</h4>
                    <p>Email: info@karangtarunagandasoli.id</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold">Karang Taruna Gandasoli</h5>
                    <p class="mb-0">Organisasi Kepemudaan Gandasoli</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2023 Karang Taruna Gandasoli. Semua hak dilindungi.</p>
                    <p class="small">Website resmi organisasi Karang Taruna Gandasoli</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>