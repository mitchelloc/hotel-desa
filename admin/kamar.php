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
$upload_dir = "../assets/img/kamar/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_tambah'])) {

    $nama_tipe = $_POST['nama_tipe'];
    $deskripsi = $_POST['deskripsi'];
    $harga_per_malam = $_POST['harga_per_malam'];

    $nama_file_foto = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

        $foto = $_FILES['foto'];
        $nama_asli = $foto['name'];
        $tmp_name = $foto['tmp_name'];
        $ukuran_file = $foto['size'];
        $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

        $nama_file_foto = time() . '-' . uniqid() . '.' . $ext;
        $target_file = $upload_dir . $nama_file_foto;

        $allowed_ext = ['jpg', 'jpeg', 'png'];
        if (in_array($ext, $allowed_ext) && $ukuran_file < 2000000) { 

            if (move_uploaded_file($tmp_name, $target_file)) {
            } else {
                $message = "Maaf, terjadi kesalahan saat meng-upload file.";
                $message_type = "danger";
                $nama_file_foto = null; 
            }
        } else {
            $message = "Maaf, hanya file JPG, JPEG, PNG di bawah 2MB yang diizinkan.";
            $message_type = "danger";
        }
    }

    if (empty($message)) {
        $stmt = $conn->prepare("INSERT INTO tipe_kamar (nama_tipe, deskripsi, harga_per_malam, foto) 
                                VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $nama_tipe, $deskripsi, $harga_per_malam, $nama_file_foto);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Tipe kamar baru berhasil ditambahkan!";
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

$result_kamar = $conn->query("SELECT * FROM tipe_kamar ORDER BY id DESC");

?>

<h1 class="mb-4">Kelola Tipe Kamar</h1>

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
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Tipe Kamar Baru</h5>
            </div>
            <div class="card-body">

                <form action="kamar.php" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label for="nama_tipe" class="form-label">Nama Tipe Kamar</label>
                        <input type="text" class="form-control" id="nama_tipe" name="nama_tipe" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga per Malam (Rp)</label>
                        <input type="number" class="form-control" id="harga" name="harga_per_malam" required>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Kamar (Req 10)</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg, image/png">
                        <small class="form-text text-muted">Hanya .jpg, .jpeg, .png (Maks 2MB)</small>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="submit_tambah" class="btn btn-primary">
                            Tambah Data
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Daftar Tipe Kamar</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Foto</th>
                                <th>Nama Tipe</th>
                                <th>Harga</th>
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
                                        <td>
                                            <?php if (!empty($row['foto'])): ?>
                                                <img src="../assets/img/kamar/<?php echo htmlspecialchars($row['foto']); ?>"
                                                    alt="<?php echo htmlspecialchars($row['nama_tipe']); ?>" width="100"
                                                    class="img-thumbnail">
                                            <?php else: ?>
                                                <img src="https://via.placeholder.com/100" alt="Tidak ada foto" width="100"
                                                    class="img-thumbnail">
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['nama_tipe']); ?></td>
                                        <td>Rp <?php echo number_format($row['harga_per_malam'], 0, ',', '.'); ?></td>
                                        <td>
                                            <a href="edit_kamar.php?id=<?php echo $row['id']; ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <a href="delete_kamar.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus data ini?');">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                endwhile;
                            else:
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <i>Belum ada data. Silakan tambah data baru.</i>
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