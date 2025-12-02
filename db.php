<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "machine_test_december";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// echo "Database connected successfully!";
?>
