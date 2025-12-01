<?php
include 'template/header.php';
require_once '../config/database.php';

$message = '';
$message_type = '';

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_tambah'])) {

    $tipe_id = $_POST['tipe_id'];
    $nomor_kamar = $_POST['nomor_kamar'];
    $status = $_POST['status']; 

    $stmt_cek = $conn->prepare("SELECT id FROM kamar WHERE nomor_kamar = ?");
    $stmt_cek->bind_param("s", $nomor_kamar);
    $stmt_cek->execute();
    $result_cek = $stmt_cek->get_result();

    if ($result_cek->num_rows > 0) {
        $message = "Nomor kamar '$nomor_kamar' sudah ada di database.";
        $message_type = "danger";
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO kamar (tipe_id, nomor_kamar, status) 
                                        VALUES (?, ?, ?)");
        $stmt_insert->bind_param("iss", $tipe_id, $nomor_kamar, $status);

        if ($stmt_insert->execute()) {
            $_SESSION['message'] = "Kamar baru ($nomor_kamar) berhasil ditambahkan.";
            $_SESSION['message_type'] = "success";
            header('Location: status_kamar.php');
            exit;
        } else {
            $message = "Error: " . $stmt_insert->error;
            $message_type = "danger";
        }
        $stmt_insert->close();
    }
    $stmt_cek->close();
}

$result_tipe_kamar = $conn->query("SELECT id, nama_tipe FROM tipe_kamar ORDER BY nama_tipe ASC");

$sql_join = "SELECT k.id, k.nomor_kamar, k.status, tk.nama_tipe, tk.harga_per_malam
            FROM kamar k
            JOIN tipe_kamar tk ON k.tipe_id = tk.id
            ORDER BY k.nomor_kamar ASC";
$result_kamar = $conn->query($sql_join);

?>

<h1 class="mb-4">Kelola Ruangan Kamar</h1>

<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Ruangan Kamar Baru</h5>
            </div>
            <div class="card-body">
                <form action="status_kamar.php" method="POST">

                    <div class="mb-3">
                        <label for="tipe_id" class="form-label">Tipe Kamar</label>
                        <select class="form-select" id="tipe_id" name="tipe_id" required>
                            <option value="">-- Pilih Tipe Kamar --</option>
                            <?php
                            if ($result_tipe_kamar->num_rows > 0) {
                                while ($tipe = $result_tipe_kamar->fetch_assoc()) {
                                    echo '<option value="' . $tipe['id'] . '">' . htmlspecialchars($tipe['nama_tipe']) . '</option>';
                                }
                                $result_tipe_kamar->data_seek(0);
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nomor_kamar" class="form-label">Nomor Kamar</label>
                        <input type="text" class="form-control" id="nomor_kamar" name="nomor_kamar"
                            placeholder="Contoh: 101, 102A, 205" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status Awal</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="tersedia">Tersedia</option>
                            <option value="perbaikan">Dalam Perbaikan</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="submit_tambah" class="btn btn-primary">
                            Tambah Ruangan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Daftar Ruangan Kamar Fisik</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nomor Kamar</th>
                                <th>Tipe Kamar</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result_kamar->num_rows > 0):
                                $nomor = 1;
                                while ($row = $result_kamar->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td><?php echo $nomor++; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['nomor_kamar']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['nama_tipe']); ?></td>
                                        <td>Rp <?php echo number_format($row['harga_per_malam'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'tersedia'): ?>
                                                <span class="badge bg-success">Tersedia</span>
                                            <?php elseif ($row['status'] == 'perbaikan'): ?>
                                                <span class="badge bg-warning text-dark">Perbaikan</span>
                                            <?php else: ?>
                                                <span
                                                    class="badge bg-danger"><?php echo ucfirst(htmlspecialchars($row['status'])); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="edit_status_kamar.php?id=<?php echo $row['id']; ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="delete_status_kamar.php?id=<?php echo $row['id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus kamar <?php echo $row['nomor_kamar']; ?>?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                            else:
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <i>Belum ada data ruangan kamar. Silakan tambah data baru.</i>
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
    </div>
</div>
<?php
include 'template/footer.php';
$conn->close();
?>