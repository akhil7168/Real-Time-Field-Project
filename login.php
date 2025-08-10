<?php
// Include the database connection
require_once 'db_connection.php';

// Retrieve username and password from the form (sanitize inputs)
$username = $_POST['username'];
$password = $_POST['password'];

// Function to verify user credentials
function verify_user($conn, $username, $password, $table) {
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM $table WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}

// Check if the username format is valid for students or faculty
if (preg_match('/^CVR(\d{2})B81A(\d{2}[A-Za-z0-9]*)$/i', $username, $matches) && preg_match('/^\d{2}/', $matches[2])) {
    $table = 'user_stu';
    $redirect = 'home_stu.html';
} elseif (preg_match('/^CVR[A-Za-z]{3}\d{3}$/', $username)) {
    $table = 'user_fac';
    $redirect = 'home_fac.html';
} else {
    echo "Invalid username format";
    $conn->close();
    exit();
}

// Verify user credentials
$result = verify_user($conn, $username, $password, $table);

// If a match is found, redirect to the specified location
if ($result && $result->num_rows > 0) {
    header("Location: $redirect");
    exit(); // Ensure script stops execution after redirection
} else {
    // If no match is found, display an error message
    echo "Invalid username or password";
}

$conn->close();
?>
