<?php
// Database Connection - Activity 6
// Arevalo, Zach Alfred M. (IT2R1)

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'student_grade';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
?>
