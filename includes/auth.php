<?php
/**
 * Authentication Helper
 * Fungsi-fungsi untuk autentikasi dan otorisasi
 */

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah user sudah login
 * @return bool True jika sudah login
 */
function isLoggedIn()
{
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Cek apakah user adalah admin
 * @return bool True jika user adalah admin
 */
function isAdmin()
{
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Cek apakah user adalah kasir
 * @return bool True jika user adalah kasir
 */
function isKasir()
{
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'kasir';
}

/**
 * Redirect ke halaman login jika belum login
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: /minimarket/index.php');
        exit;
    }
}

/**
 * Redirect ke dashboard jika bukan admin
 */
function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        header('Location: /minimarket/dashboard.php');
        exit;
    }
}

/**
 * Mendapatkan data user yang sedang login
 * @return array Data user dari session
 */
function getCurrentUser()
{
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'nama_lengkap' => $_SESSION['nama_lengkap'] ?? null,
        'role' => $_SESSION['role'] ?? null,
    ];
}

/**
 * Logout user dan hapus session
 */
function logout()
{
    session_destroy();
    header('Location: /minimarket/index.php');
    exit;
}
