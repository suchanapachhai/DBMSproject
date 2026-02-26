<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

// Get some statistics for the dashboard
$students_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];
$courses_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM course"))['total'];
$scores_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM score"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Student Information System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9edf5 100%);
            min-height: 100vh;
        }

        /* Header/Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            font-size: 28px;
            color: #00BAE2;
        }

        .logo span {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info i {
            font-size: 24px;
            color: #00BAE2;
        }

        .username {
            font-weight: 500;
            color: #333;
        }

        .logout-btn {
            background: #ff6b6b;
            color: white;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: #ff5252;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
        }

        /* Main Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Welcome Section */
        .welcome-section {
            background: linear-gradient(135deg, #E7ABFF 0%, #d48cff 100%);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(231, 171, 255, 0.3);
        }

        .welcome-section h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome-section p {
            font-size: 16px;
            opacity: 0.9;
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,186,226,0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #E7ABFF 0%, #00BAE2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i {
            font-size: 30px;
            color: white;
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #666;
            font-size: 14px;
        }

        /* Quick Actions Title */
        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .section-title i {
            font-size: 24px;
            color: #00BAE2;
        }

        .section-title h2 {
            color: #333;
            font-size: 24px;
            font-weight: 600;
        }

        /* Quick Actions Grid */
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.2rem;
            margin-bottom: 2rem;
        }

        .action-card {
            background: white;
            border-radius: 12px;
            padding: 1.2rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .action-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(0,186,226,0.15);
            border-left-color: #00BAE2;
        }

        .action-icon {
            width: 50px;
            height: 50px;
            background: #f0f7ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-icon i {
            font-size: 24px;
            color: #00BAE2;
        }

        .action-info h4 {
            color: #333;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .action-info p {
            color: #888;
            font-size: 13px;
        }

        .action-arrow {
            margin-left: auto;
            color: #ccc;
            transition: all 0.3s ease;
        }

        .action-card:hover .action-arrow {
            color: #00BAE2;
            transform: translateX(5px);
        }

        /* Category Sections */
        .category-section {
            margin-bottom: 2rem;
        }

        .category-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .category-header i {
            font-size: 20px;
            color: #00BAE2;
        }

        .category-header h3 {
            color: #555;
            font-size: 18px;
            font-weight: 500;
        }

        /* Recent Activity Section (Optional) */
        .recent-activity {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-top: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .recent-activity h3 {
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .recent-activity h3 i {
            color: #00BAE2;
        }

        .activity-placeholder {
            color: #888;
            text-align: center;
            padding: 2rem;
            background: #f9f9f9;
            border-radius: 10px;
            font-style: italic;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .user-info {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .container {
                padding: 1rem;
            }
            
            .welcome-section h1 {
                font-size: 24px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card, .action-card {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i>
            <span>Student Information System</span>
        </div>
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <span class="username"><?php echo $_SESSION['username']; ?></span>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Welcome back, <?php echo $_SESSION['username']; ?>! 👋</h1>
            <p>Manage your students, courses, and scores from one central dashboard.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $students_count; ?></h3>
                    <p>Total Students</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $courses_count; ?></h3>
                    <p>Total Courses</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $scores_count; ?></h3>
                    <p>Total Scores</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-info">
                    <h3>8</h3>
                    <p>Quick Actions</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions Title -->
        <div class="section-title">
            <i class="fas fa-bolt"></i>
            <h2>Quick Actions</h2>
        </div>

        <!-- Student Management Section -->
        <div class="category-section">
            <div class="category-header">
                <i class="fas fa-user-graduate"></i>
                <h3>Student Management</h3>
            </div>
            
            <div class="actions-grid">
                <a href="student_add.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="action-info">
                        <h4>Add Student</h4>
                        <p>Register a new student</p>
                    </div>
                    <i class="fas fa-chevron-right action-arrow"></i>
                </a>
                
                <a href="student_view.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="action-info">
                        <h4>View Students</h4>
                        <p>See all registered students</p>
                    </div>
                    <i class="fas fa-chevron-right action-arrow"></i>
                </a>
                
                <a href="student_delete.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-user-minus"></i>
                    </div>
                    <div class="action-info">
                        <h4>Delete Student</h4>
                        <p>Remove a student record</p>
                    </div>
                    <i class="fas fa-chevron-right action-arrow"></i>
                </a>
            </div>
        </div>

        <!-- Course Management Section -->
        <div class="category-section">
            <div class="category-header">
                <i class="fas fa-book-open"></i>
                <h3>Course Management</h3>
            </div>
            
            <div class="actions-grid">
                <a href="course_add.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div class="action-info">
                        <h4>Add Course</h4>
                        <p>Create a new course</p>
                    </div>
                    <i class="fas fa-chevron-right action-arrow"></i>
                </a>
                
                <a href="course_view.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <div class="action-info">
                        <h4>View Courses</h4>
                        <p>Browse all courses</p>
                    </div>
                    <i class="fas fa-chevron-right action-arrow"></i>
                </a>
            </div>
        </div>

        <!-- Score Management Section -->
        <div class="category-section">
            <div class="category-header">
                <i class="fas fa-chart-line"></i>
                <h3>Score Management</h3>
            </div>
            
            <div class="actions-grid">
                <a href="score_add.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-plus-square"></i>
                    </div>
                    <div class="action-info">
                        <h4>Add Scores</h4>
                        <p>Record student scores</p>
                    </div>
                    <i class="fas fa-chevron-right action-arrow"></i>
                </a>
                
                <a href="score_view.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-table"></i>
                    </div>
                    <div class="action-info">
                        <h4>View Scores</h4>
                        <p>Check all scores and grades</p>
                    </div>
                    <i class="fas fa-chevron-right action-arrow"></i>
                </a>
            </div>
        </div>
    </div>
</body>
</html>