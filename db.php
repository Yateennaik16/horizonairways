<?php
$host = "localhost";     // Database Host
$user = "root";          // MySQL Username
$password = "";          // MySQL Password (empty by default in XAMPP)
$dbname = "horizonairways";     // Your database name (check phpMyAdmin)

$con = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
