<?php
include '../config.php';

session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$db = new config();
$pdo = $db->konek();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];

    $sql = "INSERT INTO posts (judul, konten, user_id)
            VALUES (?, ?, 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$judul, $konten]);

    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Artikel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h1 class="mb-4">Tambah Artikel</h1>
    <form action="" method="post">
        <div class="mb-3">
            <label for="" class="form-label">Judul</label>
            <input type="text" name="judul" id="" class="form-control">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Konten</label>
            <textarea name="konten" id="" class="form-control" rows="5"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
    </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
