<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

include '../../config.php';

$db = new config();
$pdo = $db->konek();

$stmt = $pdo->query("SELECT id, nama, email FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-danger">Daftar User</h1>
        <div>
            <a href="dashboard.php" class="btn btn-outline-danger btn-sm me-2">← Dashboard</a>
            <a href="tambah.php" class="btn btn-danger btn-sm">+ Tambah User</a>
        </div>
    </div>

    <!-- Tabel User -->
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($users)): ?>
                <div class="alert alert-warning mb-0">
                    Belum ada user yang terdaftar.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-danger">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= $u['id']; ?></td>
                                <td><?= htmlspecialchars($u['nama']); ?></td>
                                <td><?= htmlspecialchars($u['email']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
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