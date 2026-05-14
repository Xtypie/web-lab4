<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    setcookie("last_submission", date('Y-m-d H:i:s'), time() + 3600, "/");
}

header("Location: index.php");
exit;