<?php
// Include database connection file
include 'db_connection.php';

// Start session to access session variables
session_start();

// Get the current password, new password, and confirm new password from the form submission
$currentPassword = $_POST['current-password'];
$newPassword = $_POST['new-password'];
$confirmPassword = $_POST['confirm-password'];

// Retrieve the student's roll number from the session
$rollno = $_SESSION['rollno'];

// Query to fetch the current password of the student
$sql = "SELECT password FROM stu_login WHERE rollno = '$rollno'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $hashedPassword = $row['password'];
    
    // Verify if the current password matches the password stored in the database
    if (password_verify($currentPassword, $hashedPassword)) {
        // Check if the new password matches the confirm password
        if ($newPassword === $confirmPassword) {
            // Hash the new password
            $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update the password in the database
            $updateSql = "UPDATE stu_login SET password = '$hashedNewPassword' WHERE rollno = '$rollno'";
            if ($conn->query($updateSql) === TRUE) {
                echo json_encode(array('success' => 'Password updated successfully'));
            } else {
                echo json_encode(array('error' => 'Error updating password'));
            }
        } else {
            echo json_encode(array('error' => 'New password and confirm password do not match'));
        }
    } else {
        echo json_encode(array('error' => 'Current password is incorrect'));
    }
} else {
    echo json_encode(array('error' => 'Error fetching current password'));
}

$conn->close();
?>
