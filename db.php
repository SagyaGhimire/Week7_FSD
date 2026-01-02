<?php
// $host = "localhost";
// $user = "root";
// $password = "";
// $database = "student_portal";

$host = "localhost";
$user = "np03cs4s250084";
$password = "AGVgARAlsU";
$database = "np03cs4s250084";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>