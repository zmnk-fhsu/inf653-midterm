<?php
require_once __DIR__ . '/../../config/common.php';
require_once __DIR__ . '/../../models/Quote.php';
require_once __DIR__ . '/../../models/Author.php';
require_once __DIR__ . '/../../models/Category.php';

$quote = new Quote($db);
$author = new Author($db);
$category = new Category($db);

switch($method) {
  case 'GET':
    if (!isset($_GET['id'])) {
      $author_id = isset($_GET['author_id']) ? $_GET['author_id'] : null;
      $category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;

      $stmt = $quote->read($author_id, $category_id);
      $quotes = $stmt->fetchAll();

      if (empty($quotes)) {
        echo json_encode(['message' => 'No Quotes Found']);
        break;
      }

      echo json_encode($quotes);
      break;
    }

    $result = $quote->read_single($_GET['id']);
    if (!$result) {
      echo json_encode(['message' => 'No Quotes Found']);
      break;
    }
    echo json_encode($result);
    break;

  case 'POST':
    if (empty($data->quote) || empty($data->author_id) || empty($data->category_id)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }

    if (!$author->read_single($data->author_id)) {
      echo json_encode(['message' => 'author_id Not Found']);
      break;
    }
    if (!$category->read_single($data->category_id)) {
      echo json_encode(['message' => 'category_id Not Found']);
      break;
    }

    $id = $quote->create($data->quote, $data->author_id, $data->category_id);
    echo json_encode([
      'id' => $id,
      'quote' => $data->quote,
      'author_id' => $data->author_id,
      'category_id' => $data->category_id,
    ]);
    break;

  case 'PUT':
    if (empty($data->id) || empty($data->quote) || empty($data->author_id) || empty($data->category_id)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }

    if (!$quote->read_single($data->id)) {
      echo json_encode(['message' => 'No Quotes Found']);
      break;
    }
    if (!$author->read_single($data->author_id)) {
      echo json_encode(['message' => 'author_id Not Found']);
      break;
    }
    if (!$category->read_single($data->category_id)) {
      echo json_encode(['message' => 'category_id Not Found']);
      break;
    }

    $quote->update($data->id, $data->quote, $data->author_id, $data->category_id);
    echo json_encode([
      'id' => $data->id,
      'quote' => $data->quote,
      'author_id' => $data->author_id,
      'category_id' => $data->category_id
    ]);
    break;

  case 'DELETE':
    if (empty($data->id)) {
      echo json_encode(['message' => 'Missing Required Parameters']);
      break;
    }

    if (!$quote->read_single($data->id)) {
      echo json_encode(['message' => 'No Quotes Found']);
      break;
    }

    $quote->delete($data->id);
    echo json_encode(['id' => $data->id]);
    break;

  default:
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    break;
}
?>
