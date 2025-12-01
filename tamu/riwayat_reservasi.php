<?php
require_once 'template/header.php';
require_once '../config/database.php'; 

$tamu_name = htmlspecialchars($_SESSION['nama']);
$user_id = $_SESSION['user_id'];

$message = '';
$message_type = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

$sql_join = "SELECT 
                r.id AS reservasi_id, r.tgl_checkin, r.tgl_checkout, r.total_harga, r.status_pembayaran, r.tgl_reservasi,
                k.nomor_kamar, tk.nama_tipe, tk.foto
            FROM reservasi r
            JOIN kamar k ON r.kamar_id = k.id
            JOIN tipe_kamar tk ON k.tipe_id = tk.id
            WHERE r.user_id = ?
            ORDER BY r.tgl_reservasi DESC";

$stmt = $conn->prepare($sql_join);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_riwayat = $stmt->get_result();

$stmt->close();
$conn->close();
?>

<main class="container py-5">
    <h1 class="mb-4">Riwayat Reservasi Saya</h1>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kamar</th>
                            <th>Tanggal Check-in</th>
                            <th>Tanggal Check-out</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result_riwayat->num_rows > 0):
                            while ($row = $result_riwayat->fetch_assoc()):
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($row['foto'])): ?>
                                                <img src="../assets/img/kamar/<?php echo htmlspecialchars($row['foto']); ?>"
                                                    alt="<?php echo htmlspecialchars($row['nama_tipe']); ?>"
                                                    class="img-thumbnail me-3" style="width: 120px;">
                                            <?php else: ?>
                                                <img src="https://via.placeholder.com/120x80" alt="Tidak ada foto"
                                                    class="img-thumbnail me-3" style="width: 120px;">
                                            <?php endif; ?>
                                            <div>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($row['nama_tipe']); ?></h6>
                                                <small class="text-muted">No. Kamar:
                                                    <?php echo htmlspecialchars($row['nomor_kamar']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($row['tgl_checkin'])); ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['tgl_checkout'])); ?></td>
                                    <td>
                                        <strong>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></strong>
                                    </td>
                                    <td>
                                        <?php
                                        $status = $row['status_pembayaran'];
                                        $badge_class = 'bg-secondary';
                                        if ($status == 'pending') {
                                            $badge_class = 'bg-warning text-dark';
                                        } elseif ($status == 'lunas') {
                                            $badge_class = 'bg-success';
                                        } elseif ($status == 'batal') {
                                            $badge_class = 'bg-danger';
                                        }
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?> fs-6">
                                            <?php echo ucfirst(htmlspecialchars($status)); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        if ($row['status_pembayaran'] == 'pending'):
                                            ?>
                                            <a href="batal_reservasi.php?id=<?php echo $row['reservasi_id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?');">
                                                Batalkan
                                            </a>
                                            <?php
                                        endif;
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="6" class="text-center p-4">
                                    <i>Anda belum memiliki riwayat reservasi.</i><br>
                                    <a href="index.php" class="btn btn-primary btn-sm mt-2">Pesan Kamar Sekarang</a>
                                </td>
                            </tr>
                            <?php
                        endif;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php
require_once 'template/footer.php';
?>