<?php
session_start();
require_once "config/koneksi.php";
require_once "config/fungsi.php";
wajibLogin();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) die("ID tidak valid.");

$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die("Data tidak ditemukan.");

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim = trim($_POST["nim"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $jurusan = trim($_POST["jurusan"] ?? "");

    if ($nim === "" || $nama === "" || $jurusan === "") {
        $error = "Semua data wajib diisi.";
    } else {
        $stmt = $conn->prepare("UPDATE mahasiswa SET nim=?, nama=?, jurusan=? WHERE id=?");
        $stmt->bind_param("sssi", $nim, $nama, $jurusan, $id);
        if ($stmt->execute()) {
            header("Location: dashboard.php?pesan=" . urlencode("Data berhasil diubah."));
            exit;
        }
        $error = "Data gagal diubah.";
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <main class="form-page">
        <div class="card">
            <div class="page-kicker">Form Data</div>
            <h1>Edit Mahasiswa</h1>
            <p class="muted">Lengkapi data di bawah ini.</p>
            <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post">
                <label>NIM</label><input name="nim" value="<?= e($_POST["nim"] ?? $data["nim"]) ?>" required>
                <label>Nama</label><input name="nama" value="<?= e($_POST["nama"] ?? $data["nama"]) ?>" required>
                <label>Jurusan</label><input name="jurusan" value="<?= e($_POST["jurusan"] ?? $data["jurusan"]) ?>" required>
                <div class="actions"><button>Simpan Perubahan</button><a class="btn secondary" href="dashboard.php">Kembali</a></div>
            </form>
        </div>
    </main>
</body>

</html>