<?php
  session_start();
  require __DIR__ . "/../core/Database.php";

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $db = new Database();
    $conn = $db->conectar();

    // Verificar si el correo existe 
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
      // Generar token único
      $token = bin2hex(random_bytes(16));
      $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

      // Guardar token en BD
      $stmt = $conn->prepare("INSERT INTO password_resets (usuario_id, token, expira) VALUES (:id, :token, :expira)");
      $stmt->bindParam(':id', $usuario['id']);
      $stmt->bindParam(':token', $token);
      $stmt->bindParam(':expira', $expira);
      $stmt->execute();

      // Simulacioón de correo - Guardamos sesión
      $_SESSION['fake_mail'] = [
        'subject' => 'Recuperación de contraseña',
        'body' => "Haz clic en el siguiente enlace para restablecer tu contraseña:
        <a href='../config/reset_password.php?token=$token'>Restablecer contraseña</a>", 
        'time' => date("H:i:s") 
      ];

      // Redirigir a bandeja simulada
      require __DIR__ . ("Location: ../../config/inbox_mail.php");
      exit;
    }else {
      $error = "El correo no está registrado.";
    }
  }

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar contraseña</title>
  <link rel="stylesheet" href="../../public/css/RecuperarController.css">
</head>
<body>
  <section class="recuperar-container">
    <div class="recuperar-card">
      <img src="../../public/images/incons/mail_icon.png" alt="Correo" class="form-icon">
      <h1>Recuperar contraseña</h1>
      <p>Ingresa tu correo electrónico para recibir un enlace seguro.</p>

      <?php if (!empty($error)): ?>
        <div class="alert error"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST">
        <input type="email" name="email" placeholder="Tu correo electronico" required>
        <button type="submit" class="btn recover">
            <img src="../../public/images/incons/key_icon.png" alt="Recuperar" class="btn-icon"> Enviar enlace    <!-- Simulado -->
        </button>
      </form>
    </div>
  </section>
  
</body>
</html>