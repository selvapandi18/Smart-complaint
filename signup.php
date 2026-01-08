<?php
include 'db.php';
$p = password_hash($_POST['password'], PASSWORD_DEFAULT);
$sql = "INSERT INTO users(name,email,password,address,phone) VALUES
('$_POST[name]','$_POST[email]','$p','$_POST[address]','$_POST[phone]')";
$conn->query($sql);
header('Location: login.html');
?>