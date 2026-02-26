<?php
session_start();
include 'db.php';

// Check if user is logged in
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Get logged-in user role
$username = $_SESSION['username'];
$user_result = mysqli_query($conn, "SELECT role FROM users WHERE username='$username'");
$user_row = mysqli_fetch_assoc($user_result);
$user_role = $user_row['role'];

// Handle deletion - only allow if role is admin
if($user_role === 'admin' && isset($_POST['delete_courses'])){
    if(isset($_POST['selected_courses']) && is_array($_POST['selected_courses'])){
        $selected = $_POST['selected_courses'];
        $ids = implode(",", array_map('intval', $selected));
        // Delete associated scores
        mysqli_query($conn, "DELETE FROM score WHERE course_id IN ($ids)");
        // Delete courses
        if(mysqli_query($conn, "DELETE FROM course WHERE course_id IN ($ids)")){
            $success = "Selected courses deleted successfully!";
        } else {
            $error = "Error deleting courses: " . mysqli_error($conn);
        }
    } else {
        $error = "Please select at least one course to delete.";
    }
}

// Fetch all courses with student count
$query = "SELECT c.*, (SELECT COUNT(*) FROM score WHERE course_id = c.course_id) as student_count FROM course c";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Courses</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ---------- Full CSS from your previous code ---------- */
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Poppins', sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #e9edf5 100%); min-height:100vh; padding:20px; }
        .back-link { display:inline-block; margin-bottom:20px; color:#00BAE2; text-decoration:none; font-weight:500; transition:all 0.3s ease; }
        .back-link:hover { color:#E7ABFF; transform:translateX(-5px); }
        .container { max-width:1200px; margin:0 auto; background:white; border-radius:20px; padding:30px; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        h2 { color:#333; margin-bottom:25px; display:flex; align-items:center; gap:10px; font-size:28px; }
        h2 i { color:#00BAE2; }
        .alert { padding:15px 20px; border-radius:10px; margin-bottom:25px; display:flex; align-items:center; gap:10px; animation:slideIn 0.3s ease-out; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        @keyframes slideIn { from { opacity:0; transform:translateY(-10px);} to {opacity:1; transform:translateY(0);} }
        table { width:100%; border-collapse:collapse; margin-bottom:25px; background:white; border-radius:10px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
        th { background: linear-gradient(135deg, #E7ABFF 0%, #00BAE2 100%); color:white; font-weight:600; padding:15px; text-align:left; }
        td { padding:15px; border-bottom:1px solid #eee; color:#555; }
        tr:hover { background:#f9f9f9; }
        .checkbox-column { width:50px; text-align:center; }
        input[type="checkbox"] { width:18px; height:18px; cursor:pointer; accent-color:#00BAE2; }
        .select-all-container { display:flex; align-items:center; gap:10px; padding:15px; background:#f8f9fa; border-radius:10px; margin-bottom:20px; }
        .select-all-container label { display:flex; align-items:center; gap:8px; color:#555; cursor:pointer; font-weight:500; }
        .delete-btn { background:#ff6b6b; color:white; border:none; padding:12px 25px; border-radius:8px; font-size:16px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:10px; transition:all 0.3s ease; }
        .delete-btn:hover { background:#ff5252; transform:translateY(-2px); box-shadow:0 5px 15px rgba(255,107,107,0.3); }
        .delete-btn:disabled { background:#ccc; cursor:not-allowed; transform:none; box-shadow:none; }
        .delete-btn i { font-size:16px; }
        .student-count { background:#e3f2fd; color:#00BAE2; padding:3px 8px; border-radius:20px; font-size:12px; font-weight:600; margin-left:10px; }
        .empty-message { text-align:center; padding:40px; color:#888; font-style:italic; }
        .empty-message i { font-size:48px; color:#ddd; margin-bottom:15px; display:block; }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    <div class="container">
        <h2><i class="fas fa-book"></i> Course List</h2>

        <?php if(isset($success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" onsubmit="return confirmDelete()">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php if($user_role === 'admin'): ?>
                    <div class="select-all-container">
                        <label>
                            <input type="checkbox" id="selectAll" onclick="toggleAll(this)">
                            <span>Select All Courses</span>
                        </label>
                    </div>
                <?php endif; ?>
                <table>
                    <tr>
                        <?php if($user_role === 'admin'): ?>
                            <th class="checkbox-column"><i class="fas fa-check-square"></i></th>
                        <?php endif; ?>
                        <th>ID</th>
                        <th>Course Name</th>
                        <th>Course Code</th>
                        <th>Credits</th>
                        <th>Students Enrolled</th>
                    </tr>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <?php if($user_role === 'admin'): ?>
                                <td class="checkbox-column">
                                    <input type="checkbox" name="selected_courses[]" value="<?php echo $row['course_id']; ?>" class="course-checkbox">
                                </td>
                            <?php endif; ?>
                            <td><?php echo $row['course_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['course_code']); ?></td>
                            <td><?php echo $row['credits']; ?></td>
                            <td><span class="student-count"><i class="fas fa-users"></i> <?php echo $row['student_count']; ?> students</span></td>
                        </tr>
                    <?php endwhile; ?>
                </table>

                <?php if($user_role === 'admin'): ?>
                    <button type="submit" name="delete_courses" class="delete-btn" id="deleteBtn" disabled>
                        <i class="fas fa-trash-alt"></i> Delete Selected Courses
                    </button>
                <?php endif; ?>

            <?php else: ?>
                <div class="empty-message">
                    <i class="fas fa-book-open"></i>
                    <p>No courses found in the database.</p>
                    <a href="course_add.php" style="color:#00BAE2; text-decoration:none; margin-top:10px; display:inline-block;">
                        <i class="fas fa-plus-circle"></i> Add your first course
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <script>
        <?php if($user_role === 'admin'): ?>
        function toggleAll(source) {
            const checkboxes = document.getElementsByClassName('course-checkbox');
            for(let i=0; i<checkboxes.length; i++) {
                checkboxes[i].checked = source.checked;
            }
            updateDeleteButton();
        }
        function updateDeleteButton() {
            const checkboxes = document.getElementsByClassName('course-checkbox');
            const deleteBtn = document.getElementById('deleteBtn');
            let checked = false;
            for(let i=0;i<checkboxes.length;i++){
                if(checkboxes[i].checked){ checked=true; break; }
            }
            deleteBtn.disabled = !checked;
        }
        document.addEventListener('DOMContentLoaded', function(){
            const checkboxes = document.getElementsByClassName('course-checkbox');
            for(let i=0;i<checkboxes.length;i++){
                checkboxes[i].addEventListener('change', updateDeleteButton);
            }
        });
        function confirmDelete() {
            const checkboxes = document.getElementsByClassName('course-checkbox');
            let selectedCount = 0;
            for(let i=0;i<checkboxes.length;i++){
                if(checkboxes[i].checked) selectedCount++;
            }
            if(selectedCount===0){ alert('Please select at least one course to delete.'); return false; }
            return confirm(`Are you sure you want to delete ${selectedCount} selected course(s)? This will also delete all associated scores!`);
        }
        <?php else: ?>
        function confirmDelete(){ return true; } // non-admins cannot delete
        <?php endif; ?>
    </script>
</body>
</html>