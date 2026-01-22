<?php
require_once "config/session.php";
require_once "config/db.php";

requireLogin();

include "includes/header.php";

// ✅ Pesan Sukses
if (isset($_SESSION['success'])) : ?>
    <div class="alert alert-success">
        <?= $_SESSION['success']; ?>
    </div>
<?php unset($_SESSION['success']); endif;

$db = new db();
?>

<!-- Header dashboard -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <img src="images/logo-unpam.png" alt="logo-unpam" style="width: 100px;">
    <h3 class="mb-0">Dashboard Pembayaran SPP</h3>
    <span class="text-muted">
        Selamat datang, <?= htmlspecialchars($_SESSION['nama'] ?? 'Pengguna') ?>!
    </span>
</div>

<?php if (isAdmin() || isPetugas()): ?>

<?php
    $stat_siswa = $db->conn->query("SELECT COUNT(*) total FROM tb_siswa")->fetch_assoc()['total'];
    $stat_kelas = $db->conn->query("SELECT COUNT(*) total FROM tb_kelas")->fetch_assoc()['total'];
    $stat_lunas = $db->conn->query("SELECT COUNT(*) total FROM tb_pembayaran WHERE status='sudah lunas'")->fetch_assoc()['total'];
    $stat_belum = $db->conn->query("SELECT COUNT(*) total FROM tb_pembayaran WHERE status='belum lunas'")->fetch_assoc()['total'];
?>

<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h6>Total Siswa</h6>
                <h2><?= $stat_siswa ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h6>Total Kelas</h6>
                <h2><?= $stat_kelas ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <h6>Sudah Lunas</h6>
                <h2><?= $stat_lunas ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <h6>Belum Lunas</h6>
                <h2><?= $stat_belum ?></h2>
            </div>
        </div>
    </div>
</div>

<h4 class="mb-3">Menu Utama</h4>
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>👥 Kelola Siswa</h5>
                <p class="text-muted small">Tambah, edit, dan hapus data siswa</p>
                <a href="siswa/list.php" class="btn btn-primary w-100">Kelola Siswa</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>🏫 Kelola Kelas</h5>
                <p class="text-muted small">Tambah, edit, dan hapus data kelas</p>
                <a href="kelas/list.php" class="btn btn-success w-100">Kelola Kelas</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>💰 Transaksi Pembayaran</h5>
                <p class="text-muted small">Kelola pembayaran siswa</p>
                <a href="pembayaran/list.php" class="btn btn-info w-100">Transaksi</a>

            </div>
        </div>
    </div>

</div>

<?php endif; ?>

<?php if (isAdmin()): ?>

<h4 class="mb-3">Menu Admin</h4>
<div class="row g-3 mb-5">

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>👤 Kelola Petugas</h5>
                <p class="text-muted small">Tambah, edit, dan hapus akun petugas</p>
                <a href="petugas/list.php" class="btn btn-secondary w-100">Kelola Petugas</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <h5>💳 Kelola SPP</h5>
                <p class="text-muted small">Kelola data SPP dan nominal</p>
                <a href="spp/list.php" class="btn btn-secondary w-100">Kelola SPP</a>
            </div>
        </div>
    </div>

</div>

<?php endif; ?>

<?php include "includes/footer.php"; ?>
