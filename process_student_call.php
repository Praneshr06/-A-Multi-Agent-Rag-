<?php
require_once("include/initialize.php");

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['StudentID'])) {
    echo json_encode(array('status' => 'error', 'message' => 'Not authenticated'));
    exit;
}

$studentId = (int)$_SESSION['StudentID'];
$profile = get_student_display_profile();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $mydb;
    ensure_calls_table();

    $title = trim($_POST['title']);
    $meetingLink = trim($_POST['meeting_link']);
    $targetType = isset($_POST['target_type']) ? $_POST['target_type'] : 'class';
    $classId = isset($_POST['class_id']) ? (int)$_POST['class_id'] : 0;
    $targetStudentId = isset($_POST['target_student_id']) ? (int)$_POST['target_student_id'] : null;
    $meetingTime = !empty($_POST['meeting_time']) ? $_POST['meeting_time'] : null;
    $roomCode = isset($_POST['room_code']) ? trim($_POST['room_code']) : '';

    if (empty($title)) {
        $title = 'Study Group Meeting';
    }

    if (empty($meetingLink)) {
        echo json_encode(array('status' => 'error', 'message' => 'Meeting URL is required'));
        exit;
    }

    $titleEsc = $mydb->escape_value($title);
    $linkEsc = $mydb->escape_value($meetingLink);
    $roomEsc = $mydb->escape_value($roomCode);
    $creatorId = -$studentId; // Student creator marker

    $stIdSql = ($targetType === 'private' && $targetStudentId > 0) ? "'{$targetStudentId}'" : "NULL";
    $mType = !empty($meetingTime) ? 'scheduled' : 'instant';
    $schedSql = !empty($meetingTime) ? "'{$mydb->escape_value($meetingTime)}'" : "NULL";

    $sql = "INSERT INTO calls (user_id, student_id, title, room_code, description, class_id, scheduled_at, meeting_type, created_at)
            VALUES ('{$creatorId}', {$stIdSql}, '{$titleEsc}', '{$roomEsc}', '{$linkEsc}', '{$classId}', {$schedSql}, '{$mType}', NOW())";
    $mydb->setQuery($sql);
    $res = $mydb->executeQuery();
    $callId = $mydb->insert_id();

    if ($res) {
        // Send notifications
        $creatorName = $profile->fullName;
        if ($targetType === 'private' && $targetStudentId > 0) {
            create_notification('meet', "1-on-1 Meet: {$title}", "{$creatorName} started a live video meeting with you.", $meetingLink, 'Meet', $callId, $targetStudentId, 0);
        } elseif ($classId > 0) {
            $mydb->setQuery("SELECT StudentID FROM tblclassroommember WHERE ClassID = '{$classId}' AND StudentID != '{$studentId}'");
            $members = $mydb->loadResultList();
            if ($members) {
                foreach ($members as $m) {
                    create_notification('meet', "Class Meet: {$title}", "{$creatorName} started a group video meeting for your class.", $meetingLink, 'Meet', $callId, $m->StudentID, $classId);
                }
            }
        }

        echo json_encode(array(
            'status' => 'success',
            'message' => 'Meeting link published successfully!',
            'call_id' => $callId,
            'meeting_link' => $meetingLink
        ));
    } else {
        echo json_encode(array('status' => 'error', 'message' => 'Database error creating meeting'));
    }
    exit;
}

echo json_encode(array('status' => 'error', 'message' => 'Invalid request'));
exit;
