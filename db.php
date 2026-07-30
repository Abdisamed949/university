<?php
/**
 * Database connection file.
 * Update username/password according to your local XAMPP MySQL setup.
 */

$host = "localhost";
$username = "root";
$password = "";
$database = "university";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
