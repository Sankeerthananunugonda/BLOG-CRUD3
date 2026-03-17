<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "blog"; // use your real database name here

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>