<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'tamu') {
    header('Location: ../index.php');
    exit;
}

$tamu_name = htmlspecialchars($_SESSION['nama']);
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tamu - Hotel Desa</title>
    <link rel="icon" type="image/png" href="../assets/img/ikon.png"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">

            <a class="navbar-brand" href="../tamu/index.php">Hotel Desa</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavTamu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavTamu">

                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>"
                            href="../tamu/index.php">Pilihan Kamar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'riwayat_reservasi.php') ? 'active' : ''; ?>"
                            href="../tamu/riwayat_reservasi.php">Riwayat Reservasi Saya</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center" style="gap: 0.75rem;">
                    <span class="navbar-text text-white">
                        Halo, <?php echo $tamu_name; ?>
                    </span>
                    <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                </div>

            </div> 

        </div>
    </nav>