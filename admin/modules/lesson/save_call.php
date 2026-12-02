<?php
require_once("../../../include/initialize.php");

header("Content-Type: application/json");

if (!isset($_SESSION['USERID'])) {
    echo json_encode(["error" => "Unauthorized. Please log in again."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["link"]) || trim($data["link"]) === "") {
    echo json_encode(["error" => "Invalid input. Please provide a meeting link."]);
    exit;
}

ensure_calls_table();

$link = $mydb->escape_value(trim($data["link"]));
$userId = (int) $_SESSION['USERID'];
$studentId = null;

if (isset($data["student_id"]) && $data["student_id"] !== "" && $data["student_id"] !== null) {
    $studentId = (int) $data["student_id"];
    if ($studentId > 0) {
        $mydb->setQuery("SELECT StudentID FROM tblstudent WHERE StudentID = '{$studentId}' LIMIT 1");
        if (!$mydb->loadSingleResult()) {
            echo json_encode(["error" => "Selected student was not found."]);
            exit;
        }
    } else {
        $studentId = null;
    }
}

if ($studentId) {
    $mydb->setQuery("INSERT INTO calls (user_id, student_id, description, created_at) VALUES ('{$userId}', '{$studentId}', '{$link}', NOW())");
} else {
    $mydb->setQuery("INSERT INTO calls (user_id, student_id, description, created_at) VALUES ('{$userId}', NULL, '{$link}', NOW())");
}

if ($mydb->executeQuery()) {
    $message = $studentId
        ? "Call link saved for the selected student."
        : "Call link saved for all students.";
    echo json_encode(["message" => $message]);
} else {
    echo json_encode(["error" => "Could not save the call link. Please try again."]);
}
