<?php
session_start();
include "../config/db.php";

$username = $_POST['username'];
$password = $_POST['password'];

// Check admin table first
$admin_query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$admin_result = mysqli_query($conn, $admin_query);

if(mysqli_num_rows($admin_result) > 0){
    $_SESSION['admin'] = $username;
    $_SESSION['role'] = 'admin';
    header("Location: ../dashboard.php");
    exit();
}

// Check users table
$user_query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$user_result = mysqli_query($conn, $user_query);

if(mysqli_num_rows($user_result) > 0){
    $user_row = mysqli_fetch_assoc($user_result);
    $_SESSION['user_id'] = $user_row['id'];
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $user_row['role'];
    header("Location: ../dashboard.php");
    exit();
}

// Invalid login - redirect back with error
header("Location: ../index.php?error=invalid");
exit();

?>

