<?php
session_start();
require __DIR__ . "/../core/Database.php";

$db = new Database();
$conn = $db->conectar();

$token = $_GET['token'] ?? null;
$error = "";
$success = "";

if ($token) {
  // Bucar token en BD
  $stmt= $conn->prepare("SELECT usuario_id, expira FROM password_resets WHERE token = :token");
  $stmt->bindParam(':token', $token);
  $stmt->execute();
  $reset = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($reset && strtotime($reset['expira']) > time()) {
    // Si se envió el formulario 
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $password = $_POST['password'];
      $confirm = $_POST['confirm'];

      if ($password === $confirm) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Actualizar contraseña
        $stmt = $conn->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
        $stmt->bindParam(':password', $hash);
        $stmt->bindParam(':id', $reset['usuario_id']);
        $stmt->execute();

        // Eliminar token
        $stmt = $conn->prepare("DELETE FROM password_resets WHERE token = :token");
        $stmt->bindParam(':token', $token);
        $stmt->execute();

        $success = "Tu contraseña ha sido restablecida correctamente.";
      }else {
        $error = "Las contraseñas no coinciden.";
      }
    }
  }else {
    $error = "El enlace de recuperación no es valido o ha expirado.";
  }
} else {
  $error = "Token no proporcionado.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restablecer contraseña</title>
  <link rel="stylesheet" href="../../public/css/reset_password.css">
</head>
<body>
  <section class="reset-container">
    <div class="reset-card">
      <h1>Restablecer contraseña</h1>

      <?php if ($error): ?>
        <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
          <div class="alert success"><?php echo $success; ?></div>
          <a href="../../public/login.php" class="btn volver">Ir al Login</a>
          <?php else: ?>
            <form method="POST">
            <input type="password" name="password" placeholder="Nueva contraseña" required>
            <input type="password" name="confirm" placeholder="Confirmar contraseña" required>
            <button type="submit" class="btn reset">Guardar nueva contraseña</button>
            </form>
          <?php endif; ?>
    </div>
  </section>
</body>
</html>