<?php
require_once __DIR__ . '/Core.php';

class Category extends Core {
  public function __construct(PDO $db) {
    parent::__construct($db);
    $this->table = 'categories';
  }

  // Reads all categories from the database.
  public function read(): PDOStatement {
    $query = "SELECT id, category FROM {$this->table} ORDER BY category ASC";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
  }

  // Reads a single category by its unique `id`.
  // Returns false on failure.
  public function read_single(int $id): array|false {
    $query = "SELECT id, category FROM {$this->table} WHERE id = ? LIMIT 1";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$id]);
    return $stmt->fetch();
  }

  // Creates a new category in the database.
  // Returns the ID of the new category on success, or false on failure.
  public function create(string $category): int|false {
    $query = "INSERT INTO {$this->table} (category) VALUES (:category)";
    $stmt = $this->conn->prepare($query);
    $category = htmlspecialchars(strip_tags($category));

    if ($stmt->execute(['category' => $category])) {
      return (int)$this->conn->lastInsertId();
    }
    return false;
  }

  // Updates an existing category's name.
  // Returns true if the query executed successfully.
  public function update(int $id, string $category): bool {
    $query = "UPDATE {$this->table} SET category = :category WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $category = htmlspecialchars(strip_tags($category));

    return $stmt->execute(['id' => $id, 'category' => $category]);
  }

  // Deletes a category from the database.
  // Returns true if the query executed successfully.
  public function delete(int $id): bool {
    $query = "DELETE FROM {$this->table} WHERE id = :id";
    $stmt = $this->conn->prepare($query);

    return $stmt->execute(['id' => $id]);
  }
}
?>
