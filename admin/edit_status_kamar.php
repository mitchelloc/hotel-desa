<?php
include 'template/header.php';
require_once '../config/database.php';

$message = '';
$message_type = '';
$ruangan = null; 
$id_ruangan = $_GET['id'] ?? null; 

if (!$id_ruangan) {
    $_SESSION['message'] = "Permintaan tidak valid. ID tidak ditemukan.";
    $_SESSION['message_type'] = "danger";
    header('Location: status_kamar.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_update'])) {

    $tipe_id = $_POST['tipe_id'];
    $nomor_kamar = $_POST['nomor_kamar'];
    $status = $_POST['status'];

    $stmt_cek = $conn->prepare("SELECT id FROM kamar WHERE nomor_kamar = ? AND id != ?");
    $stmt_cek->bind_param("si", $nomor_kamar, $id_ruangan);
    $stmt_cek->execute();
    $result_cek = $stmt_cek->get_result();

    if ($result_cek->num_rows > 0) {
        $message = "Nomor kamar '$nomor_kamar' sudah digunakan oleh kamar lain.";
        $message_type = "danger";
    } else {
        $stmt_update = $conn->prepare("UPDATE kamar SET 
                                        tipe_id = ?, 
                                        nomor_kamar = ?, 
                                        status = ? 
                                        WHERE id = ?");
        $stmt_update->bind_param("issi", $tipe_id, $nomor_kamar, $status, $id_ruangan);

        if ($stmt_update->execute()) {
            $_SESSION['message'] = "Data ruangan kamar berhasil diperbarui!";
            $_SESSION['message_type'] = "success";
            header('Location: status_kamar.php');
            exit;
        } else {
            $message = "Error: " . $stmt_update->error;
            $message_type = "danger";
        }
        $stmt_update->close();
    }
    $stmt_cek->close();
}

$stmt_select = $conn->prepare("SELECT * FROM kamar WHERE id = ?");
$stmt_select->bind_param("i", $id_ruangan);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows == 1) {
    $ruangan = $result->fetch_assoc();
} else {
    $_SESSION['message'] = "Data ruangan tidak ditemukan.";
    $_SESSION['message_type'] = "danger";
    header('Location: status_kamar.php');
    exit;
}
$stmt_select->close();

$result_tipe_kamar = $conn->query("SELECT id, nama_tipe FROM tipe_kamar");

$conn->close();

?>

<h1 class="mb-4">Edit Status Kamar</h1>

<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Ruangan:
                    <?php echo htmlspecialchars($ruangan['nomor_kamar']); ?></h5>
            </div>
            <div class="card-body">

                <form action="edit_status_kamar.php?id=<?php echo $id_ruangan; ?>" method="POST">

                    <div class="mb-3">
                        <label for="tipe_id" class="form-label">Tipe Kamar</label>
                        <select class="form-select" id="tipe_id" name="tipe_id" required>
                            <option value="">-- Pilih Tipe Kamar --</option>
                            <?php
                            if ($result_tipe_kamar->num_rows > 0) {
                                while ($tipe = $result_tipe_kamar->fetch_assoc()) {
                                    // Beri atribut 'selected' jika ID-nya cocok
                                    $selected = ($tipe['id'] == $ruangan['tipe_id']) ? 'selected' : '';
                                    echo '<option value="' . $tipe['id'] . '" ' . $selected . '>' . htmlspecialchars($tipe['nama_tipe']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nomor_kamar" class="form-label">Nomor Kamar</label>
                        <input type="text" class="form-control" id="nomor_kamar" name="nomor_kamar"
                            value="<?php echo htmlspecialchars($ruangan['nomor_kamar']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="tersedia" <?php echo ($ruangan['status'] == 'tersedia') ? 'selected' : ''; ?>>
                                Tersedia
                            </option>
                            <option value="perbaikan" <?php echo ($ruangan['status'] == 'perbaikan') ? 'selected' : ''; ?>>
                                Dalam Perbaikan
                            </option>
                            <option value="dipesan" <?php echo ($ruangan['status'] == 'dipesan') ? 'selected' : ''; ?>>
                                Dipesan (terisi)
                            </option>
                        </select>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="status_kamar.php" class="btn btn-secondary me-md-2">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" name="submit_update" class="btn btn-warning">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
<?php
include 'template/footer.php';
?>