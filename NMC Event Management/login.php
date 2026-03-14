<?php
require_once 'db.php';

$msg = '';
$msgType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM students WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $student = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $student['password'])) {
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['name'];
            $_SESSION['student_email'] = $student['email'];
            
            redirect('student-dashboard.php');
        } else {
            $msg = 'Invalid password!';
            $msgType = 'danger';
        }
    } else {
        $msg = 'Email not registered!';
        $msgType = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NMC Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); min-height: 100vh; display: flex; flex-direction: column; }
        .login-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { background: #fff; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden; max-width: 420px; width: 100%; }
        .login-header { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); padding: 40px 30px; text-align: center; color: #fff; }
        .login-header h2 { margin: 0; font-size: 1.8rem; }
        .login-header p { margin: 10px 0 0; opacity: 0.9; }
        .login-body { padding: 40px 30px; }
        .form-control { border: 2px solid #e1e1e1; border-radius: 10px; padding: 12px 15px; transition: all 0.3s; }
        .form-control:focus { border-color: #11998e; box-shadow: 0 0 0 3px rgba(17,153,142,0.1); }
        .btn-login { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border: none; border-radius: 10px; padding: 14px; font-weight: 600; transition: transform 0.2s; }
        .btn-login:hover { transform: translateY(-2px); }
        .input-icon { position: relative; }
        .input-icon i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999; }
        .input-icon input { padding-left: 40px; }
        .footer { background: transparent; padding: 15px; text-align: center; color: rgba(255,255,255,0.8); }
    </style>
</head>
<body>
    <!-- Simple Nav -->
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-calendar-check"></i> NMC Events</a>
            <div>
                <a href="register.php" class="btn btn-outline-light btn-sm">Register</a>
            </div>
        </div>
    </nav>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-sign-in-alt fa-3x"></i>
                <h2>Welcome Back</h2>
                <p>Login to your account</p>
            </div>
            <div class="login-body">
                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msgType; ?>"><?php echo $msg; ?></div>
                <?php endif; ?>
                
                <form id="loginForm" method="POST" action="">
                    <div class="mb-3 input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-login btn-block">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <p class="text-center mt-3 mb-0">Don't have an account? <a href="register.php">Register</a></p>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 NMC Event Management</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
