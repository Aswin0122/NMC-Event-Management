<?php
require_once 'db.php';

$msg = '';
$msgType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($conn, $_POST['name']);
    $email = sanitize($conn, $_POST['email']);
    $phone = sanitize($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    
    if ($password !== $confirmPassword) {
        $msg = 'Passwords do not match!';
        $msgType = 'danger';
    } else {
        $checkEmail = "SELECT id FROM students WHERE email = '$email'";
        $result = mysqli_query($conn, $checkEmail);
        
        if (mysqli_num_rows($result) > 0) {
            $msg = 'Email already registered!';
            $msgType = 'danger';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO students (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$hashedPassword')";
            
            if (mysqli_query($conn, $query)) {
                $msg = 'Registration successful! Please login.';
                $msgType = 'success';
            } else {
                $msg = 'Registration failed. Please try again.';
                $msgType = 'danger';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - NMC Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; flex-direction: column; }
        .register-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .register-card { background: #fff; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden; max-width: 450px; width: 100%; }
        .register-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 30px; text-align: center; color: #fff; }
        .register-header h2 { margin: 0; font-size: 1.8rem; }
        .register-header p { margin: 10px 0 0; opacity: 0.9; }
        .register-body { padding: 40px 30px; }
        .form-control { border: 2px solid #e1e1e1; border-radius: 10px; padding: 12px 15px; transition: all 0.3s; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.1); }
        .btn-register { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 14px; font-weight: 600; transition: transform 0.2s; }
        .btn-register:hover { transform: translateY(-2px); }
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
                <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
            </div>
        </div>
    </nav>

    <div class="register-wrapper">
        <div class="register-card">
            <div class="register-header">
                <i class="fas fa-user-plus fa-3x"></i>
                <h2>Create Account</h2>
                <p>Join NMC Events today</p>
            </div>
            <div class="register-body">
                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msgType; ?>"><?php echo $msg; ?></div>
                <?php endif; ?>
                
                <form id="registerForm" method="POST" action="">
                    <div class="mb-3 input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required>
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-phone"></i>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone Number" required>
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-register btn-block">
                        <i class="fas fa-user-plus"></i> Register Now
                    </button>
                </form>
                
                <p class="text-center mt-3 mb-0">Already have an account? <a href="login.php">Login</a></p>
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
