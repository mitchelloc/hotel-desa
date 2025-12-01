<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "ID ruangan tidak ditemukan.";
    $_SESSION['message_type'] = "danger";
    header('Location: status_kamar.php');
    exit;
}

$id_kamar = $_GET['id'];

try {
    $stmt_delete = $conn->prepare("DELETE FROM kamar WHERE id = ?");
    $stmt_delete->bind_param("i", $id_kamar);

    if ($stmt_delete->execute()) {
        $_SESSION['message'] = "Data ruangan kamar berhasil dihapus.";
        $_SESSION['message_type'] = "success";
    } else {
        if ($stmt_delete->errno == 1451) {
            $_SESSION['message'] = "Gagal menghapus: Ruangan ini memiliki riwayat reservasi.";
            $_SESSION['message_type'] = "danger";
        } else {
            $_SESSION['message'] = "Gagal menghapus data: " . $stmt_delete->error;
            $_SESSION['message_type'] = "danger";
        }
    }
    $stmt_delete->close();

} catch (Exception $e) {
    $_SESSION['message'] = "Terjadi kesalahan: " . $e->getMessage();
    $_SESSION['message_type'] = "danger";
}

$conn->close();
header('Location: status_kamar.php');
exit;
?>