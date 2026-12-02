<?php
session_start();
$servername = "localhost";  
$username = "root";         
$password = "";             
$dbname = "dbcaiwl";        

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$studentId = $_SESSION['USERID'] ?? 0;
$notifSql = "SELECT * FROM notifications WHERE StudentID = '$studentId' AND Status = 'Unread' ORDER BY id DESC";
$notifResult = $conn->query($notifSql);

if ($notifResult->num_rows > 0) {
    echo '<h3>🔔 Notifications</h3>';
    while ($row = $notifResult->fetch_assoc()) {
        echo "<p><strong>New:</strong> " . htmlspecialchars($row['Message']) . "</p>";
    }
} else {
    echo '<h3>🔔 Notifications</h3><p>No new notifications.</p>';
}
$conn->close();
?>
