<?php
class Core {
  protected PDO $conn;
  protected string $table;

  public function __construct(PDO $db) {
    $this->conn = $db;
  }

  public function exists(int $id) {
    $query = "SELECT id FROM {$this->table} WHERE id = ? LIMIT 1";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$id]);
    return $stmt->fetch() !== false;
  }
}
?>
