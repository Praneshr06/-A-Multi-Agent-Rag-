<?php
$studentId = (int) $_SESSION['StudentID'];
$token = isset($_GET['token']) ? trim($_GET['token']) : '';
$code = isset($_GET['code']) ? trim($_GET['code']) : '';

$class = null;
if ($token !== '') {
	$class = Classroom::by_token($token);
} elseif ($code !== '') {
	$class = Classroom::by_code($code);
}

if (!$class) {
	message("Invalid or expired invitation link.", "error");
	redirect("index.php?q=hub-classroom");
}

Classroom::join($class->ClassID, $studentId);
message("Welcome! You joined " . $class->ClassName . ".", "success");
redirect("index.php?q=classroom&id=" . (int) $class->ClassID);
