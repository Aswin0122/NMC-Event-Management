<?php
require_once 'db.php';

if (!isAdminLoggedIn()) {
    redirect('admin-login.php');
}

$query = "SELECT er.*, e.event_name, e.event_date, e.event_time, e.event_location,
          s.name as student_name, s.email as student_email, s.phone
          FROM event_registrations er 
          INNER JOIN events e ON er.event_id = e.id 
          INNER JOIN students s ON er.student_id = s.id 
          ORDER BY er.registration_date DESC";
$registrations = mysqli_query($conn, $query);

$total_registrations = mysqli_num_rows($registrations);
$total_events = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM events"));
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrations - NMC Admin</title>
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
                <a href="admin-dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                <a href="admin-login.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-clipboard-list"></i> Event Registrations</h1>
        </div>
    </div>

    <!-- Content -->
    <div class="container" style="padding: 40px 20px;">
        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-clipboard-list"></i> <?php echo $total_registrations; ?></h3>
                    <p>Total Registrations</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-calendar"></i> <?php echo $total_events['count']; ?></h3>
                    <p>Total Events</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h3><i class="fas fa-users"></i> <?php echo $total_students['count']; ?></h3>
                    <p>Students</p>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <h3>All Registrations</h3>
            
            <?php if ($total_registrations > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Event</th>
                                <th>Event Date</th>
                                <th>Registered On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($reg = mysqli_fetch_assoc($registrations)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($reg['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['student_email']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['event_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($reg['event_date'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($reg['registration_date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-list fa-3x text-muted"></i>
                    <h3 class="mt-3">No Registrations</h3>
                </div>
            <?php endif; ?>
            
            <a href="admin-dashboard.php" class="btn btn-primary mt-3">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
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
