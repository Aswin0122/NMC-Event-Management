<?php
require_once 'db.php';

if (!isAdminLoggedIn()) {
    redirect('admin-login.php');
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('admin-dashboard.php');
}

$event_id = sanitize($conn, $_GET['id']);
$query = "SELECT * FROM events WHERE id = $event_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    redirect('admin-dashboard.php');
}

$event = mysqli_fetch_assoc($result);

$msg = '';
$msgType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $event_name = sanitize($conn, $_POST['event_name']);
    $event_date = sanitize($conn, $_POST['event_date']);
    $event_time = sanitize($conn, $_POST['event_time']);
    $event_location = sanitize($conn, $_POST['event_location']);
    $event_description = sanitize($conn, $_POST['event_description']);
    
    $event_image = $event['event_image'];
    
    if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['event_image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $upload_dir = 'uploads/events/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $old_image_path = $upload_dir . $event['event_image'];
            if (file_exists($old_image_path)) {
                unlink($old_image_path);
            }
            
            $file_extension = pathinfo($_FILES['event_image']['name'], PATHINFO_EXTENSION);
            $event_image = time() . '_' . rand(1000, 9999) . '.' . $file_extension;
            $target_path = $upload_dir . $event_image;
            
            if (!move_uploaded_file($_FILES['event_image']['tmp_name'], $target_path)) {
                $msg = 'Error uploading image!';
                $msgType = 'danger';
            }
        } else {
            $msg = 'Invalid image type!';
            $msgType = 'danger';
        }
    }
    
    if ($msg === '') {
        $update_query = "UPDATE events SET 
                        event_name = '$event_name',
                        event_date = '$event_date',
                        event_time = '$event_time',
                        event_location = '$event_location',
                        event_description = '$event_description',
                        event_image = '$event_image'
                        WHERE id = $event_id";
        
        if (mysqli_query($conn, $update_query)) {
            $msg = 'Event updated successfully!';
            $msgType = 'success';
            $result = mysqli_query($conn, $query);
            $event = mysqli_fetch_assoc($result);
        } else {
            $msg = 'Error updating event!';
            $msgType = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - NMC Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container { background: #fff; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); padding: 40px; max-width: 700px; margin: 40px auto; }
        .form-control { border: 2px solid #e1e1e1; border-radius: 8px; padding: 12px; }
        .form-control:focus { border-color: #11998e; }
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

    <!-- Edit Event Form -->
    <div class="container">
        <div class="form-container">
            <h2><i class="fas fa-edit"></i> Edit Event</h2>
            
            <?php if ($msg): ?>
                <div class="alert alert-<?php echo $msgType; ?>"><?php echo $msg; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Event Name</label>
                    <input type="text" class="form-control" name="event_name" value="<?php echo htmlspecialchars($event['event_name']); ?>" required>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Event Date</label>
                        <input type="date" class="form-control" name="event_date" value="<?php echo $event['event_date']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label>Event Time</label>
                        <input type="time" class="form-control" name="event_time" value="<?php echo $event['event_time']; ?>" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label>Event Location</label>
                    <input type="text" class="form-control" name="event_location" value="<?php echo htmlspecialchars($event['event_location']); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label>Event Description</label>
                    <textarea class="form-control" name="event_description" rows="4" required><?php echo htmlspecialchars($event['event_description']); ?></textarea>
                </div>
                
                <div class="mb-3">
                    <label>Event Poster Image</label>
                    <small class="d-block text-muted">Current: <?php echo htmlspecialchars($event['event_image']); ?></small>
                    <input type="file" class="form-control" name="event_image" accept="image/*">
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border: none;">
                        <i class="fas fa-save"></i> Update Event
                    </button>
                    <a href="admin-dashboard.php" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 NMC Event Management</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
