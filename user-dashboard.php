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
<title>User Complaint</title>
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

<h2>📢 Submit Your Complaint</h2>

<form action="submit_complaint.php" method="post" enctype="multipart/form-data">
<input type="text" name="product_id" placeholder="Product ID" required>


<textarea name="complaint" placeholder="Enter your complaint" required></textarea>

<label>Product Rating</label>
<select name="product_rating" required>
    <option value="">Select</option>
    <option value="1">⭐ 1</option>
    <option value="2">⭐⭐ 2</option>
    <option value="3">⭐⭐⭐ 3</option>
    <option value="4">⭐⭐⭐⭐ 4</option>
    <option value="5">⭐⭐⭐⭐⭐ 5</option>
</select>

<label>Service Rating</label>
<select name="service_rating" required>
    <option value="">Select</option>
    <option value="1">⭐ 1</option>
    <option value="2">⭐⭐ 2</option>
    <option value="3">⭐⭐⭐ 3</option>
    <option value="4">⭐⭐⭐⭐ 4</option>
    <option value="5">⭐⭐⭐⭐⭐ 5</option>
</select>

<input type="text" name="phone" placeholder="Phone Number" required>
<input type="file" name="file">

<button type="submit">🚀 Submit Complaint</button>
</form>

</div>
</div>

</body>
</html>
