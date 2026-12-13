<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "smart_farming";
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Database connection failed. Import database.sql in phpMyAdmin and check db.php settings. Error: " . htmlspecialchars($conn->connect_error));
}
$conn->set_charset("utf8mb4");
?>