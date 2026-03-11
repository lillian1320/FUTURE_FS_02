<?php
session_start();

include "../config/db.php";

// Check if form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $status = $_POST['status'];
    $lead_source = $_POST['lead_source'];
    $follow_up_date = $_POST['follow_up_date'];
    $notes = $_POST['notes'];

    // Get the user who created this lead
    $created_by = '';
    if(isset($_SESSION['admin'])) {
        $created_by = $_SESSION['admin'] . ' (Admin)';
    } elseif(isset($_SESSION['username'])) {
        $created_by = $_SESSION['username'];
    }

    // Check if email already exists
    $check_email = mysqli_query($conn, "SELECT id FROM leads WHERE email = '$email'");
    
    if(mysqli_num_rows($check_email) > 0) {
        // Email already exists, redirect back with error
        header("Location: add_lead.php?error=exists");
        exit();
    }

    $query = "INSERT INTO leads (name, email, phone, status, lead_source, follow_up_date, notes, created_by)
    VALUES ('$name', '$email', '$phone', '$status', '$lead_source', '$follow_up_date', '$notes', '$created_by')";

    $result = mysqli_query($conn, $query);
    
    if($result) {
        header("Location: ../dashboard.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // If not POST, redirect to add lead page
    header("Location: add_lead.php");
    exit();
}

?>

