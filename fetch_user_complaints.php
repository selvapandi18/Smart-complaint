<?php
session_start();
include 'db.php';

$email = $_SESSION['email'];
$result = $conn->query("SELECT * FROM complaints WHERE email='$email' ORDER BY id DESC");

if ($result->num_rows == 0) {
    echo "<p align='center'>No complaints found</p>";
    exit();
}

echo "<table>
<tr>
<th>ID</th>
<th>Product ID</th>
<th>Complaint</th>
<th>Sentiment</th>
<th>Status</th>
<th>Date</th>
</tr>";

while($row = $result->fetch_assoc()){
    $color = $row['status']=="Resolved" ? "green" :
             ($row['status']=="In Progress" ? "orange" : "red");

    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['product_id']}</td>
        
        <td>{$row['complaint']}</td>
        <td>{$row['sentiment']}</td>
        <td style='color:$color;font-weight:bold'>{$row['status']}</td>
        <td>{$row['created_at']}</td>
    </tr>";
}

echo "</table>";
