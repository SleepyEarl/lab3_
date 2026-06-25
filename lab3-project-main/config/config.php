<?php
$host = 'localhost';
$name = 'root';
$password = '';
$dbname = 'im102_lumosad';

$conn = new mysqli($host, $name, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
