<?php
// Include the database connection
require_once 'db_connection.php';

// Start the session to access the logged-in username
session_start();
$username = $_SESSION['username'];

// Extract roll number from username (assuming it's in a known position in the username)
preg_match('/^CVR([A-Z]{3})(\d{3})$/i', $username, $matches);
$rollno = $matches[2];

// Fetch mentor_id and hod_id from stu_details using rollno
$sql = "SELECT mentor_id, hod_id FROM stu_details WHERE rollno = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $rollno);
$stmt->execute();
$stmt->bind_result($mentor_id, $hod_id);
$stmt->fetch();
$stmt->close();

// Retrieve and sanitize form inputs
$from_date = $conn->real_escape_string($_POST['from']);
$to_date = $conn->real_escape_string($_POST['to']);
$leave_type = $conn->real_escape_string($_POST['leave_type']);
$reason = $conn->real_escape_string($_POST['reason']);

// Set default approval status
$approval_status = 'pending';

// Prepare and execute the SQL query
$sql = "INSERT INTO stu_requests (from_date, to_date, leave_type, reason, approval_status, mentor_id, hod_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $from_date, $to_date, $leave_type, $reason, $approval_status, $mentor_id, $hod_id);

if ($stmt->execute()) {
    echo "Leave request submitted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
