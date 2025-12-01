<?php
include 'template/header.php';
require_once '../config/database.php';

$message = '';
$message_type = '';
$kamar = null;
$id_kamar = $_GET['id'] ?? null;

$upload_dir = "../assets/img/kamar/";

if (!$id_kamar) {
    $_SESSION['message'] = "Permintaan tidak valid. ID tidak ditemukan.";
    $_SESSION['message_type'] = "danger";
    header('Location: kamar.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_update'])) {

    $nama_tipe = $_POST['nama_tipe'];
    $deskripsi = $_POST['deskripsi'];
    $harga_per_malam = $_POST['harga_per_malam'];
    $foto_lama = $_POST['foto_lama'];

    $nama_file_foto = $foto_lama;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

        $foto = $_FILES['foto'];
        $tmp_name = $foto['tmp_name'];
        $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

        $nama_file_foto = time() . '-' . uniqid() . '.' . $ext;
        $target_file = $upload_dir . $nama_file_foto;

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        if (in_array($ext, $allowed_ext) && $foto['size'] < 2000000) {

            if (move_uploaded_file($tmp_name, $target_file)) {
                if (!empty($foto_lama) && file_exists($upload_dir . $foto_lama)) {
                    unlink($upload_dir . $foto_lama);
                }
            } else {
                $message = "Gagal meng-upload foto baru.";
                $message_type = "danger";
                $nama_file_foto = $foto_lama;
            }
        } else {
            $message = "File tidak valid (Hanya JPG/PNG di bawah 2MB).";
            $message_type = "danger";
            $nama_file_foto = $foto_lama;
        }
    }

    if (empty($message)) {
        $stmt = $conn->prepare("UPDATE tipe_kamar SET 
                                nama_tipe = ?, 
                                deskripsi = ?, 
                                harga_per_malam = ?, 
                                foto = ? 
                                WHERE id = ?");
        $stmt->bind_param("ssdsi", $nama_tipe, $deskripsi, $harga_per_malam, $nama_file_foto, $id_kamar);

        if ($stmt->execute()) {
            // KIRIM PESAN SUKSES & REDIRECT
            $_SESSION['message'] = "Data tipe kamar berhasil diperbarui!";
            $_SESSION['message_type'] = "success";
            header('Location: kamar.php');
            exit;
        } else {
            $message = "Error: " . $stmt->error;
            $message_type = "danger";
        }
        $stmt->close();
    }
}

$stmt_select = $conn->prepare("SELECT * FROM tipe_kamar WHERE id = ?");
$stmt_select->bind_param("i", $id_kamar);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows == 1) {
    $kamar = $result->fetch_assoc();
} else {
    $_SESSION['message'] = "Data kamar tidak ditemukan.";
    $_SESSION['message_type'] = "danger";
    header('Location: kamar.php');
    exit;
}
$stmt_select->close();
$conn->close();

?>

<h1 class="mb-4">Edit Tipe Kamar</h1>

<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit:
                    <?php echo htmlspecialchars($kamar['nama_tipe']); ?>
                </h5>
            </div>
            <div class="card-body">

                <form action="edit_kamar.php?id=<?php echo $id_kamar; ?>" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($kamar['foto']); ?>">

                    <div class="mb-3">
                        <label for="nama_tipe" class="form-label">Nama Tipe Kamar</label>
                        <input type="text" class="form-control" id="nama_tipe" name="nama_tipe"
                            value="<?php echo htmlspecialchars($kamar['nama_tipe']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi"
                            rows="3"><?php echo htmlspecialchars($kamar['deskripsi']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga per Malam (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga_per_malam"
                            value="<?php echo htmlspecialchars($kamar['harga_per_malam']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Saat Ini:</label><br>
                        <?php if (!empty($kamar['foto'])): ?>
                            <img src="../assets/img/kamar/<?php echo htmlspecialchars($kamar['foto']); ?>"
                                alt="<?php echo htmlspecialchars($kamar['nama_tipe']); ?>" width="150"
                                class="img-thumbnail mb-2">
                        <?php else: ?>
                            <p><i>Tidak ada foto</i></p>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Ganti Foto (Opsional)</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg, image/png">
                        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="kamar.php" class="btn btn-secondary me-md-2">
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