<?php
  session_start();
  require_once __DIR__ . '/../app/controladores/UsuarioController.php';

  $mensaje = "";
  $tipo = ""; 

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = $_POST['usuario'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    if ($password !== $confirm){
      $mensaje = "Las contraseñas no coinciden.";
      $tipo = "error";
    } else {
      $usuarioController = new UsuarioController();
      $resultado = $usuarioController->registrar($nombre, $email, $password);

      if ($resultado === "success") {
        $_SESSION['usuario_email'] = $email;
        $mensaje = "Cuenta creada exitosamente.";
        $tipo = "success";
        header("Location: /Proyecto_Final_PrograIV_Gestion_Turistica/public/login.php");
        exit;
        
      } elseif ($resultado === "duplicado") {
        $mensaje = "El correo ya está registrado";
        $tipo = "warning";
        
      } else {
        $mensaje = "Error al registrar usuario";
        $tipo = "error";
      }
    }
  }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro</title>
  <link rel="stylesheet" href="css/register.css">
</head>
<body>
  <section class="registro">
    <h1>Crear Cuenta</h1>
    <?php if (!empty($mensaje)): ?>
      <div class="alert <?php echo $tipo; ?>">
        <?php echo $mensaje; ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="register.php">
      <input type="text" name="usuario" placeholder="Usuario" required>
      <input type="email" name="email" placeholder="Correo electronico" required>
      <input type="password" name="password" placeholder="Contraseña" required>
      <input type="password" name="password_confirm" placeholder="Confirmar contraseña" required>
      <button type="submit">Crear Cuenta</button>
    </form>
  </section>
</body>
</html>