<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function wajibLogin() {
    if (empty($_SESSION['login'])) {
        header("Location: login.php");
        exit;
    }
}
?>