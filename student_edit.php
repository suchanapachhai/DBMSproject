<?php
session_start();
include 'db.php';

// Step 2: Role-based access check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Access Denied! You do not have permission to edit student records.";
    exit();
}

// Check if student_id is provided
if (!isset($_GET['student_id'])) {
    header("Location: student_view.php");
    exit();
}

$student_id = intval($_GET['student_id']);

// Fetch existing student data
$result = mysqli_query($conn, "SELECT * FROM students WHERE student_id = $student_id");

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Student not found!";
    exit();
}

$row = mysqli_fetch_assoc($result);

// Update logic
if (isset($_POST['update'])) {

    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $gender       = mysqli_real_escape_string($conn, $_POST['gender']);
    $email        = mysqli_real_escape_string($conn, $_POST['email']);
    $address      = mysqli_real_escape_string($conn, $_POST['address']);

    $update_query = "UPDATE students 
                     SET student_name='$student_name',
                         gender='$gender',
                         email='$email',
                         address='$address'
                     WHERE student_id=$student_id";

    if (mysqli_query($conn, $update_query)) {
        header("Location: student_view.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">

    <label>Student Name:</label><br>
    <input type="text" name="student_name"
           value="<?php echo $row['student_name']; ?>" required><br><br>

    <label>Gender:</label><br>
    <select name="gender" required>
        <option value="Male" <?php if($row['gender']=="Male") echo "selected"; ?>>Male</option>
        <option value="Female" <?php if($row['gender']=="Female") echo "selected"; ?>>Female</option>
        <option value="Other" <?php if($row['gender']=="Other") echo "selected"; ?>>Other</option>
    </select><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"
           value="<?php echo $row['email']; ?>" required><br><br>

    <label>Address:</label><br>
    <textarea name="address" required><?php echo $row['address']; ?></textarea><br><br>

    <input type="submit" name="update" value="Update Student">

</form>

<br>
<a href="student_view.php">Back to Student List</a>

</body>
</html>