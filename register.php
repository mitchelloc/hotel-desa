<?php
session_start();
require_once 'config/database.php';

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_register'])) {

    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $kode_rahasia = $_POST['kode_rahasia'] ?? '';
    $role_user = 'tamu';
    $KODE_ADMIN_RAHASIA = "ADMIN"; // Kode admin

    if ($kode_rahasia === $KODE_ADMIN_RAHASIA) {
        $role_user = 'admin';
    }

    if (strlen($password) < 6) {
        $message = "Password harus minimal 6 karakter.";
        $message_type = "danger";
    } else {

        $hash_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (nama_lengkap, email, password, role, is_verified) 
                                VALUES (?, ?, ?, ?, 1)"); // 1 = Langsung Terverifikasi

        $stmt->bind_param("ssss", $nama_lengkap, $email, $hash_password, $role_user);

        if ($stmt->execute()) {

            $message = "Registrasi berhasil! Silakan <a href='login.php'>login di sini</a>.";
            $message_type = "success";

            header('Location: login.php');
            exit;

        } else {
            if ($conn->errno == 1062) {
                $message = "Email yang Anda masukkan sudah terdaftar.";
                $message_type = "danger";
            } else {
                $message = "Terjadi kesalahan. Silakan coba lagi. Error: " . $stmt->error;
                $message_type = "danger";
            }
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Hotel Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">Buat Akun Baru</h2>

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <form action="register.php" method="POST">
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email</label>
                                <input type="email" class="form-control" id="email" name="email" required autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" minlength="6"
                                    required autocomplete="new-password">
                            </div>
                            <div class="mb-3">
                                <label for="kode_rahasia" class="form-label">Kode ADMIN (Opsional)</label>
                                <input type="text" class="form-control" id="kode_rahasia" name="kode_rahasia">
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="submit_register" class="btn btn-primary">Daftar</button>
                            </div>
                        </form>
                        <p class="text-center mt-3">
                            Sudah punya akun? <a href="login.php">Login di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>