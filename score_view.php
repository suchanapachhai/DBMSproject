<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Get logged-in user role
$username = $_SESSION['username'];
$user_result = mysqli_query($conn, "SELECT role FROM users WHERE username='$username'");
$user_row = mysqli_fetch_assoc($user_result);
$user_role = $user_row['role'];

// Handle delete action - only admin allowed
if($user_role === 'admin' && isset($_POST['delete_scores'])){
    if(isset($_POST['selected_scores']) && is_array($_POST['selected_scores'])){
        $selected = $_POST['selected_scores'];
        $ids = implode(",", array_map('intval', $selected));
        $delete_query = "DELETE FROM score WHERE score_id IN ($ids)";
        if(mysqli_query($conn, $delete_query)){
            $success = "Selected scores deleted successfully!";
        } else {
            $error = "Error deleting scores: " . mysqli_error($conn);
        }
    } else {
        $error = "Please select at least one score to delete.";
    }
}

// Fetch all scores with student and course details
$query = "SELECT s.score_id,
                 stu.student_name,
                 stu.student_id,
                 c.course_name,
                 s.marks,
                 s.grade
          FROM score s
          JOIN students stu ON s.student_id = stu.student_id
          JOIN course c ON s.course_id = c.course_id
          ORDER BY s.score_id DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Scores</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family:'Poppins', sans-serif; background: linear-gradient(135deg,#f5f7fa 0%,#e9edf5 100%); min-height:100vh; padding:20px; }
        .back-link { display:inline-block; margin-bottom:20px; color:#00BAE2; text-decoration:none; font-weight:500; }
        .container { max-width:1200px; margin:0 auto; background:white; border-radius:20px; padding:30px; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
        table { width:100%; border-collapse:collapse; margin-bottom:25px; border-radius:10px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
        th { background: linear-gradient(135deg,#E7ABFF 0%,#00BAE2 100%); color:white; padding:15px; text-align:left; }
        td { padding:15px; border-bottom:1px solid #eee; color:#555; }
        tr:hover { background:#f9f9f9; }
        .checkbox-column { width:50px; text-align:center; }
        input[type="checkbox"] { width:18px; height:18px; cursor:pointer; accent-color:#00BAE2; }
        .delete-btn { background:#ff6b6b; color:white; border:none; padding:12px 25px; border-radius:8px; font-size:16px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:10px; transition:all 0.3s ease; }
        .delete-btn:hover { background:#ff5252; transform:translateY(-2px); box-shadow:0 5px 15px rgba(255,107,107,0.3); }
        .delete-btn:disabled { background:#ccc; cursor:not-allowed; transform:none; box-shadow:none; }
        .grade-badge { display:inline-block; padding:5px 12px; border-radius:20px; font-weight:600; font-size:14px; }
        .grade-a { background:#d4edda; color:#155724; }
        .grade-b { background:#cce5ff; color:#004085; }
        .grade-c { background:#fff3cd; color:#856404; }
        .grade-d { background:#ffe5d0; color:#fd7e14; }
        .grade-f { background:#f8d7da; color:#721c24; }
        .empty-message { text-align:center; padding:40px; color:#888; font-style:italic; }
        .empty-message i { font-size:48px; color:#ddd; margin-bottom:15px; display:block; }
    </style>
</head>
<body>
<a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

<div class="container">
    <h2><i class="fas fa-chart-line"></i> Score / Marksheet</h2>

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
                    <span>Select All Scores</span>
                </label>
            </div>
            <?php endif; ?>

            <table>
                <tr>
                    <?php if($user_role === 'admin'): ?><th class="checkbox-column"><i class="fas fa-check-square"></i></th><?php endif; ?>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Course Name</th>
                    <th>Marks</th>
                    <th>Grade</th>
                </tr>

                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <?php if($user_role === 'admin'): ?>
                    <td class="checkbox-column">
                        <input type="checkbox" name="selected_scores[]" value="<?php echo $row['score_id']; ?>" class="score-checkbox">
                    </td>
                    <?php endif; ?>
                    <td><?php echo $row['student_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                    <td><?php echo $row['marks']; ?></td>
                    <td><span class="grade-badge grade-<?php echo strtolower($row['grade']); ?>"><?php echo $row['grade']; ?></span></td>
                </tr>
                <?php endwhile; ?>
            </table>

            <?php if($user_role === 'admin'): ?>
                <button type="submit" name="delete_scores" class="delete-btn" id="deleteBtn" disabled>
                    <i class="fas fa-trash-alt"></i> Delete Selected Scores
                </button>
            <?php endif; ?>

        <?php else: ?>
            <div class="empty-message">
                <i class="fas fa-chart-bar"></i>
                <p>No scores found in the database.</p>
                <a href="score_add.php"><i class="fas fa-plus-circle"></i> Add your first score</a>
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
<?php if($user_role === 'admin'): ?>
function toggleAll(source){
    const checkboxes = document.getElementsByClassName('score-checkbox');
    for(let i=0;i<checkboxes.length;i++){ checkboxes[i].checked=source.checked; }
    updateDeleteButton();
}
function updateDeleteButton(){
    const checkboxes = document.getElementsByClassName('score-checkbox');
    const deleteBtn = document.getElementById('deleteBtn');
    let checked = false;
    for(let i=0;i<checkboxes.length;i++){ if(checkboxes[i].checked){ checked=true; break; } }
    deleteBtn.disabled = !checked;
}
document.addEventListener('DOMContentLoaded', function(){
    const checkboxes = document.getElementsByClassName('score-checkbox');
    for(let i=0;i<checkboxes.length;i++){ checkboxes[i].addEventListener('change', updateDeleteButton); }
});
function confirmDelete(){
    const checkboxes = document.getElementsByClassName('score-checkbox');
    let selectedCount = 0;
    for(let i=0;i<checkboxes.length;i++){ if(checkboxes[i].checked) selectedCount++; }
    if(selectedCount===0){ alert('Please select at least one score to delete.'); return false; }
    return confirm(`Are you sure you want to delete ${selectedCount} selected score(s)?`);
}
<?php else: ?>
function confirmDelete(){ return true; }
<?php endif; ?>
</script>
</body>
</html>