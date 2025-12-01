<?php
include 'template/header.php';
require_once '../config/database.php';

$res_tipe_kamar = $conn->query("SELECT COUNT(id) AS total FROM tipe_kamar");
$total_tipe_kamar = $res_tipe_kamar->fetch_assoc()['total'];

$res_ruangan = $conn->query("SELECT COUNT(id) AS total FROM kamar");
$total_ruangan = $res_ruangan->fetch_assoc()['total'];

$res_pending = $conn->query("SELECT COUNT(id) AS total FROM reservasi WHERE status_pembayaran = 'pending'");
$total_pending = $res_pending->fetch_assoc()['total'];

$res_tamu = $conn->query("SELECT COUNT(id) AS total FROM users WHERE role = 'tamu'");
$total_tamu = $res_tamu->fetch_assoc()['total'];

$conn->close();

?>

<h1 class="mb-4">Dashboard Admin</h1>

<div class="row mb-5">
    <div class="col-12">
        <div class="alert alert-info shadow-sm" role="alert">
            <h4 class="alert-heading">Selamat Datang, <?php echo $admin_name; ?>!</h4>
            <p>Ini adalah ringkasan performa website dan data hotel Anda. Segera tindak lanjuti reservasi yang masih
                berstatus Pending.</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-3">
        <div class="card bg-warning text-dark shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase fw-bold small">Reservasi Pending</div>
                        <div class="h2 mb-0"><?php echo $total_pending; ?></div>
                    </div>
                    <i class="bi bi-clock-history fs-1 opacity-50"></i>
                </div>
                <a href="laporan_reservasi.php" class="small text-dark stretched-link mt-2 d-block">Lihat Detail
                    Laporan</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card bg-primary text-white shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase fw-bold small">Tipe Kamar (Master)</div>
                        <div class="h2 mb-0"><?php echo $total_tipe_kamar; ?></div>
                    </div>
                    <i class="bi bi-door-open fs-1 opacity-50"></i>
                </div>
                <a href="kamar.php" class="small text-white stretched-link mt-2 d-block">Kelola Data Master</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card bg-success text-white shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase fw-bold small">Total Ruangan Fisik</div>
                        <div class="h2 mb-0"><?php echo $total_ruangan; ?></div>
                    </div>
                    <i class="bi bi-key fs-1 opacity-50"></i>
                </div>
                <a href="status_kamar.php" class="small text-white stretched-link mt-2 d-block">Kelola Status Kamar</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card bg-info text-dark shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-uppercase fw-bold small">Total Tamu Terdaftar</div>
                        <div class="h2 mb-0"><?php echo $total_tamu; ?></div>
                    </div>
                    <i class="bi bi-person-check fs-1 opacity-50"></i>
                </div>
                <a href="laporan_reservasi.php" class="small text-dark stretched-link mt-2 d-block">Lihat Semua Data
                    User</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0">Aktivitas Cepat</h5>
            </div>
            <div class="card-body">
                <p>Gunakan menu di sidebar untuk mengakses fitur utama hotel.</p>
                <ul>
                    <li><a href="laporan_reservasi.php">Laporan Reservasi</a>: Kelola data pembayaran dan riwayat.</li>
                    <li><a href="kamar.php">Kelola Tipe Kamar</a>: Tambah/Edit harga dan deskripsi kamar.</li>
                </ul>
            </div>
        </div>
    </div>
</div>


<?php
include 'template/footer.php';
?>