<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

/* Count complaints */
$total = $conn->query("SELECT COUNT(*) AS c FROM complaints")->fetch_assoc()['c'];
$positive = $conn->query("SELECT COUNT(*) AS c FROM complaints WHERE sentiment='Positive'")->fetch_assoc()['c'];
$negative = $conn->query("SELECT COUNT(*) AS c FROM complaints WHERE sentiment='Negative'")->fetch_assoc()['c'];
$neutral  = $conn->query("SELECT COUNT(*) AS c FROM complaints WHERE sentiment='Neutral'")->fetch_assoc()['c'];

/* Status counts */
$pending = $conn->query("SELECT COUNT(*) AS c FROM complaints WHERE status='Pending'")->fetch_assoc()['c'];
$progress = $conn->query("SELECT COUNT(*) AS c FROM complaints WHERE status='In Progress'")->fetch_assoc()['c'];
$resolved = $conn->query("SELECT COUNT(*) AS c FROM complaints WHERE status='Resolved'")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body{
    font-family:Segoe UI;
    background:#f4f6fb;
}
.container{
    width:90%;
    margin:auto;
}
nav{
    background:#0d6efd;
    padding:12px;
    border-radius:8px;
}
nav a{
    color:white;
    margin-right:15px;
    text-decoration:none;
    font-weight:bold;
}
.row{
    display:flex;
    gap:20px;
    margin-top:25px;
}
.box{
    flex:1;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    text-align:center;
}
.box h2{
    font-size:32px;
    margin:10px 0;
}
.box p{
    font-size:18px;
    color:#555;
}
.blue{border-top:6px solid #0d6efd;}
.green{border-top:6px solid #198754;}
.red{border-top:6px solid #dc3545;}
.gray{border-top:6px solid #6c757d;}
.orange{border-top:6px solid #fd7e14;}
.purple{border-top:6px solid #6f42c1;}
</style>
</head>

<body>
    <center>
<nav>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="sentiment-chart.php">Sentiment Chart</a>
    <a href="details.php">details</a>
    <a href="logout.php" style="float:right;">Logout</a>
</nav>
</center>

<div class="container">

<h2>📊 Complaint Analytics</h2>

<!-- Sentiment Section -->
<div class="row">
    <div class="box blue">
        <p>Total Complaints</p>
        <h2><?= $total ?></h2>
    </div>
    <div class="box green">
        <p>Positive</p>
        <h2><?= $positive ?></h2>
    </div>
    <div class="box red">
        <p>Negative</p>
        <h2><?= $negative ?></h2>
    </div>
    <div class="box gray">
        <p>Neutral</p>
        <h2><?= $neutral ?></h2>
    </div>
</div>

<h2 style="margin-top:40px;">📌 Complaint Status</h2>

<!-- Status Section -->
<div class="row">
    <div class="box orange">
        <p>Pending</p>
        <h2><?= $pending ?></h2>
    </div>
    <div class="box purple">
        <p>In Progress</p>
        <h2><?= $progress ?></h2>
    </div>
    <div class="box green">
        <p>Resolved</p>
        <h2><?= $resolved ?></h2>
    </div>
</div>

</div>

</body>
</html>
