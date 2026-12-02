<?php
require_once("../../../include/initialize.php");

header("Content-Type: application/json");

if (!isset($_SESSION['USERID'])) {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

require_once("../../../include/function.php");

$code = generate_lesson_classroom_code();
echo json_encode(["code" => $code]);
