<?php
session_start();
include 'db.php';

// Only admin can add courses
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Access Denied! You do not have permission to add courses.";
    exit();
}

// Handle form submission
if(isset($_POST['save'])) {
    $course_name = mysqli_real_escape_string($conn, $_POST['course']);
    $course_code = mysqli_real_escape_string($conn, $_POST['code']);
    $credits     = intval($_POST['credits']);

    $error = '';

    // Check if course with same name or code already exists
    $check_query = "SELECT * FROM course WHERE LOWER(course_name) = LOWER('$course_name')";
    if(!empty($course_code)){
        $check_query .= " OR LOWER(course_code) = LOWER('$course_code')";
    }
    $check_result = mysqli_query($conn, $check_query);

    if(mysqli_num_rows($check_result) > 0){
        $error = "Course already exists with the same name or code!";
    } else {
        // Insert the new course
        $stmt = mysqli_prepare($conn, "INSERT INTO course (course_name, course_code, credits) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssi", $course_name, $course_code, $credits);

        if(mysqli_stmt_execute($stmt)){
            // Redirect to course_view.php after successful addition
            header("Location: course_view.php");
            exit();
        } else {
            $error = "Error adding course: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <style>
        body { font-family: Arial; margin: 30px; background-color: #f4f4f4; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        input, button { width: 100%; padding: 10px; margin: 5px 0; border-radius: 4px; border: 1px solid #ddd; box-sizing: border-box; }
        button { background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 4px; margin: 10px 0; }
        a { display: inline-block; margin-bottom: 15px; text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<a href="dashboard.php">← Back to Dashboard</a>

<div class="container">
    <h2>Add Course</h2>

    <?php if(isset($error) && $error != '') echo "<p class='error'>$error</p>"; ?>

    <form method="post">
        <input type="text" name="course" placeholder="Course Name" required>
        <input type="text" name="code" placeholder="Course Code">
        <input type="number" name="credits" placeholder="Credits">
        <button name="save" type="submit">Save</button>
    </form>
</div>
</body>
</html>