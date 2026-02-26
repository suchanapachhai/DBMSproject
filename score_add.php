<?php
session_start();
include 'db.php';

// Role-based access: only admin and teacher
if(!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'teacher')){
    echo "Access Denied! You do not have permission to add scores.";
    exit();
}

// Handle form submission
if(isset($_POST['save'])) {
    $student_id = intval($_POST['student_id']);
    $course_id  = intval($_POST['course_id']);
    $marks      = intval($_POST['marks']);
    $grade      = mysqli_real_escape_string($conn, $_POST['grade']);

    // Check if student and course exist
    $student_check = mysqli_query($conn, "SELECT * FROM students WHERE student_id = $student_id");
    $course_check  = mysqli_query($conn, "SELECT * FROM course WHERE course_id = $course_id");

    if(mysqli_num_rows($student_check) == 0){
        $error = "Invalid Student!";
    } elseif(mysqli_num_rows($course_check) == 0){
        $error = "Invalid Course!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO score (student_id, course_id, marks, grade) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiis", $student_id, $course_id, $marks, $grade);

        if(mysqli_stmt_execute($stmt)){
            $success = "Score Added Successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

// Fetch students and courses for dropdowns
$students = mysqli_query($conn, "SELECT student_id, student_name FROM students ORDER BY student_name ASC");
$courses  = mysqli_query($conn, "SELECT course_id, course_name FROM course ORDER BY course_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Score</title>
    <style>
        body { font-family: Arial; margin: 30px; background-color: #f4f4f4; }
        .container { max-width: 500px; margin: auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        input, select, button { width: 100%; padding: 10px; margin: 5px 0; border-radius: 4px; border: 1px solid #ddd; box-sizing: border-box; }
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
    <h2>Add Score</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post">
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php while($s = mysqli_fetch_assoc($students)): ?>
                <option value="<?php echo $s['student_id']; ?>"><?php echo htmlspecialchars($s['student_name']); ?></option>
            <?php endwhile; ?>
        </select>

        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php while($c = mysqli_fetch_assoc($courses)): ?>
                <option value="<?php echo $c['course_id']; ?>"><?php echo htmlspecialchars($c['course_name']); ?></option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="marks" placeholder="Marks" required>
        <input type="text" name="grade" placeholder="Grade" required>
        <button name="save" type="submit">Save</button>
    </form>
</div>
</body>
</html>