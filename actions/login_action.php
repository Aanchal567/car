<?php
session_start();
include("../config/db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

$user = mysqli_fetch_assoc($result);

if ($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    // 🔥 IMPORTANT REDIRECT
    header("Location: ../pages/available_cars.php");
    exit();

} else {
    echo "Invalid credentials";
}
?>