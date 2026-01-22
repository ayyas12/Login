<?php
// config/session.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// cek login
function isLoggedIn() {
    return isset($_SESSION['username']);
}

// role management
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isPetugas() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'petugas';
}

function isSiswa() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'siswa';
}

// wajib login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// hanya admin
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: index.php?error=forbidden");
        exit();
    }
}
