<?php
// Database connection settings
$host     = "localhost";       // server name
$user     = "root";            // default XAMPP username
$password = "";                // default XAMPP password (empty)
$dbname   = "clearance_system"; // database name

// Create connection
$conn = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
