<?php
session_start();
require_once "config/koneksi.php";
require_once "config/fungsi.php";
wajibLogin();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: dashboard.php?pesan=" . urlencode("Data berhasil dihapus."));
exit;
?>