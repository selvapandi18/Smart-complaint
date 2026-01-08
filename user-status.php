<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Complaint Status</title>
<link rel="stylesheet" href="assets/user-dashboard.css">

<script>
function loadStatus(){
    fetch("fetch_user_complaints.php")
    .then(res => res.text())
    .then(data => {
        document.getElementById("statusBox").innerHTML = data;
    });
}
setInterval(loadStatus, 5000);
window.onload = loadStatus;
</script>
</head>

<body>

<nav class="navbar">
    <a href="user-dashboard.php">Complaint</a>
    <a href="user-status.php">Status</a>
    <a href="user-profile.php">Profile</a>
    <a href="logouts.php" class="logout">Logout</a>
</nav>

<div class="wrapper">
<div class="card wide">

<h2>📊 Complaint Status</h2>
<div id="statusBox">Loading...</div>

</div>
</div>

</body>
</html>
