<?php
require_once __DIR__ . '/Core.php';

class Quote extends Core {
  public function __construct(PDO $db) {
    parent::__construct($db);
    $this->table = 'quotes';
  }

  private function getBaseQuery(): string {
    return "SELECT q.id, q.quote, a.author, c.category
            FROM {$this->table} q
            LEFT JOIN authors a ON q.author_id = a.id
            LEFT JOIN categories c ON q.category_id = c.id";
  }

  // Reads all quotes, optionally filtered by `author_id` and `category_id`.
  public function read(?int $author_id = null, $category_id = null): PDOStatement {
    $query = $this->getBaseQuery();
    $params = [];
    $conditions = [];

    if ($author_id) {
      $conditions[] = "q.author_id = :author_id";
      $params['author_id'] = $author_id;
    }
    if ($category_id) {
      $conditions[] = "q.category_id = :category_id";
      $params['category_id'] = $category_id;
    }
    if (!empty($conditions)) {
      $query .= " WHERE " . implode(" AND ", $conditions);
    }

    $stmt = $this->conn->prepare($query);
    $stmt->execute($params);

    return $stmt;
  }

  // Reads a single quote by its unique `id`.
  // Returns false on failure.
  public function read_single(int $id): array|false {
    $query = $this->getBaseQuery() . " WHERE q.id = ? LIMIT 1";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$id]);

    return $stmt->fetch();
  }

  // Creates a new quote in the database.
  // Returns the ID of the new quote on success, or false on failure.
  public function create(string $quote, int $author_id, int $category_id): int|false {
    $query = "INSERT INTO {$this->table} (quote, author_id, category_id) VALUES (:quote, :author_id, :category_id)";
    $stmt = $this->conn->prepare($query);
    $quote = htmlspecialchars(strip_tags($quote));

    if ($stmt->execute([
      'quote' => $quote,
      'author_id' => $author_id,
      'category_id' => $category_id
    ])) {
      return (int)$this->conn->lastInsertId();
    }
    return false;
  }

  // Updates an existing quote.
  // Returns true if the query executed successfully.
  public function update(int $id, string $quote, int $author_id, int $category_id): bool {
    $query = "UPDATE {$this->table} SET quote = :quote, author_id = :author_id, category_id = :category_id WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $quote = htmlspecialchars(strip_tags($quote));

    return $stmt->execute([
      'id' => $id,
      'quote' => $quote,
      'author_id' => $author_id,
      'category_id' => $category_id
    ]);
  }

  public function delete(int $id): bool {
    $query = "DELETE FROM {$this->table} WHERE id = :id";
    $stmt = $this->conn->prepare($query);

    return $stmt->execute(['id' => $id]);
  }
}
?>
