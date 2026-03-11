<?php

include "../config/db.php";

// Check if form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $status = $_POST['status'];
    $lead_source = $_POST['lead_source'];
    $follow_up_date = $_POST['follow_up_date'];
    $notes = $_POST['notes'];

    // Check if email already exists (excluding current lead)
    $check_email = mysqli_query($conn, "SELECT id FROM leads WHERE email = '$email' AND id != $id");
    
    if(mysqli_num_rows($check_email) > 0) {
        // Email already exists for another lead, redirect back with error
        header("Location: edit_lead.php?id=$id&error=exists");
        exit();
    }

    $query = "UPDATE leads SET 
        name='$name',
        email='$email',
        phone='$phone',
        status='$status',
        lead_source='$lead_source',
        follow_up_date='$follow_up_date',
        notes='$notes' 
        WHERE id=$id";

    $result = mysqli_query($conn, $query);
    
    if($result) {
        header("Location: ../dashboard.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // If not POST, redirect to dashboard
    header("Location: ../dashboard.php");
    exit();
}

?>

