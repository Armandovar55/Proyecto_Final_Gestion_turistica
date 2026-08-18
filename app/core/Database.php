<?php 
  class Database {
    private $host = "localhost";
    private $db_name = "turismo";
    private $username = "root";
    private $password = "";
    /** @var PDO|null **/
    public $conn;

    public function conectar() {
      $this->conn = null;
      try {
        $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name,
        $this->username, $this->password);
        $this->conn->exec("set names utf8mb4");
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo "Conexión exitosa a la base de datos turismo.";
      }catch(PDOException $exception) {
        echo "Error de conexión: " . $exception->getMessage();
      }
      return $this->conn;
    }
  }
?>