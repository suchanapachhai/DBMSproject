<?php
session_start();
include 'db.php';

// Step 2: Role-based access check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Access Denied! You do not have permission to delete students.";
    exit();
}

// If delete button is clicked
if(isset($_POST['delete_selected'])){

    if(isset($_POST['delete_ids'])){

        $ids = $_POST['delete_ids']; // array of selected IDs

        foreach($ids as $id){
            $delete_query = "DELETE FROM students WHERE student_id = $id";
            mysqli_query($conn, $delete_query);
        }

        $message = "Selected student(s) deleted successfully!";
    } else {
        $message = "Please select at least one student.";
    }
}

// Fetch students
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Students</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 90%; }
        th, td { border: 1px solid #888; padding: 10px; text-align: center; }
        th { background-color: #ccc; }
        button { padding: 8px 15px; background-color: grey; color: white; border: none; }
    </style>
</head>
<body>

<h2>Delete Students</h2>
<a href="dashboard.php">Back to Dashboard</a><br><br>

<?php if(isset($message)) echo "<p>$message</p>"; ?>

<form method="post">

<table>
    <tr>
        <th>Select</th>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Email</th>
    </tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
                <td><input type='checkbox' name='delete_ids[]' value='".$row['student_id']."'></td>
                <td>".$row['student_id']."</td>
                <td>".$row['student_name']."</td>
                <td>".$row['gender']."</td>
                <td>".$row['email']."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No students found</td></tr>";
}
?>

</table>

<br>
<button type="submit" name="delete_selected">Delete Selected</button>

</form>

</body>
</html>