<?php
session_start();
include "db.php";

$positive = $conn->query("SELECT COUNT(*) c FROM complaints WHERE sentiment='Positive'")->fetch_assoc()['c'];
$neutral  = $conn->query("SELECT COUNT(*) c FROM complaints WHERE sentiment='Neutral'")->fetch_assoc()['c'];
$negative = $conn->query("SELECT COUNT(*) c FROM complaints WHERE sentiment='Negative'")->fetch_assoc()['c'];

$total = $positive + $neutral + $negative;
?>

<!DOCTYPE html>
<html>
<head>
<title>Sentiment Chart</title>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Plugin for percentage labels -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<style>
body{
    font-family: Arial;
    background:#f4f6f8;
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
.container{
    width:40%;      /* ✅ reduced size */
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
}
canvas{
    max-width:100%;
}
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
<h3 align="center">Complaint Sentiment (%)</h3>
<canvas id="pieChart"></canvas>
</div>

<script>
Chart.register(ChartDataLabels);

new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Positive', 'Neutral', 'Negative'],
        datasets: [{
            data: [<?= $positive ?>, <?= $neutral ?>, <?= $negative ?>],
            backgroundColor: ['green','orange','red']
        }]
    },
    options: {
        plugins: {
            datalabels: {
                color: '#fff',
                font: {
                    weight: 'bold',
                    size: 14
                },
                formatter: (value) => {
                    let total = <?= $total ?>;
                    let percentage = ((value / total) * 100).toFixed(1);
                    return percentage + '%';
                }
            },
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

</body>
</html>
