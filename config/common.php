<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Origin, Accept, Content-Type, X-Requested-With');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'OPTIONS') {
  http_response_code(200);
  exit();
}

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../models/Core.php';

$data = json_decode(file_get_contents("php://input"));

$database = new Database();
$db = $database->connect();
?>
