<?php
// Detect environment
$is_localhost = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1']) || (empty($_SERVER['HTTP_HOST']) && PHP_SAPI === 'cli');

if ($is_localhost) {
    // Localhost settings
    $host = "localhost";
    $username = "root";
    $password = "123456"; // default for XAMPP
    $database = "galol_photography"
    
} 

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
