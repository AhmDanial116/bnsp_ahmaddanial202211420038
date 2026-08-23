<?php
session_start();
require_once "config/koneksi.php";
require_once "config/fungsi.php";

if (!empty($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["login"] = true;
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - Skenario 3 BNSP</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-page">
    <div class="login-wrap">
        <div class="card login-card">
            <div class="login-top">
                <div class="page-kicker">Skenario 3 BNSP</div>
                <h1 class="login-title">Masuk ke Sistem</h1>
                <p class="muted">Aplikasi Data Mahasiswa berbasis PHP dan MySQL</p>
            </div>
            <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post">
                <label>Username</label>
                <input name="username" required autocomplete="username">
                <label>Password</label>
                <input type="password" name="password" required autocomplete="current-password">
                <button type="submit">Masuk</button>
            </form>
            <p class="hint">Akun demo: <b>admin</b> / <b>admin123</b></p>
        </div>
    </div>
</body>

</html>