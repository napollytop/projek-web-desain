<?php
require './config.php';

$db  = new config();
$pdo = $db->konek();

$sql = "
    SELECT id, nama, jabatan
    FROM users
    ORDER BY
        CASE
            WHEN jabatan = 'Ketua' THEN 1
            WHEN jabatan = 'Wakil Ketua' THEN 2
            WHEN jabatan = 'Sekretaris' THEN 3
            WHEN jabatan = 'Bendahara' THEN 4
            ELSE 5
        END,
        nama ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struktur Organisasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<section class="py-5 bg-light">
<div class="container">
        <h2 class="text-center fw-bold mb-5">Struktur Organisasi</h2>

        <div class="row g-4 justify-content-center">

            <?php foreach ($users as $user): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card text-center h-100 border-0 shadow-sm">
                        <div class="card-body">

                            <img
                                src="./assets/img/users/default.png"
                                class="rounded-circle mb-3"
                                width="90"
                                height="90"
                                alt="Foto Anggota"
                            >

                            <h6 class="mb-1 fw-semibold">
                                <?= htmlspecialchars($user['nama']); ?>
                            </h6>

                            <span class="badge bg-danger">
                                <?= htmlspecialchars($user['jabatan']); ?>
                            </span>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
                <button type="button" class="btn btn-danger p-4 y-4 "><a href="./index.php" style="text-decoration: none; color:aliceblue ;"> <- Kembali ke beranda</a></button>
        </div>
    </div>
</section>
</body>
</html>
