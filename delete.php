<?php
require_once 'functions.php';
checkAdminSession();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit();
}

// Proses hapus mobil
$response = callAPI('DELETE', '/admin/mobil/' . $id);

if ($response['status'] === 204) {
    $_SESSION['message'] = "Mobil berhasil dihapus";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['message'] = $response['data']['error'] ?? "Gagal menghapus mobil";
    $_SESSION['message_type'] = "danger";
}

header("Location: dashboard.php");
exit();
?>