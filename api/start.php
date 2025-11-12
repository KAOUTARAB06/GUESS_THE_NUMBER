session_start();
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 
session_start();

$_SESSION['number'] = rand(1, 100);
$_SESSION['attempts'] = 0;

echo json_encode([
  "status" => "ok",
  "message" => "Game started!",
  "min" => 1,
  "max" => 100
]);
