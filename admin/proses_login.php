<?php
session_start();
include '../config.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$db = new config();
$pdo = $db->konek();

$sql = "SELECT * FROM admins WHERE username = ? AND password = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$username, $password]);

$admin = $stmt->fetch();

if ($admin) {
    $_SESSION['admin'] = $admin['username'];
    header('Location: dashboard.php');
} else {
    echo "Login gagal";
}
