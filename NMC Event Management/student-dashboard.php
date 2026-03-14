<?php
require_once 'db.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$student_id = $_SESSION['student_id'];

// Get registered events
$query = "SELECT e.*, er.registration_date 
          FROM events e 
          INNER JOIN event_registrations er ON e.id = er.event_id 
          WHERE er.student_id = $student_id 
          ORDER BY e.event_date ASC";
$result = mysqli_query($conn, $query);
$registered_events = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Get all upcoming events
$all_events = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC";
$all_result = mysqli_query($conn, $all_events);
$all_upcoming_events = mysqli_fetch_all($all_result, MYSQLI_ASSOC);

// Sample event images from Unsplash
$sampleImages = [
    'tech-fest.jpg' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&h=400&fit=crop',
    'cultural-night.jpg' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600&h=400&fit=crop',
    'sports-day.jpg' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=600&h=400&fit=crop',
    'ai-workshop.jpg' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=600&h=400&fit=crop',
    'guest-lecture.jpg' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=600&h=400&fit=crop',
    'hackathon.jpg' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=600&h=400&fit=crop'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NMC Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; padding: 50px 0; text-align: center; }
        .stat-card { background: #fff; border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 20px; text-align: center; }
        .stat-card h3 { font-size: 2.5rem; color: #667eea; margin-bottom: 5px; }
        .stat-card p { color: #666; margin: 0; }
        .event-card { background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: transform 0.3s; margin-bottom: 25px; }
        .event-card:hover { transform: translateY(-8px); }
        .event-card-img { width: 100%; height: 200px; object-fit: cover; }
        .event-card-body { padding: 20px; }
        .event-card-title { font-size: 1.2rem; font-weight: 600; color: #333; margin-bottom: 10px; }
        .event-card-meta { color: #666; font-size: 0.9rem; margin-bottom: 10px; }
        .event-card-meta i { color: #667eea; margin-right: 5px; }
        .badge-success { background: #27ae60; color: #fff; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; }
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
                    <li class="nav-item"><a class="nav-link active" href="student-dashboard.php"><i class="fas fa-user"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-user-circle"></i> Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h1>
            <p>Manage your event registrations</p>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="container" style="padding: 50px 20px;">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-calendar-check"></i> <?php echo count($registered_events); ?></h3>
                    <p>Registered Events</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-calendar"></i> <?php echo count($all_upcoming_events); ?></h3>
                    <p>Upcoming Events</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-envelope"></i></h3>
                    <p><?php echo htmlspecialchars($_SESSION['student_email']); ?></p>
                </div>
            </div>
        </div>

        <!-- Registered Events -->
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="fas fa-calendar-check"></i> My Registered Events</h2>
            </div>
        </div>
        
        <?php if (count($registered_events) > 0): ?>
            <div class="row">
                <?php foreach ($registered_events as $event): ?>
                    <div class="col-md-4">
                        <div class="event-card">
                            <?php 
                                $img = isset($sampleImages[$event['event_image']]) ? $sampleImages[$event['event_image']] : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&h=400&fit=crop';
                            ?>
                            <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($event['event_name']); ?>" class="event-card-img">
                            <div class="event-card-body">
                                <h5 class="event-card-title"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                                <div class="event-card-meta">
                                    <p><i class="fas fa-calendar"></i> <?php echo date('F d, Y', strtotime($event['event_date'])); ?></p>
                                    <p><i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
                                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['event_location']); ?></p>
                                </div>
                                <span class="badge-success"><i class="fas fa-check"></i> Registered</span>
                                <div class="mt-2">
                                    <a href="event-details.php?id=<?php echo $event['id']; ?>" class="btn btn-primary btn-sm btn-block">
                                        <i class="fas fa-info-circle"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-3x text-muted"></i>
                <h3 class="mt-3">No Registered Events</h3>
                <p>You haven't registered for any events yet.</p>
                <a href="events.php" class="btn btn-primary">Browse Events</a>
            </div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="events.php" class="btn btn-primary">
                <i class="fas fa-search"></i> Browse More Events
            </a>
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
