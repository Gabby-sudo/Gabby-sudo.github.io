<?php
// Database Connection File
// Detects local vs hosted environment

// Detect if we're on the hosting server or local
$is_local = ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1' || strpos($_SERVER['HTTP_HOST'], 'localhost') !== false);

if ($is_local) {
    // LOCAL DEVELOPMENT (XAMPP)
    $host = "127.0.0.1";
    $username = "root";
    $password = "Bgbioz54!";
    $database = "varsity-tracker";
} else {
    // HOSTED ENVIRONMENT (InfinityFree)
    $host = "sql100.infinityfree.com";
    $username = "if0_40586655";
    $password = "Bgbioz57";  // Use the password you use to login to InfinityFree control panel
    $database = "if0_40586655_Spend";
}

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    // Log error to a file instead of dying (for debugging on hosting)
    error_log("Database Connection Error: " . mysqli_connect_error() . " | Host: " . $host);
    die("Database connection error. Please contact support.");
}

mysqli_set_charset($conn, "utf8mb4");
?>