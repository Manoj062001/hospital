<?php
// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'hospital_db';

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8
mysqli_set_charset($conn, "utf8");

// Set timezone
date_default_timezone_set("Asia/Kolkata");
?> 