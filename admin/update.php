<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

include '../config.php';

/* pastikan request POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

/* ambil data */
$id     = (int) $_POST['id'];
$judul  = $_POST['judul'];
$konten = $_POST['konten'];

$db = new config();
$pdo = $db->konek();

/* update data */
$sql = "UPDATE posts SET judul = ?, konten = ? WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$judul, $konten, $id]);

/* kembali ke dashboard */
header('Location: dashboard.php');
exit;
