<?php
// Include the database connection
require_once 'db_connection.php';

// Start the session to access the logged-in username
session_start();
$username = $_SESSION['username'];

// Extract roll number from username (assuming it's in a known position in the username)
preg_match('/^CVR([A-Z]{3})(\d{3})$/i', $username, $matches);
$rollno = $matches[2];

// Fetch leaves corresponding to the roll number
$sql = "SELECT * FROM stu_requests WHERE rollno = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $rollno);
$stmt->execute();
$result = $stmt->get_result();

// Fetch leaves data
$leaves = [];
while ($row = $result->fetch_assoc()) {
    $leaves[] = $row;
}

// Close statement and connection
$stmt->close();
$conn->close();

// Return leaves data as JSON
header('Content-Type: application/json');
echo json_encode($leaves);
?>

