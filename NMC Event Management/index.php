<?php
require_once 'db.php';

// Get all events
$query = "SELECT * FROM events ORDER BY event_date ASC";
$result = mysqli_query($conn, $query);
$events = mysqli_fetch_all($result, MYSQLI_ASSOC);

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
    <title>NMC Events - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .hero { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; padding: 80px 0; text-align: center; }
        .hero h1 { font-size: 3rem; font-weight: 700; margin-bottom: 15px; }
        .hero p { font-size: 1.3rem; opacity: 0.95; }
        .event-card { background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: transform 0.3s; margin-bottom: 25px; }
        .event-card:hover { transform: translateY(-8px); }
        .event-card-img { width: 100%; height: 200px; object-fit: cover; }
        .event-card-body { padding: 20px; }
        .event-card-title { font-size: 1.2rem; font-weight: 600; color: #333; margin-bottom: 10px; }
        .event-card-meta { color: #666; font-size: 0.9rem; margin-bottom: 10px; }
        .event-card-meta i { color: #667eea; margin-right: 5px; }
        .event-card-text { color: #555; font-size: 0.9rem; margin-bottom: 15px; }
        .btn-view { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 8px; padding: 10px 20px; }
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

    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Welcome to NMC Events</h1>
            <p>Discover and register for exciting college events</p>
        </div>
    </div>

    <!-- Events Section -->
    <div class="container" style="padding: 50px 20px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-calendar-check"></i> Upcoming Events</h2>
            <a href="events.php" class="btn btn-view text-white">View All</a>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if (count($events) > 0): ?>
                <?php foreach ($events as $event): ?>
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
                                <p class="event-card-text"><?php echo substr(htmlspecialchars($event['event_description']), 0, 80); ?>...</p>
                                <a href="event-details.php?id=<?php echo $event['id']; ?>" class="btn btn-view text-white btn-sm">
                                    <i class="fas fa-info-circle"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <i class="fas fa-calendar-times fa-3x text-muted"></i>
                    <h3 class="mt-3">No Events Available</h3>
                    <p>Check back later!</p>
                </div>
            <?php endif; ?>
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
