<?php
include 'template/header.php';
require_once '../config/database.php';

$sql = "SELECT * FROM v_detail_reservasi 
        ORDER BY tgl_reservasi DESC";

$result_laporan = $conn->query($sql);

?>

<h1 class="mb-4">Laporan Reservasi</h1>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Semua Riwayat Reservasi</h5>
                <a href="cetak_laporan.php" target="_blank" class="btn btn-danger">
                    <i class="bi bi-printer"></i> Cetak PDF
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Tgl Pesan</th>
                                <th>Nama Tamu</th>
                                <th>Tipe Kamar</th>
                                <th>No. Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result_laporan && $result_laporan->num_rows > 0):
                                $nomor = 1;
                                while ($row = $result_laporan->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td><?php echo $nomor++; ?></td>
                                        <td><?php echo date('d M Y, H:i', strtotime($row['tgl_reservasi'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_tamu']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_tipe']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nomor_kamar']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['tgl_checkin'])); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['tgl_checkout'])); ?></td>
                                        <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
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
                                            } elseif ($status == 'menunggu_konfirmasi') {
                                                $badge_class = 'bg-info text-dark';
                                            }
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo ucfirst(htmlspecialchars($status)); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                            else:
                                ?>
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <i>Belum ada data reservasi.</i>
                                    </td>
                                </tr>
                                <?php
                            endif;
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'template/footer.php';
?>