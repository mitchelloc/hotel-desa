<?php
require_once 'template/header.php';
require_once '../config/database.php'; 

$tamu_name = htmlspecialchars($_SESSION['nama']);
$user_id = $_SESSION['user_id'];

$message = '';
$message_type = '';

$id_tipe = $_GET['id_tipe'] ?? null;
if (!$id_tipe) {
    header('Location: index.php');
    exit;
}

$stmt_tipe = $conn->prepare("SELECT * FROM tipe_kamar WHERE id = ?");
$stmt_tipe->bind_param("i", $id_tipe);
$stmt_tipe->execute();
$result_tipe = $stmt_tipe->get_result();

if ($result_tipe->num_rows == 0) {
    header('Location: index.php');
    exit;
}
$tipe_kamar = $result_tipe->fetch_assoc();
$stmt_tipe->close();


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_reservasi'])) {

    $tgl_checkin = $_POST['tgl_checkin'];
    $tgl_checkout = $_POST['tgl_checkout'];
    $today = date('Y-m-d');

    if ($tgl_checkout <= $tgl_checkin) {
        $message = "Tanggal Check-out harus setelah Tanggal Check-in.";
        $message_type = "danger";
    } elseif ($tgl_checkin < $today) {
        $message = "Tanggal Check-in tidak boleh di masa lalu.";
        $message_type = "danger";
    } else {

        $sql_cari_kamar = "SELECT id FROM kamar
                        WHERE tipe_id = ? 
                        AND status = 'tersedia'
                        AND id NOT IN (
                            SELECT DISTINCT kamar_id FROM reservasi
                            WHERE status_pembayaran != 'batal'
                            AND (
                                (tgl_checkin < ? AND tgl_checkout > ?) OR
                                (tgl_checkin < ? AND tgl_checkout > ?) OR
                                (tgl_checkin >= ? AND tgl_checkout <= ?)
                            )
                        )
                        LIMIT 1";

        $stmt_cari = $conn->prepare($sql_cari_kamar);
        $stmt_cari->bind_param("issssss", $id_tipe, $tgl_checkout, $tgl_checkin, $tgl_checkout, $tgl_checkin, $tgl_checkin, $tgl_checkout);
        $stmt_cari->execute();
        $result_kamar_tersedia = $stmt_cari->get_result();

        if ($result_kamar_tersedia->num_rows > 0) {
            $kamar_dipesan = $result_kamar_tersedia->fetch_assoc();
            $kamar_id_dipesan = $kamar_dipesan['id'];

            $date1 = new DateTime($tgl_checkin);
            $date2 = new DateTime($tgl_checkout);
            $interval = $date1->diff($date2);
            $jumlah_malam = $interval->days;

            $total_harga = $jumlah_malam * $tipe_kamar['harga_per_malam'];

            $stmt_insert = $conn->prepare("INSERT INTO reservasi 
                                (user_id, kamar_id, tgl_checkin, tgl_checkout, total_harga, status_pembayaran) 
                                VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmt_insert->bind_param("iissd", $user_id, $kamar_id_dipesan, $tgl_checkin, $tgl_checkout, $total_harga);

            if ($stmt_insert->execute()) {
                $_SESSION['message'] = "Reservasi Anda berhasil dibuat! Silakan lakukan pembayaran.";
                $_SESSION['message_type'] = "success";
                header('Location: riwayat_reservasi.php');
                exit;
            } else {
                $message = "Terjadi kesalahan saat menyimpan reservasi.";
                $message_type = "danger";
            }
            $stmt_insert->close();

        } else {
            $message = "Maaf, kamar '" . htmlspecialchars($tipe_kamar['nama_tipe']) . "' penuh untuk tanggal yang Anda pilih.";
            $message_type = "warning";
        }
        $stmt_cari->close();
    }
}
$conn->close();

?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">

            <a href="index.php" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Kembali memilih kamar
            </a>

            <h1 class="mb-4">Form Reservasi</h1>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="row g-0">
                    <div class="col-md-5">
                        <img src="../assets/img/kamar/<?php echo htmlspecialchars($tipe_kamar['foto']); ?>"
                            class="img-fluid rounded-start"
                            alt="<?php echo htmlspecialchars($tipe_kamar['nama_tipe']); ?>"
                            style="height: 100%; object-fit: cover;">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4">
                            <h2 class="card-title"><?php echo htmlspecialchars($tipe_kamar['nama_tipe']); ?></h2>
                            <p class="card-text text-muted">
                                <?php echo nl2br(htmlspecialchars($tipe_kamar['deskripsi'])); ?>
                            </p>
                            <h3 class="text-success my-3">
                                Rp <?php echo number_format($tipe_kamar['harga_per_malam'], 0, ',', '.'); ?>
                                <small class="text-muted fs-6">/ malam</small>
                            </h3>

                            <hr>

                            <form action="reservasi.php?id_tipe=<?php echo $id_tipe; ?>" method="POST">
                                <h5 class="mb-3">Pilih Tanggal</h5>
                                <div class="mb-3">
                                    <label for="tgl_checkin" class="form-label">Tanggal Check-in</label>
                                    <input type="date" class="form-control" id="tgl_checkin" name="tgl_checkin"
                                        min="<?php echo date('Y-m-d'); ?>"
                                        value="<?php echo $_POST['tgl_checkin'] ?? date('Y-m-d'); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="tgl_checkout" class="form-label">Tanggal Check-out</label>
                                    <input type="date" class="form-control" id="tgl_checkout" name="tgl_checkout"
                                        min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                                        value="<?php echo $_POST['tgl_checkout'] ?? ''; ?>" required>
                                </div>
                                <div class="d-grid mt-4">
                                    <button type="submit" name="submit_reservasi" class="btn btn-primary btn-lg">
                                        Cari Ketersediaan & Pesan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
require_once 'template/footer.php';
?>