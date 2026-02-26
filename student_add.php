<?php
session_start();
include 'db.php';

// Step 2: Role-based access check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Access Denied! You do not have permission to add students.";
    exit();
}

// Handle form submission
if(isset($_POST['add_student'])){
    // Get and sanitize input
    $name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } else {
        // Check for duplicate name (CASE-INSENSITIVE)
        $check_name = "SELECT student_id FROM students WHERE LOWER(student_name) = LOWER('$name')";
        $name_result = mysqli_query($conn, $check_name);
        $name_exists = mysqli_num_rows($name_result) > 0;
        
        // Check for duplicate email (CASE-INSENSITIVE)
        $check_email = "SELECT student_id FROM students WHERE LOWER(email) = LOWER('$email')";
        $email_result = mysqli_query($conn, $check_email);
        $email_exists = mysqli_num_rows($email_result) > 0;
        
        // Build error message based on what duplicates exist
        $errors = [];
        if ($name_exists) {
            $errors[] = "Student name '$name' already exists!";
        }
        if ($email_exists) {
            $errors[] = "Email '$email' is already registered!";
        }
        if (!empty($errors)) {
            $error = implode("<br>", $errors);
        } else {
            // Find the smallest available ID
            $find_id_query = "SELECT 
                CASE 
                    WHEN NOT EXISTS (SELECT 1 FROM students) THEN 1
                    ELSE (
                        SELECT MIN(t1.student_id + 1)
                        FROM students t1
                        LEFT JOIN students t2 ON t1.student_id + 1 = t2.student_id
                        WHERE t2.student_id IS NULL
                    )
                END as next_id";
            $id_result = mysqli_query($conn, $find_id_query);
            if (!$id_result) {
                $error = "Error finding available ID: " . mysqli_error($conn);
            } else {
                $id_row = mysqli_fetch_assoc($id_result);
                $next_id = $id_row['next_id'];
                
                // Insert student into database// 
                $sql = "INSERT INTO students (student_id, student_name, gender, email, address) 
                        VALUES (?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);  
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "issss", $next_id, $name, $gender, $email, $address);
                    
                    // redirect on success//
                    if(mysqli_stmt_execute($stmt)){
                       header("Location: student_view.php");
                       exit();
                    } else {
                        $error = "Error: " . mysqli_error($conn);
                    }
                    
                    // Close statement
                    mysqli_stmt_close($stmt);
                } else {
                    $error = "Error preparing statement: " . mysqli_error($conn);
                }
            }
        }
    }
}

//displays total student 
$count_query = "SELECT COUNT(*) as total FROM students";
$count_result = mysqli_query($conn, $count_query);
$total_students = mysqli_fetch_assoc($count_result)['total'];

// displays existing students for reference
$data_query = "SELECT student_name, email FROM students ORDER BY student_name";
$data_result = mysqli_query($conn, $data_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 30px; 
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            text-align: center;
        }
        input, select, textarea { 
            padding: 8px; 
            margin: 5px 0; 
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        input[type="submit"] { 
            width: 100%;
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .success { 
            color: green; 
            padding: 10px;
            background-color: #d4edda;
            border-radius: 4px;
            margin: 10px 0;
        }
        .error { 
            color: red; 
            padding: 10px;
            background-color: #f8d7da;
            border-radius: 4px;
            margin: 10px 0;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .info-box {
            background-color: #e7f3ff;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        .warning-text {
            color: #856404;
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
            margin-top: 2px;
            display: none;
        }
        .exists {
            border: 2px solid #ffc107 !important;
            background-color: #fff3cd !important;
        }
        .reference-list {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
            border: 1px solid #ddd;
            max-height: 200px;
            overflow-y: auto;
        }
        .reference-list h4 {
            margin-top: 0;
            color: #555;
        }
        .reference-list ul {
            margin: 0;
            padding-left: 20px;
        }
        .reference-list li {
            margin-bottom: 5px;
            font-size: 14px;
        }
        .email-text {
            color: #666;
            font-size: 12px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Add New Student</h2>
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    
    <div class="info-box">
        <strong>Total Students:</strong> <?php echo $total_students; ?>
    </div>
    
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    
    <form method="post" id="studentForm">
        <label for="student_name">Student Name:</label>
        <input type="text" id="student_name" name="student_name" required 
               placeholder="Enter full name" onkeyup="checkField(this.value, 'name')">
        <div id="name_warning" class="warning-text"></div>
        
        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select><br>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required 
               placeholder="Enter email address" onkeyup="checkField(this.value, 'email')">
        <div id="email_warning" class="warning-text"></div>
        
        <label for="address">Address:</label>
        <textarea id="address" name="address" required 
                  placeholder="Enter full address"></textarea><br>
        
        <input type="submit" name="add_student" value="Add Student">
    </form>
    
    <!-- Display existing students -->
    <?php if(mysqli_num_rows($data_result) > 0): ?>
    <div class="reference-list">
        <h4>Existing Students:</h4>
        <ul>
            <?php 
            mysqli_data_seek($data_result, 0);
            while($row = mysqli_fetch_assoc($data_result)): 
            ?>
                <li>
                    <strong><?php echo htmlspecialchars($row['student_name']); ?></strong>
                    <span class="email-text">(<?php echo htmlspecialchars($row['email']); ?>)</span>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
    <?php endif; ?>
</div>

<script>
// Pass PHP data to JavaScript
var existingData = <?php 
    mysqli_data_seek($data_result, 0);
    $data = [];
    while($row = mysqli_fetch_assoc($data_result)) {
        $data[] = [
            'name' => strtolower($row['student_name']),
            'email' => strtolower($row['email'])
        ];
    }
    echo json_encode($data); 
?>;
//real time duplicate check//
function checkField(value, field) {
    if(value.trim() === '') {
        document.getElementById(field + '_warning').style.display = 'none';
        document.getElementById(field).classList.remove('exists');
        return;
    }
    
    var lowercaseValue = value.toLowerCase();
    var exists = false;
    
    if(field === 'name') {
        exists = existingData.some(item => item.name === lowercaseValue);
    } else if(field === 'email') {
        exists = existingData.some(item => item.email === lowercaseValue);
    }
    
    var warningDiv = document.getElementById(field + '_warning');
    var inputField = document.getElementById(field);
    
    if(exists) {
        warningDiv.innerHTML = '⚠️ This ' + field + ' already exists!';
        warningDiv.style.display = 'block';
        inputField.classList.add('exists');
    } else {
        warningDiv.style.display = 'none';
        inputField.classList.remove('exists');
    }
}

// Add form submission warning
document.getElementById('studentForm').onsubmit = function(e) {
    var nameWarning = document.getElementById('name_warning');
    var emailWarning = document.getElementById('email_warning');
    
    if(nameWarning.style.display === 'block' || emailWarning.style.display === 'block') {
        return confirm('Warning: Duplicate information detected!\n\nName exists: ' + 
                      (nameWarning.style.display === 'block' ? 'YES' : 'NO') + '\n' +
                      'Email exists: ' + (emailWarning.style.display === 'block' ? 'YES' : 'NO') + 
                      '\n\nDo you still want to continue?');
    }
    return true;
};
</script>
</body>
</html>