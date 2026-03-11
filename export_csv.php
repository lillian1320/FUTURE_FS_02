<?php
session_start();

if(!isset($_SESSION['admin']) && !isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

include "config/db.php";

// Export all leads to CSV
$export_result = mysqli_query($conn, "SELECT * FROM leads ORDER BY id DESC");

$filename = "leads_export_" . date('Y-m-d') . ".csv";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// Header row
fputcsv($output, array('No', 'Name', 'Email', 'Phone', 'Status', 'Lead Source', 'Follow-up Date', 'Notes', 'Created By', 'Created At'));

// Data rows
$i = 1;
while($row = mysqli_fetch_assoc($export_result)){
    fputcsv($output, array(
        $i++,
        $row['name'],
        $row['email'],
        $row['phone'],
        $row['status'],
        $row['lead_source'],
        $row['follow_up_date'],
        $row['notes'],
        $row['created_by'],
        $row['created_at']
    ));
}

fclose($output);
exit();

?>
