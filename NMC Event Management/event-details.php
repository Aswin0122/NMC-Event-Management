<?php
require_once 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('index.php');
}

$event_id = sanitize($conn, $_GET['id']);
$query = "SELECT * FROM events WHERE id = $event_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    redirect('index.php');
}

$event = mysqli_fetch_assoc($result);

$is_registered = false;
if (isLoggedIn()) {
    $student_id = $_SESSION['student_id'];
    $check_reg = "SELECT * FROM event_registrations WHERE event_id = $event_id AND student_id = $student_id";
    $reg_result = mysqli_query($conn, $check_reg);
    $is_registered = mysqli_num_rows($reg_result) > 0;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    
    $student_id = $_SESSION['student_id'];
    
    if (!$is_registered) {
        $insert_reg = "INSERT INTO event_registrations (event_id, student_id) VALUES ($event_id, $student_id)";
        if (mysqli_query($conn, $insert_reg)) {
            $is_registered = true;
            $_SESSION['message'] = 'Successfully registered for the event!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Registration failed. Please try again.';
            $_SESSION['message_type'] = 'danger';
        }
    }
}

// Sample event images from Unsplash
$sampleImages = [
    'tech-fest.jpg' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&h=500&fit=crop',
    'cultural-night.jpg' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1200&h=500&fit=crop',
    'sports-day.jpg' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=1200&h=500&fit=crop',
    'ai-workshop.jpg' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=1200&h=500&fit=crop',
    'guest-lecture.jpg' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=1200&h=500&fit=crop',
    'hackathon.jpg' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=1200&h=500&fit=crop'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['event_name']); ?> - NMC Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .event-details-container { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15); margin: 40px auto; max-width: 900px; }
        .event-details-img { width: 100%; height: 400px; object-fit: cover; }
        .event-details-body { padding: 40px; }
        .event-details-title { font-size: 2rem; color: #333; margin-bottom: 20px; }
        .event-details-info { display: flex; gap: 30px; margin-bottom: 25px; flex-wrap: wrap; }
        .event-details-info-item { display: flex; align-items: center; color: #555; }
        .event-details-info-item i { color: #667eea; margin-right: 8px; font-size: 1.2rem; }
        .event-details-description { color: #555; line-height: 1.8; margin-bottom: 25px; }
        .btn-register { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 10px; padding: 14px 30px; font-weight: 600; }
        .btn-back { border: 2px solid #667eea; color: #667eea; border-radius: 10px; padding: 12px 25px; }
    </style>
</head>
<body>
    <!-- Nav with 6 menus -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-calendar-check"></i> NMC Events</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="events.php"><i class="fas fa-calendar"></i> Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin-login.php"><i class="fas fa-shield-alt"></i> Admin</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link" href="student-dashboard.php"><i class="fas fa-user"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Event Details -->
    <div class="container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?>" style="margin-top: 20px;">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>
        
        <div class="event-details-container">
            <?php 
                $img = isset($sampleImages[$event['event_image']]) ? $sampleImages[$event['event_image']] : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&h=500&fit=crop';
            ?>
            <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($event['event_name']); ?>" class="event-details-img">
            
            <div class="event-details-body">
                <h1 class="event-details-title"><?php echo htmlspecialchars($event['event_name']); ?></h1>
                
                <div class="event-details-info">
                    <div class="event-details-info-item">
                        <i class="fas fa-calendar"></i>
                        <span><?php echo date('F d, Y', strtotime($event['event_date'])); ?></span>
                    </div>
                    <div class="event-details-info-item">
                        <i class="fas fa-clock"></i>
                        <span><?php echo date('h:i A', strtotime($event['event_time'])); ?></span>
                    </div>
                    <div class="event-details-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($event['event_location']); ?></span>
                    </div>
                </div>
                
                <div class="event-details-description">
                    <h4>Event Description</h4>
                    <p><?php echo nl2br(htmlspecialchars($event['event_description'])); ?></p>
                </div>
                
                <?php if (isLoggedIn()): ?>
                    <?php if ($is_registered): ?>
                        <button class="btn btn-success btn-lg" disabled>
                            <i class="fas fa-check-circle"></i> Already Registered
                        </button>
                    <?php else: ?>
                        <form method="POST" action="">
                            <button type="submit" name="register" class="btn btn-register text-white btn-lg">
                                <i class="fas fa-user-plus"></i> Register for this Event
                            </button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-register text-white btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Login to Register
                    </a>
                <?php endif; ?>
                
                <a href="index.php" class="btn btn-back btn-lg ms-2">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 NMC Event Management</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
