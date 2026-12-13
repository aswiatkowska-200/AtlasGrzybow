<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 1) {
    header("Location: glowna.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === (int)$_SESSION['user_id']) {
    header("Location: admin.php?msg=self_error");
    exit();
}

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM users WHERE user_id = $id");
}

header("Location: admin.php?msg=deleted");
exit();
?>