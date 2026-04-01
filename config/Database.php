<?php
class Database {
  private string $host;
  private string $port;
  private string $dbname;
  private string $username;
  private string $password;
  private ?PDO $conn = null;

  public function __construct() {
    $this->host = getenv('DB_HOST');
    $this->port = getenv('DB_PORT');
    $this->dbname = getenv('DB_NAME');
    $this->username = getenv('DB_USER');
    $this->password = getenv('DB_PASS');
  }

  public function connect(): PDO {
    $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname}";

    $opts = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
      PDO::ATTR_STRINGIFY_FETCHES => false,
    ];

    try {
      $this->conn = new PDO($dsn, $this->username, $this->password, $opts);
      return $this->conn;
    } catch(PDOException $e) {
      http_response_code(500);
      echo json_encode(['message' => 'Database Connection Error']);
      exit();
    }
  }
}
?>
