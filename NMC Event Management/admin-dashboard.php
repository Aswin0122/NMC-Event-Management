<?php
require_once 'db.php';

if (!isAdminLoggedIn()) {
    redirect('admin-login.php');
}

// Get statistics
$total_events = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM events"));
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"));
$total_registrations = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM event_registrations"));

$recent_events = mysqli_query($conn, "SELECT * FROM events ORDER BY created_at DESC LIMIT 5");

$recent_reg = "SELECT er.*, e.event_name, s.name as student_name, s.email as student_email 
               FROM event_registrations er 
               INNER JOIN events e ON er.event_id = e.id 
               INNER JOIN students s ON er.student_id = s.id 
               ORDER BY er.registration_date DESC LIMIT 10";
$recent_registrations = mysqli_query($conn, $recent_reg);

// Handle event deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $event_id = $_GET['delete'];
    
    $event_query = "SELECT event_image FROM events WHERE id = $event_id";
    $event_result = mysqli_query($conn, $event_query);
    if ($event = mysqli_fetch_assoc($event_result)) {
        $image_path = 'uploads/events/' . $event['event_image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $delete_query = "DELETE FROM events WHERE id = $event_id";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['message'] = 'Event deleted successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Error deleting event!';
        $_SESSION['message_type'] = 'danger';
    }
    redirect('admin-dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - NMC Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .page-header { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: #fff; padding: 40px 0; text-align: center; }
        .stat-card { background: #fff; border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 20px; text-align: center; }
        .stat-card h3 { font-size: 2.5rem; color: #11998e; margin-bottom: 5px; }
    </style>
</head>
<body>
    <!-- Simple Nav - Max 2 menus -->
    <nav class="navbar navbar-dark" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-shield-alt"></i> NMC Admin</a>
            <div>
                <a href="add-event.php" class="btn btn-outline-light btn-sm me-2">Add Event</a>
                <a href="admin-login.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container" style="padding: 40px 20px;">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
                <?php echo $_SESSION['message']; unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-calendar"></i> <?php echo $total_events['count']; ?></h3>
                    <p>Total Events</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-users"></i> <?php echo $total_students['count']; ?></h3>
                    <p>Registered Students</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-clipboard-list"></i> <?php echo $total_registrations['count']; ?></h3>
                    <p>Total Registrations</p>
                </div>
            </div>
        </div>

        <!-- Recent Events -->
        <div class="table-container mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3><i class="fas fa-calendar"></i> Recent Events</h3>
                <a href="add-event.php" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Add Event</a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($event = mysqli_fetch_assoc($recent_events)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($event['event_date'])); ?></td>
                            <td><?php echo date('h:i A', strtotime($event['event_time'])); ?></td>
                            <td><?php echo htmlspecialchars($event['event_location']); ?></td>
                            <td>
                                <a href="edit-event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="admin-dashboard.php?delete=<?php echo $event['id']; ?>" class="btn btn-sm btn-danger btn-delete" onclick="return confirm('Delete this event?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Registrations -->
        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3><i class="fas fa-clipboard-list"></i> Recent Registrations</h3>
                <a href="view-registrations.php" class="btn btn-info btn-sm">View All</a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Event</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($reg = mysqli_fetch_assoc($recent_registrations)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reg['student_name']); ?></td>
                            <td><?php echo htmlspecialchars($reg['student_email']); ?></td>
                            <td><?php echo htmlspecialchars($reg['event_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($reg['registration_date'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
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
