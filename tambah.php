<?php
session_start();
require_once "config/koneksi.php";
require_once "config/fungsi.php";
wajibLogin();

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim = trim($_POST["nim"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $jurusan = trim($_POST["jurusan"] ?? "");

    if ($nim === "" || $nama === "" || $jurusan === "") {
        $error = "Semua data wajib diisi.";
    } else {
        $stmt = $conn->prepare("INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nim, $nama, $jurusan);
        if ($stmt->execute()) {
            header("Location: dashboard.php?pesan=" . urlencode("Data berhasil ditambahkan."));
            exit;
        }
        $error = ($conn->errno == 1062) ? "NIM sudah terdaftar." : "Data gagal disimpan.";
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <main class="form-page">
        <div class="card">
            <div class="page-kicker">Form Data</div>
            <h1>Tambah Mahasiswa</h1>
            <p class="muted">Lengkapi data di bawah ini.</p>
            <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post">
                <label>NIM</label><input name="nim" value="<?= e($_POST["nim"] ?? "") ?>" required>
                <label>Nama</label><input name="nama" value="<?= e($_POST["nama"] ?? "") ?>" required>
                <label>Jurusan</label><input name="jurusan" value="<?= e($_POST["jurusan"] ?? "") ?>" required>
                <div class="actions"><button>Simpan</button><a class="btn secondary" href="dashboard.php">Kembali</a></div>
            </form>
        </div>
    </main>
</body>

</html>