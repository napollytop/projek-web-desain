<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

include '../../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah.php');
    exit;
}

$nama     = trim($_POST['nama']);
$email    = trim($_POST['email']);
$password = $_POST['password'];

if (strlen($password) < 8) {
    die('Password minimal 8 karakter');
}

$db = new config();
$pdo = $db->konek();

/* cek email */
$cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$cek->execute([$email]);
if ($cek->fetch()) {
    die('Email sudah terdaftar');
}

/* hash password */
$hash = password_hash($password, PASSWORD_DEFAULT);

/* simpan user */
$sql = "INSERT INTO users (nama, email, password)
        VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$nama, $email, $hash]);

header('Location: index.php');
exit;
