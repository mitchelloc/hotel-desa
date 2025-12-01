<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache");
header("Expires: 0"); 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$admin_name = htmlspecialchars($_SESSION['nama']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Hotel Desa</title>
    <link rel="icon" type="image/png" href="../assets/img/ikon.png"> 

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="../assets/css/style.css" rel="stylesheet">

    <link href="../assets/css/admin_style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark fixed-top shadow-sm topbar">
        <div class="container-fluid">

            <button class="btn btn-outline-light me-2" id="sidebarToggleBtn" type="button">
                <i class="bi bi-list"></i>
            </button>

            <a class="navbar-brand me-auto" href="index.php">Admin Hotel</a>

            <div class="d-flex align-items-center text-white">
                <i class="bi bi-person-circle me-2"></i>
                <span><?php echo $admin_name; ?></span>
                <a href="../logout.php" class="btn btn-sm btn-danger ms-3">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>

        </div>
    </nav>

    <div class="sidebar">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="index.php"
                    class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : 'text-white'; ?>">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="kamar.php"
                    class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'kamar.php') ? 'active' : 'text-white'; ?>">
                    <i class="bi bi-door-open"></i>
                    Kelola Tipe Kamar
                </a>
            </li>
            <li class="nav-item">
                <a href="status_kamar.php"
                    class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'status_kamar.php') ? 'active' : 'text-white'; ?>">
                    <i class="bi bi-key"></i>
                    Status Kamar
                </a>
            </li>
            <li class="nav-item">
                <a href="laporan_reservasi.php"
                    class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'laporan_reservasi.php') ? 'active' : 'text-white'; ?>">
                    <i class="bi bi-journal-text"></i>
                    Laporan Reservasi
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">