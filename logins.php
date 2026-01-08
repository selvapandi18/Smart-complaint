<?php
session_start();
include 'db.php';

if (empty($_POST['email']) || empty($_POST['password'])) {
    die("Email or password missing");
}

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['email'] = $user['email'];
    $_SESSION['role']  = $user['role'];   // VERY IMPORTANT

    if (isset($_POST['admin']) && $user['role'] == 'admin') {
        header("Location: admin-dashboard.php");
    } else {
        header("Location: user-dashboard.php");
    }
    exit();

} else {
    echo "<script>alert('Invalid email or password'); location.href='login.php';</script>";
}
?>
