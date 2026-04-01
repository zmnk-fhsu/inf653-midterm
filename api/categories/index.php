<?php
require_once __DIR__ . '/../../config/common.php';
require_once __DIR__ . '/../../models/Category.php';

$category = new Category($db);

switch($method) {
  case 'GET':
    if (!isset($_GET['id'])) {
      $stmt = $category->read();
      echo json_encode($stmt->fetchAll());
      break;
    }
    $result = $category->read_single($_GET['id']);
    if (!$result) {
      echo json_encode(['message' => 'category_id Not Found']);
      break;
    }
    echo json_encode($result);
    break;

  case 'POST':
    if (empty($data->category)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }
    $id = $category->create($data->category);
    echo json_encode(['id' => $id, 'category' => $data->category]);
    break;

  case 'PUT':
    if (empty($data->id) || empty($data->category)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }
    if (!$category->read_single($data->id)) {
      echo json_encode(['message' => 'category_id Not Found']);
      break;
    }
    $category->update($data->id, $data->category);
    echo json_encode(['id' => $data->id, 'category' => $data->category]);
    break;

  case 'DELETE':
    if (empty($data->id)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }
    if (!$category->read_single($data->id)) {
      echo json_encode(['message' => 'category_id Not Found']);
      break;
    }
    $category->delete($data->id);
    echo json_encode(['id' => $data->id]);
    break;

  default:
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    break;
}
?>
