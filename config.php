<?php
// Database connection (local XAMPP settings)
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "neighbournest_db");

if ($conn->connect_error) {
    error_log($conn->connect_error);
    http_response_code(500);
    exit("Database connection failed.");
}

if (!$conn->set_charset("utf8mb4")) {
    http_response_code(500);
    exit("Database configuration failed.");
}
