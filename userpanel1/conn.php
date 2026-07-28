<?php
$connection = mysqli_connect("localhost", "root", "", "mem_db");

if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($connection, "utf8");
?>
