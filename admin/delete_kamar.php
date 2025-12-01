<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['message'] = "ID kamar tidak ditemukan.";
    $_SESSION['message_type'] = "danger";
    header('Location: kamar.php');
    exit;
}

$id_kamar = $_GET['id'];
$upload_dir = "../assets/img/kamar/";

try {
    $stmt_select = $conn->prepare("SELECT foto FROM tipe_kamar WHERE id = ?");
    $stmt_select->bind_param("i", $id_kamar);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $file_foto = $row['foto'];

        if (!empty($file_foto) && file_exists($upload_dir . $file_foto)) {
            unlink($upload_dir . $file_foto);
        }
    }
    $stmt_select->close();

    $stmt_delete = $conn->prepare("DELETE FROM tipe_kamar WHERE id = ?");
    $stmt_delete->bind_param("i", $id_kamar);

    if ($stmt_delete->execute()) {
        $_SESSION['message'] = "Data tipe kamar berhasil dihapus.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal menghapus data: " . $stmt_delete->error;
        $_SESSION['message_type'] = "danger";
    }
    $stmt_delete->close();

} catch (Exception $e) {
    $_SESSION['message'] = "Terjadi kesalahan: " . $e->getMessage();
    $_SESSION['message_type'] = "danger";
}

$conn->close();
header('Location: kamar.php');
exit;
?>