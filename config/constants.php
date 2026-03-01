<?php 

// Start Session
session_start();

// Create Constants to Store Non-Repeating Values
define('SITEURL', 'http://localhost/coffee-order/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'coffee-orders');

// Database Connection
$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD);

// Check Connection
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

// Select Database
$db_select = mysqli_select_db($conn, DB_NAME);

if(!$db_select){
    die("Database Selection Failed: " . mysqli_error($conn));
}

?>