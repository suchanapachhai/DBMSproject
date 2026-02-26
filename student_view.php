<?php
session_start();
include 'db.php';
$search = '';
if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}
if(!empty($search)){
    $sql = "SELECT * FROM students 
            WHERE student_id LIKE '%$search%' 
               OR student_name LIKE '%$search%' 
               OR email LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM students";
}
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 90%; }
        th, td { border: 1px solid #888; padding: 10px; text-align: left; }
        th { background-color: #ccc; }
    </style>
</head>
<body>
<h2>All Students</h2>
<a href="dashboard.php">Back to Dashboard</a><br><br>
<form method="GET" action="student_view.php">
    <input type="text" name="search" placeholder="Search by ID, Name, or Email">
    <input type="submit" value="Search">
</form>
<br>
<a href="export_csv.php" class="btn btn-success mb-3">Export CSV</a>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Email</th>
        <th>Address</th>
        <th>Action</th>
    </tr>
    <?php
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>".$row['student_id']."</td>
                    <td>".$row['student_name']."</td>
                    <td>".$row['gender']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['address']."</td>
                    <td>
                        <a href='student_edit.php?student_id=".$row['student_id']."'>Edit</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No students found</td></tr>";
    }
    ?>
</table>
</body>
</html>