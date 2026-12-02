<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbcaiwl";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if student ID is received
if (isset($_POST['studentId'])) {
    $studentId = $_POST['studentId'];

    // Notification message
    $message = "You have received a new notification regarding your lesson scores.";
    
    // Insert notification into the database
    $sql = "INSERT INTO notifications (StudentID, Message, Status) VALUES ('$studentId', '$message', 'Unread')";

    if ($conn->query($sql) === TRUE) {
        echo "Notification sent successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
