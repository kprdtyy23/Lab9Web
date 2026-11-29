
<?php
$currentPage = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Inventaris Barang</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="app-container">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">I</div>
            <div>
                <h2>Inventaris</h2>
                <span>Management System</span>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

      <nav class="sidebar-nav">
    <a href="index.php?page=home"
       class="<?= $currentPage === 'home' ? 'active' : '' ?>">
        <span>⌂</span> Home
    </a>

    <a href="index.php?page=profil"
       class="<?= $currentPage === 'profil' ? 'active' : '' ?>">
        <span>▣</span> Profil
    </a>

    <a href="index.php?page=kontak"
       class="<?= $currentPage === 'kontak' ? 'active' : '' ?>">
        <span>✉</span> Kontak
    </a>

    <a href="index.php?page=dashboard"
       class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
        <span>▦</span> Dashboard
    </a>

    <a href="index.php?page=user/list"
       class="<?= $currentPage === 'user/list' ? 'active' : '' ?>">
        <span>▤</span> Data Barang
    </a>

    <a href="index.php?page=user/add"
       class="<?= $currentPage === 'user/add' ? 'active' : '' ?>">
        <span>＋</span> Tambah Barang
    </a>
</nav>

        <div class="sidebar-bottom">
            <p>PHP Modular Project</p>
            <small>Versi 1.0.0</small>
        </div>
    </aside>

    <div class="main-area">

        <header class="topbar">
            <div>
                <h3>Aplikasi Inventaris Barang</h3>
                <p>Kelola data barang dengan mudah</p>
            </div>

            <div class="admin-info">
                <div class="admin-avatar">A</div>
                <div>
                    <strong>Administrator</strong>
                    <small>Admin</small>
                </div>
            </div>
        </header>

        <main class="content">
