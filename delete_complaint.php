<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $conn->query("DELETE FROM complaints WHERE id=$id");

    header("Location: admin-dashboard.php");
    exit();
}
?>

