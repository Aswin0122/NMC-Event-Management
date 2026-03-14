<?php
require_once 'db.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to register for events'
    ]);
    exit();
}

// Get event ID from POST
if (!isset($_POST['event_id']) || empty($_POST['event_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid event ID'
    ]);
    exit();
}

$event_id = sanitize($conn, $_POST['event_id']);
$student_id = $_SESSION['student_id'];

// Check if already registered
$check_reg = "SELECT * FROM event_registrations WHERE event_id = $event_id AND student_id = $student_id";
$reg_result = mysqli_query($conn, $check_reg);

if (mysqli_num_rows($reg_result) > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'You are already registered for this event'
    ]);
    exit();
}

// Register for event
$insert_reg = "INSERT INTO event_registrations (event_id, student_id) VALUES ($event_id, $student_id)";

if (mysqli_query($conn, $insert_reg)) {
    echo json_encode([
        'success' => true,
        'message' => 'Successfully registered for the event!'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Registration failed. Please try again.'
    ]);
}
?>
