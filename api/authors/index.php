<?php
require_once __DIR__ . '/../../config/common.php';
require_once __DIR__ . '/../../models/Author.php';

$author = new Author($db);

switch($method) {
  case 'GET':
    if (!isset($_GET['id'])) {
      $stmt = $author->read();
      echo json_encode($stmt->fetchAll());
      break;
    }
    $result = $author->read_single($_GET['id']);
    if (!$result) {
      echo json_encode(['message' => 'author_id Not Found']);
      break;
    }
    echo json_encode($result);
    break;

  case 'POST':
    if (empty($data->author)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }
    $id = $author->create($data->author);
    echo json_encode(['id' => $id, 'author' => $data->author]);
    break;

  case 'PUT':
    if (empty($data->id) || empty($data->author)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }
    if (!$author->read_single($data->id)) {
      echo json_encode(['message' => 'author_id Not Found']);
      break;
    }
    $author->update($data->id, $data->author);
    echo json_encode(['id' => $data->id, 'author' => $data->author]);
    break;

  case 'DELETE':
    if (empty($data->id)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }
    if (!$author->read_single($data->id)) {
      echo json_encode(['message' => 'author_id Not Found']);
      break;
    }
    $author->delete($data->id);
    echo json_encode(['id' => $data->id]);
    break;

  default:
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    break;
}
?>
