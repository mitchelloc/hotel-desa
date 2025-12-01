<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: tamu/index.php');
    }
    exit;
}

$result_kamar = $conn->query("SELECT * FROM tipe_kamar ORDER BY harga_per_malam ASC");

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Desa | Nimati Penginapan View Pedesaan</title>
    <link rel="icon" type="image/png" href="assets/img/ikon.png"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('assets/img/kamar/kamar2.jpg');

            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            align-items: center;
            color: white;
            text-align: left;
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.5);
        }

        .hero-section h1,
        .hero-section p {
            text-align: left;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 2rem;
            color: #007bff;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">Hotel Desa</a>

            <div class="ms-auto d-flex align-items-center">

                <a href="#kamar-section" class="nav-link text-white me-3">
                    Kamar
                </a>

                <a href="#kontak-section" class="nav-link text-white me-3">
                    Kontak
                </a>

                <a href="login.php" class="btn btn-primary">Login/Daftar</a>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <h1 class="display-1 fw-bold mb-3">Nikmati Ketenangan di Pedesaan</h1>
            <p class="lead mb-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, </p>
        </div>
    </header>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="section-title">Kenapa Memilih Kami?</h2>
                    <p class="lead">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, </p>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Morbi pharetra mauris quis purus bibendum pharetra.
                        </li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Mauris tincidunt arcu id felis pharetra vehicula.
                        </li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <img src="assets/img/kamar/luar.jpg" class="img-fluid rounded shadow-lg" alt="Hotel Lobby">
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="kamar-section">
        <div class="container">
            <h2 class="section-title text-center">Pilihan Tipe Kamar</h2>
            <div class="row g-4">
                <?php if ($result_kamar->num_rows > 0): ?>
                    <?php while ($kamar = $result_kamar->fetch_assoc()): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0">
                                <?php if (!empty($kamar['foto'])): ?>
                                    <!-- Pastikan path ke foto benar -->
                                    <img src="assets/img/kamar/<?php echo htmlspecialchars($kamar['foto']); ?>" class="card-img-top"
                                        alt="<?php echo htmlspecialchars($kamar['nama_tipe']); ?>"
                                        style="height: 250px; object-fit: cover;">
                                <?php else: ?>
                                    <img src="https://placehold.co/400x250/333/fff?text=Tipe+Kamar" class="card-img-top"
                                        alt="Tidak ada foto">
                                <?php endif; ?>

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold"><?php echo htmlspecialchars($kamar['nama_tipe']); ?></h5>
                                    <p class="card-text text-muted small">
                                        <?php echo nl2br(htmlspecialchars($kamar['deskripsi'])); ?>
                                    </p>

                                    <div class="mt-auto pt-3">
                                        <h4 class="text-success mb-3">
                                            Rp <?php echo number_format($kamar['harga_per_malam'], 0, ',', '.'); ?>
                                            <small class="text-muted fs-6">/ malam</small>
                                        </h4>
                                        <!-- Tombol diarahkan ke login -->
                                        <a href="login.php" class="btn btn-primary w-100"><i class="bi bi-calendar-check"></i>
                                            Pesan Sekarang</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-warning text-center">Maaf, saat ini belum ada tipe kamar yang tersedia.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="section-title text-center" id="kontak-section">Hubungi Kami</h2>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow-sm border-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex align-items-center">
                                <i class="bi bi-geo-alt-fill fs-4 text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Alamat</h6>
                                    <p class="mb-0 text-muted">Jalan Dulu, Capek Pesan Kamar</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="bi bi-telephone-fill fs-4 text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Telepon</h6>
                                    <p class="mb-0 text-muted">+62 12 3456 7890 (Reservasi 24 Jam)</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="bi bi-envelope-fill fs-4 text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Email</h6>
                                    <p class="mb-0 text-muted">reservasi@hoteldesa.com</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="bi bi-clock-fill fs-4 text-primary me-3"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Jam Kerja</h6>
                                    <p class="mb-0 text-muted">Layanan check-in/out 24/7</p>
                                </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <footer class="text-center p-4 mt-5 bg-dark text-white">
        Copyright &copy; <?php echo date('Y'); ?> Hotel Desa | mitchpro - pens
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php $conn->close(); ?>