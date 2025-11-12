session_start();
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

$input = json_decode(file_get_contents("php://input"), true);
$guess = isset($input['guess']) ? intval($input['guess']) : null;

if (!isset($_SESSION['number'])) {
    echo json_encode(["status" => "error", "message" => "Game not started!"]);
    exit;
}

if ($guess === null) {
    echo json_encode(["status" => "error", "message" => "No number provided"]);
    exit;
}

$_SESSION['attempts']++;

$target = $_SESSION['number'];

if ($guess < $target) {
    echo json_encode(["status" => "ok", "result" => "low", "attempts" => $_SESSION['attempts']]);
} elseif ($guess > $target) {
    echo json_encode(["status" => "ok", "result" => "high", "attempts" => $_SESSION['attempts']]);
} else {
    $attempts = $_SESSION['attempts'];
    unset($_SESSION['number'], $_SESSION['attempts']); 
    echo json_encode(["status" => "ok", "result" => "correct", "attempts" => $attempts]);
}
