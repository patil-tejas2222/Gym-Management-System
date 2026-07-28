<?php
// Database configuration
$servername = "localhost";
$username = "root";     // Default XAMPP username
$password = "";         // Default XAMPP password (khali hota hai)
$dbname = "mem_db";     // Aapke screenshot ke hisaab se database ka naam

// Connection create kar rahe hain
$connection = mysqli_connect($servername, $username, $password, $dbname);

// Connection check kar rahe hain
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

// UTF-8 setting taaki special characters sahi se dikhein
mysqli_set_charset($connection, "utf8");
?>