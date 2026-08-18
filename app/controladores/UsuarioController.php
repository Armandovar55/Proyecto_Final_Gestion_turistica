<?php
  require_once __DIR__ . '/../core/Database.php';

  class UsuarioController {
    private $conn;

    public function __construct() {
      $db = new Database();
      $this->conn = $db->conectar();
    }

    // Registro seguro de usuario
    public function registrar($nombre, $email, $passwordPlano) {
      $nombre = htmlspecialchars($nombre);
      $email = filter_var($email, FILTER_SANITIZE_EMAIL);

      // Generar hash seguro
      $passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

      try {
           $stmt = $this->conn->prepare("INSERT INTO usuarios (nombre, email, password, rol)
            VALUES (:nombre, :email, :password, 'cliente')");

          $stmt->execute([
          'nombre' => $nombre,
          'email' => $email,
          'password' => $passwordHash
         ]);
         return "success"; // Cuenta creada
      } catch (PDOException $e) {
          if ($e->getCode() == 23000) {
           return "duplicate"; // Correo ya existe
         }
         return "error"; // otro error
      }
    } 

    // Login seguro
    public function login($email, $passwordPlano) {
      $email = filter_var($email, FILTER_SANITIZE_EMAIL);

      $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE email = :email");
      $stmt->execute(['email' => $email]);
      $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($usuario && password_verify($passwordPlano, $usuario['password'])) {
        // aqui se puede iniciar sesion 
        return $usuario;
      }
      return false;
    }

  }
?>