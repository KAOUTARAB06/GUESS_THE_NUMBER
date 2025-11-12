session_start();
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

session_unset(); 

echo json_encode([
  "status" => "ok",
  "message" => "Game reset successfully!"
]);
