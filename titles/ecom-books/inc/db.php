<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'bookstore';

$conn = mysqli_init();

// Force charset using options BEFORE connect
mysqli_options($conn, MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);
mysqli_real_connect($conn, $host, $user, $pass, $db);

// Force utf8mb4 again just in case
$conn->set_charset("utf8mb4");

if (mysqli_connect_errno()) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
