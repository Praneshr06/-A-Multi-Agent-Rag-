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

// Add MeetingLink field to tbllesson table
$sql = "ALTER TABLE tbllesson ADD COLUMN MeetingLink VARCHAR(500) NULL AFTER Category";

if (mysqli_query($conn, $sql)) {
    echo "Success: MeetingLink field added to tbllesson table.";
} else {
    echo "Error: Could not add MeetingLink field. " . mysqli_error($conn);
}

mysqli_close($conn);
?>
