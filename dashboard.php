<?php
session_start();
require_once "config/koneksi.php";
require_once "config/fungsi.php";
wajibLogin();

$result = $conn->query("SELECT * FROM mahasiswa ORDER BY id DESC");
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard - Skenario 3 BNSP</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <header>
        <div class="brand">
            <div class="brand-text">
                <b>Aplikasi Data Mahasiswa</b>
            </div>
        </div>
        <div class="user-area">
            <span>Login sebagai <b><?= e($_SESSION["username"]) ?></b></span>
            <a class="logout" href="logout.php">Keluar</a>
        </div>
    </header>
    <main>
        <?php if (!empty($_GET["pesan"])): ?><div class="success"><?= e($_GET["pesan"]) ?></div><?php endif; ?>
        <div class="toolbar">
            <div>
                <div class="page-kicker">Manajemen Data</div>
                <h1>Data Mahasiswa</h1>
                <p class="muted">Kelola data mahasiswa yang tersimpan pada database MySQL.</p>
            </div>
            <a class="btn" href="tambah.php">+ Tambah Data</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($row["nim"]) ?></td>
                            <td><?= e($row["nama"]) ?></td>
                            <td><?= e($row["jurusan"]) ?></td>
                            <td>
                                <a class="btn small secondary" href="edit.php?id=<?= (int)$row["id"] ?>">Edit</a>
                                <a class="btn small danger" href="hapus.php?id=<?= (int)$row["id"] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($result->num_rows === 0): ?>
                        <tr>
                            <td colspan="5" class="center">Belum ada data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>