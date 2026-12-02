<?php
// Direct database connection
$server = "localhost";
$user = "root";
$pass = "";
$database_name = "dbcaiwl";

$conn = mysqli_connect($server, $user, $pass, $database_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Add MeetingTime field to tbllesson table
$sql = "ALTER TABLE tbllesson ADD COLUMN MeetingTime DATETIME NULL AFTER MeetingLink";

if (mysqli_query($conn, $sql)) {
    echo "Success: MeetingTime field added to tbllesson table.";
} else {
    echo "Error: Could not add MeetingTime field. " . mysqli_error($conn);
}

mysqli_close($conn);
?>
