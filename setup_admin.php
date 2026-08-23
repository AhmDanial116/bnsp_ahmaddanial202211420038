<?php
require_once "config/koneksi.php";
$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)
    ON DUPLICATE KEY UPDATE password = VALUES(password)");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

echo "<h2>Admin siap digunakan.</h2>";
echo "<p>Username: <b>admin</b><br>Password: <b>admin123</b></p>";
echo '<p><a href="login.php">Ke halaman login</a></p>';
?>