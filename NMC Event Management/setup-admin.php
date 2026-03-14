<?php
// This script creates/updates the admin user
// Run this file once to set up the admin account

require_once 'db.php';

// Hash the password
$hashed_password = password_hash('admin123', PASSWORD_DEFAULT);

// Check if admin exists
$check = "SELECT id FROM admins WHERE username = 'admin'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    // Update existing admin
    $query = "UPDATE admins SET password = '$hashed_password' WHERE username = 'admin'";
    echo "Admin password updated!<br>";
} else {
    // Insert new admin
    $query = "INSERT INTO admins (username, password, email) VALUES ('admin', '$hashed_password', 'admin@nmc.edu')";
    echo "Admin created!<br>";
}

if (mysqli_query($conn, $query)) {
    echo "Success! Admin login: admin / admin123";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
<br><br>
<a href="index.php">Go to Home</a>
