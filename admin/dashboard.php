<?php

include '../config.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$db = new config();
$pdo = $db->konek();

$sql = "SELECT id, judul, created_at FROM posts ORDER BY id DESC";
$stmt = $pdo->query($sql);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-center">Dashboard Admin</h1>
            <a href="./create.php" class="btn btn-primary">Tambah Post</a>
            <a href="./users/index.php" class="btn btn-primary">Kelola User</a>
        </div>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">Daftar Postingan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th scope="col" width="80">ID</th>
                                <th scope="col">Judul</th>
                                <th scope="col" width="200">Tanggal</th>
                                <th scope="col" width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($posts as $post): ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?= $post['id']; ?></span></td>
                                <td><?= htmlspecialchars($post['judul']); ?></td>
                                <td>
                                    <span class="text-muted">
                                        <?= date('d/m/Y H:i', strtotime($post['created_at'])); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-outline-primary btn-sm"><a href="./edit.php?id=<?= $post['id'] ?>">Edit</a></button>
                                        <button class="btn btn-outline-danger btn-sm"><a href="./delete.php?id=<?= $post['id'] ?>" onclick="return confirm('Anda yakin ingin menghapus postingan ini?')">Hapus</a></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-muted">
                Total: <?= count($posts); ?> postingan
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>