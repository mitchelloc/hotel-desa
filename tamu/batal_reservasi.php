<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'tamu') {
    header('Location: ../login.php');
    exit;
}

$id_reservasi = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$id_reservasi) {
    $_SESSION['message'] = "Permintaan tidak valid (ID tidak ditemukan).";
    $_SESSION['message_type'] = "danger";
    header('Location: riwayat_reservasi.php');
    exit;
}

try {
    $stmt_update = $conn->prepare("UPDATE reservasi SET 
                                status_pembayaran = 'batal' 
                                WHERE id = ? 
                                AND user_id = ? 
                                AND status_pembayaran = 'pending'");

    $stmt_update->bind_param("ii", $id_reservasi, $user_id);

    if ($stmt_update->execute()) {
        if ($stmt_update->affected_rows > 0) {
            $_SESSION['message'] = "Reservasi Anda telah berhasil dibatalkan.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal membatalkan reservasi (data tidak sesuai atau sudah diproses).";
            $_SESSION['message_type'] = "warning";
        }
    } else {
        $_SESSION['message'] = "Gagal menjalankan query: " . $stmt_update->error;
        $_SESSION['message_type'] = "danger";
    }
    $stmt_update->close();

} catch (Exception $e) {
    $_SESSION['message'] = "Terjadi kesalahan: " . $e->getMessage();
    $_SESSION['message_type'] = "danger";
}

$conn->close();
header('Location: riwayat_reservasi.php');
exit;
?>