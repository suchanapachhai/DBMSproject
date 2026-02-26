<?php
include 'db.php';

// Set headers so browser knows it's a CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="students.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Add column headers
fputcsv($output, array('ID', 'Name', 'Gender', 'Email', 'Address'));

// Fetch all students
$result = mysqli_query($conn, "SELECT * FROM students");

// Add each student row to CSV
while($row = mysqli_fetch_assoc($result)){
    fputcsv($output, $row);
}

fclose($output);
exit();
?>