<?php
require_once 'db.php';

$msg = '';
$msgType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($conn, $_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM admins WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        
        // Check if password matches (either hashed or plain text for compatibility)
        $passwordMatch = false;
        if (password_verify($password, $admin['password'])) {
            $passwordMatch = true;
        } elseif ($admin['password'] === $password) {
            // Also accept plain text password for compatibility
            $passwordMatch = true;
        }
        
        if ($passwordMatch) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            redirect('admin-dashboard.php');
        } else {
            $msg = 'Invalid password!';
            $msgType = 'danger';
        }
    } else {
        $msg = 'Invalid username!';
        $msgType = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - NMC Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); min-height: 100vh; display: flex; flex-direction: column; }
        .login-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { background: #fff; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden; max-width: 400px; width: 100%; }
        .login-header { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); padding: 40px 30px; text-align: center; color: #fff; }
        .login-header h2 { margin: 0; font-size: 1.8rem; }
        .login-body { padding: 40px 30px; }
        .form-control { border: 2px solid #e1e1e1; border-radius: 10px; padding: 12px 15px; }
        .form-control:focus { border-color: #11998e; }
        .btn-login { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border: none; border-radius: 10px; padding: 14px; font-weight: 600; }
        .input-icon { position: relative; }
        .input-icon i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999; }
        .input-icon input { padding-left: 40px; }
    </style>
</head>
<body>
    <!-- Simple Nav -->
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-shield-alt"></i> NMC Admin</a>
        </div>
    </nav>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-user-shield fa-3x"></i>
                <h2>Admin Login</h2>
            </div>
            <div class="login-body">
                <?php if ($msg): ?>
                    <div class="alert alert-<?php echo $msgType; ?>"><?php echo $msg; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3 input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                    </div>
                    
                    <div class="mb-3 input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-login btn-block text-white">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <div class="alert alert-info mt-3">
                    <small>Try: admin / admin123</small>
                </div>
                
                <p class="text-center mt-2"><a href="index.php">Back to Home</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
