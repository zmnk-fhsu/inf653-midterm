<?php
require_once __DIR__ . '/Core.php';

class Author extends Core {
  public function __construct(PDO $db) {
    parent::__construct($db);
    $this->table = 'authors';
  }

  // Reads all authors from the database.
  public function read(): PDOStatement {
    $query = "SELECT id, author FROM {$this->table} ORDER BY author ASC";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
  }

  // Reads a single author by their unique `id`.
  // Returns false on failure.
  public function read_single(int $id): array|false {
    $query = "SELECT id, author FROM {$this->table} WHERE id = ? LIMIT 1";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$id]);
    return $stmt->fetch();
  }

  // Creates a new author in the database.
  // Returns the ID of the new author on success, or false on failure.
  public function create(string $author): int|false {
    $query = "INSERT INTO {$this->table} (author) VALUES (:author)";
    $stmt = $this->conn->prepare($query);
    $author = htmlspecialchars(strip_tags($author));

    if ($stmt->execute(['author' => $author])) {
      return (int)$this->conn->lastInsertId();
    }
    return false;
  }

  // Updates an existing author's name.
  // Returns true if the query executed successfully.
  public function update(int $id, string $author): bool {
    $query = "UPDATE {$this->table} SET author = :author WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $author = htmlspecialchars(strip_tags($author));

    return $stmt->execute(['id' => $id, 'author' => $author]);
  }

  // Deletes an author from the database.
  // Returns true if the query executed successfully.
  public function delete(int $id): bool {
    $query = "DELETE FROM {$this->table} WHERE id = :id";
    $stmt = $this->conn->prepare($query);

    return $stmt->execute(['id' => $id]);
  }
}
?>
