<?php
// Include database connection file
include 'db_connection.php';

// Start session to access session variables
session_start();

// Retrieve roll number from session
$rollno = $_SESSION['rollno'];

// Query to retrieve student information based on roll number
$sql = "SELECT * FROM student_details WHERE rollno = '$rollno'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    // Fetch student information as an associative array
    $studentInfo = $result->fetch_assoc();
    
    // Return student information as JSON response
    header('Content-Type: application/json');
    echo json_encode($studentInfo);
} else {
    // Handle case where student information is not found
    echo json_encode(array('error' => 'Student information not found'));
}

$conn->close();
?>
