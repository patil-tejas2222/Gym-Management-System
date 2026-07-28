<?php 
// Kisi bhi echo ya extra character ko yahan se hata do
$connection = mysqli_connect("localhost", "root", "", "mem_db");

// Agar connection check karna ho toh sirf error mode mein karo
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
?>