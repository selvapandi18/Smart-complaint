<?php
session_start();
include 'db.php';
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>
<link rel="stylesheet" href="assets/user-dashboard.css">
</head>

<body>

<nav class="navbar">
    <a href="user-dashboard.php">Complaint</a>
    <a href="user-status.php">Status</a>
    <a href="user-profile.php">Profile</a>
    <a href="logouts.php" class="logout">Logout</a>
</nav>

<div class="wrapper">
<div class="card">

<h2>👤 My Profile</h2>

<p><b>Name:</b> <?= $user['name'] ?></p>
<p><b>Email:</b> <?= $user['email'] ?></p>
<p><b>Phone:</b> <?= $user['phone'] ?? 'N/A' ?></p>
<p><b>Address:</b> <?= $user['address'] ?? 'N/A' ?></p>

</div>
</div>

</body>
</html>
