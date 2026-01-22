<?php
session_start();
require_once "config/db.php";

$db   = new db();
$conn = $db->conn;

// hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// validasi kosong
if ($username === '' || $password === '') {
    $_SESSION['error'] = "Username dan password wajib diisi!";
    header("Location: login.php");
    exit();
}

// cari user
$stmt = $conn->prepare("SELECT * FROM tb_petugas WHERE username = ? LIMIT 1");
if (!$stmt) {
    $_SESSION['error'] = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
    header("Location: login.php");
    exit();
}
$stmt->bind_param("s", $username);
if (!$stmt->execute()) {
    $_SESSION['error'] = "Terjadi kesalahan pada sistem. Silakan coba lagi.";
    header("Location: login.php");
    exit();
}
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = "Username tidak ditemukan!";
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

// cek password
if (md5($password) !== $user['password']) {
    $_SESSION['error'] = "Password salah!";
    header("Location: login.php");
    exit();
}

// simpan session
$_SESSION['id_petugas'] = $user['id_petugas'];
$_SESSION['username']   = $user['username'];
$_SESSION['nama']       = $user['nama_petugas'];
$_SESSION['role']       = $user['status'];

// sukses
$_SESSION['success'] = "Login berhasil!";
header("Location: index.php");
exit();
