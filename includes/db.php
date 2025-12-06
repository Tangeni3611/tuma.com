<?php
$host = getenv("MYSQL_HOST");
$user = getenv("MYSQL_USER");
$pass = getenv("MYSQL_PASSWORD");
$db   = getenv("MYSQL_DATABASE");

$conn = mysqli_init();
$conn->real_connect(null, $user, $pass, $db, null, $host);

if ($conn->connect_errno) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
 