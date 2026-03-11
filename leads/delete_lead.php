<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['admin']) && !isset($_SESSION['user_id'])){
    header("Location: ../dashboard.php");
    exit();
}

include "../config/db.php";

$id = $_GET['id'];

// Get the lead
$result = mysqli_query($conn, "SELECT * FROM leads WHERE id=$id");
$row = mysqli_fetch_assoc($result);

// Get current user's identifier (for both admin and regular users)
$current_user_id = '';
if(isset($_SESSION['admin'])) {
    $current_user_id = $_SESSION['admin'];
} elseif(isset($_SESSION['username'])) {
    $current_user_id = $_SESSION['username'];
}

// Check if user is admin or owner
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
$is_owner = false;

// Check ownership - compare current user with created_by
if($current_user_id && !empty($row['created_by'])) {
    if(strpos($row['created_by'], $current_user_id) !== false) {
        $is_owner = true;
    }
}

if(!$is_admin && !$is_owner){
    header("Location: ../dashboard.php");
    exit();
}

// Delete the lead
mysqli_query($conn, "DELETE FROM leads WHERE id=$id");

header("Location: ../dashboard.php");

?>

