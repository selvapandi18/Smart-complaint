<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* Queries */
$all = $conn->query("SELECT * FROM complaints ORDER BY id DESC");
$positive = $conn->query("SELECT * FROM complaints WHERE sentiment='Positive' ORDER BY id DESC");
$negative = $conn->query("SELECT * FROM complaints WHERE sentiment='Negative' ORDER BY id DESC");
$neutral  = $conn->query("SELECT * FROM complaints WHERE sentiment='Neutral' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(to right,#141e30,#243b55);
}
.container{
    background: white;
    width: 96%;
    margin: 30px auto;
    padding: 20px;
    border-radius: 12px;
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
.tabs{
    margin:20px 0;
    text-align:center;
}
.tabs button{
    padding:10px 18px;
    border:none;
    border-radius:6px;
    margin-right:8px;
    cursor:pointer;
    font-weight:bold;
}
.tabs .all{background:#6c757d;color:white;}
.tabs .pos{background:#28a745;color:white;}
.tabs .neg{background:#dc3545;color:white;}
.tabs .neu{background:#ffc107;color:black;}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th,td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}
th{
    background:#343a40;
    color:white;
}
.hide{ display:none; }

.btn{
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
    color:white;
    font-size:14px;
}
.view{ background:#17a2b8; }
.delete{ background:#dc3545; }
</style>

<script>
function showTab(tab){
    document.querySelectorAll(".tab-content").forEach(el=>{
        el.classList.add("hide");
    });
    document.getElementById(tab).classList.remove("hide");
}
</script>
</head>

<body>

<div class="container">
<center>
<nav>
    <a href="#">Dashboard</a>
    <a href="sentiment-chart.php">Sentiment Chart</a>
    <a href="details.php">details</a>
    <a href="logout.php" style="float:right;">Logout</a>
</nav>
</center>

<h2 align="center">Admin Dashboard</h2>

<div class="tabs">
    <button class="all" onclick="showTab('all')">All</button>
    <button class="pos" onclick="showTab('positive')">Positive</button>
    <button class="neg" onclick="showTab('negative')">Negative</button>
    <button class="neu" onclick="showTab('neutral')">Neutral</button>
</div>

<div id="all" class="tab-content"><?php showTable($all); ?></div>
<div id="positive" class="tab-content hide"><?php showTable($positive); ?></div>
<div id="negative" class="tab-content hide"><?php showTable($negative); ?></div>
<div id="neutral" class="tab-content hide"><?php showTable($neutral); ?></div>

</div>

</body>
</html>

<?php
function showTable($result){
    if($result->num_rows == 0){
        echo "<p style='text-align:center;'>No records found</p>";
        return;
    }

    echo "<table style='width:100%;border-collapse:collapse;margin-top:15px;'>
    <tr>
        <th style='background:#343a40;color:white;padding:10px;'>ID</th>
        <th style='background:#343a40;color:white;padding:10px;'>Email</th>
        <th style='background:#343a40;color:white;padding:10px;'>Product ID</th>
        <th style='background:#343a40;color:white;padding:10px;'>Complaint</th>
        <th style='background:#343a40;color:white;padding:10px;'>Product Rating</th>
        <th style='background:#343a40;color:white;padding:10px;'>Service Rating</th>
        <th style='background:#343a40;color:white;padding:10px;'>Phone</th>
        <th style='background:#343a40;color:white;padding:10px;'>View</th>
        <th style='background:#343a40;color:white;padding:10px;'>Sentiment</th>
        <th style='background:#343a40;color:white;padding:10px;'>Status</th>
        <th style='background:#343a40;color:white;padding:10px;'>Update</th>
        <th style='background:#343a40;color:white;padding:10px;'>Action</th>
    </tr>";

    while($row = $result->fetch_assoc()){
        echo "<tr style='text-align:center;'>

            <td style='border:1px solid #ccc;padding:8px;'>{$row['id']}</td>
            <td style='border:1px solid #ccc;padding:8px;'>{$row['email']}</td>
            <td style='border:1px solid #ccc;padding:8px;'>{$row['product_id']}</td>
            <td style='border:1px solid #ccc;padding:8px;'>{$row['complaint']}</td>
            <td style='border:1px solid #ccc;padding:8px;'>{$row['product_rating']}</td>
            <td style='border:1px solid #ccc;padding:8px;'>{$row['service_rating']}</td>
            <td style='border:1px solid #ccc;padding:8px;'>{$row['phone']}</td>

            <td style='border:1px solid #ccc;padding:8px;'>
                ".($row['file']
                ? "<a href='{$row['file']}' target='_blank'
                     style='background:#17a2b8;color:white;
                     padding:6px 10px;border-radius:5px;
                     text-decoration:none;'>View</a>"
                : "No File")."
            </td>

            <td style='border:1px solid #ccc;padding:8px;font-weight:bold;'>{$row['sentiment']}</td>

            <td style='border:1px solid #ccc;padding:8px;
                color:".($row['status']=='Resolved'?'green':($row['status']=='In Progress'?'orange':'red')).";
                font-weight:bold;'>
                {$row['status']}
            </td>

            <td style='border:1px solid #ccc;padding:8px;'>
                <form action='update_status.php' method='post' style='margin:0;'>
                    <input type='hidden' name='id' value='{$row['id']}'>
                    <select name='status'
                        style='padding:5px;border-radius:5px;'>
                        <option ".($row['status']=='Pending'?'selected':'').">Pending</option>
                        <option ".($row['status']=='In Progress'?'selected':'').">In Progress</option>
                        <option ".($row['status']=='Resolved'?'selected':'').">Resolved</option>
                    </select>
                    <br><br>
                    <button type='submit'
                        style='background:#28a745;color:white;
                        border:none;padding:6px 12px;
                        border-radius:5px;cursor:pointer;'>
                        Update
                    </button>
                </form>
            </td>

            <td style='border:1px solid #ccc;padding:8px;'>
                <a href='delete_complaint.php?id={$row['id']}'
                   onclick=\"return confirm('Delete this complaint?')\"
                   style='background:#dc3545;color:white;
                   padding:6px 12px;border-radius:5px;
                   text-decoration:none;'>
                   Delete
                </a>
            </td>

        </tr>";
    }

    echo "</table>";
}
?>

