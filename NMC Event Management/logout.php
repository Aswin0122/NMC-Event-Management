<?php
require_once 'db.php';

// Destroy session and redirect
session_destroy();
redirect('index.php');
?>
