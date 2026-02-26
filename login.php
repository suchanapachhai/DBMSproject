<?php
session_start();
include 'db.php';

// Handle login form submission
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Fetch user from database
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // If passwords are stored as plain text (not recommended)
        if ($password === $user['password']) {

            // --- SET SESSION VARIABLES ---
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // critical fix

            // Optional: remember me
            if (isset($_POST['remember'])) {
                setcookie("username", $user['username'], time() + (86400 * 30), "/"); // 30 days
                setcookie("role", $user['role'], time() + (86400 * 30), "/");
            }

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Invalid username!";
    }
}

// Pre-fill username from cookie if available
$cookie_username = isset($_COOKIE['username']) ? $_COOKIE['username'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Student Information System</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* Your full original CSS styling preserved */
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Poppins', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.bg-image { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; background-size: cover; background-position: center; filter: blur(8px) brightness(0.6); transform: scale(1.1); }
.overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); z-index: -1; }
.login-container { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-radius: 20px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); width: 400px; padding: 40px; position: relative; animation: slideUp 0.8s ease-out; border: 1px solid rgba(255, 255, 255, 0.2); }
@keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
.login-container::before { content: ''; position: absolute; top: -10px; left: -10px; right: -10px; bottom: -10px; background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4); border-radius: 30px; z-index: -2; animation: borderGlow 3s ease-in-out infinite; opacity: 0.6; }
@keyframes borderGlow { 0%,100% { opacity: 0.6; } 50% { opacity: 1; } }
.login-header { text-align: center; margin-bottom: 30px; }
.login-header h2 { color: #333; font-size: 28px; font-weight: 600; margin-bottom: 10px; position: relative; display: inline-block; }
.login-header h2::after { content: ''; position: absolute; bottom: -8px; left: 50%; transform: translateX(-50%); width: 60px; height: 3px; background: linear-gradient(90deg, #667eea, #764ba2); border-radius: 2px; }
.login-header p { color: #666; font-size: 14px; margin-top: 15px; }
.logo-icon { width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3); }
.logo-icon i { font-size: 40px; color: white; }
.input-group { margin-bottom: 20px; position: relative; }
.input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999; font-size: 18px; transition: all 0.3s ease; }
.input-group input { width: 100%; padding: 15px 15px 15px 50px; border: 2px solid #e0e0e0; border-radius: 12px; font-size: 15px; font-family: 'Poppins', sans-serif; transition: all 0.3s ease; background: rgba(255,255,255,0.9); }
.input-group input:focus { border-color: #667eea; outline: none; box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2); transform: translateY(-2px); }
.input-group input::placeholder { color: #999; font-weight: 300; }
.login-btn { width: 100%; padding: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 12px; color: white; font-size: 16px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; position: relative; overflow: hidden; }
.login-btn i { font-size: 18px; transition: transform 0.3s ease; }
.login-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(102,126,234,0.4); }
.login-btn:hover i { transform: translateX(5px); }
.login-btn::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition: left 0.5s ease; }
.login-btn:hover::before { left: 100%; }
.error-message { background: linear-gradient(135deg,#ff6b6b 0%,#ff8e8e 100%); color:white; padding:12px 20px; border-radius:10px; margin-bottom:20px; display:flex; align-items:center; gap:10px; animation: shake 0.5s ease-in-out; font-size:14px; }
.error-message i { font-size:18px; }
@keyframes shake { 0%,100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }
.options { display: flex; justify-content: space-between; align-items: center; margin: 15px 0 25px; font-size: 14px; }
.options .remember-me { display: flex; align-items: center; gap: 5px; color: #666; cursor: pointer; }
.options .remember-me input[type="checkbox"] { width: 16px; height: 16px; cursor: pointer; accent-color: #667eea; }
.options .forgot-password { color: #667eea; text-decoration: none; font-weight: 500; transition: color 0.3s ease; }
.options .forgot-password:hover { color: #764ba2; }
@media (max-width: 480px) { .login-container { width: 90%; padding: 30px 20px; } }
</style>
</head>
<body>

<div class="bg-image" style="background-image: url('images/dancing-cherry-blossoms-stockcake.jpg');"></div>
<div class="overlay"></div>

<div class="login-container">
    <div class="login-header">
        <div class="logo-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h2>Student Information System</h2>
        <p>Welcome back! Please login to continue<  ^-0987u45ytewfsaczZ-@:///p>
    </div>

    <?php if(isset($error)): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($cookie_username); ?>" required>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="options">
            <label class="remember-me">
                <input type="checkbox" name="remember"> Remember me
            </label>
            <a href="#" class="forgot-password">Forgot Password?</a>
        </div>

        <button type="submit" name="login" class="login-btn">
            <span>Login</span>
            <i class="fas fa-arrow-right"></i>
        </button>
    </form>
</div>

</body>
</html>