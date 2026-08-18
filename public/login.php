<?php
  session_start();
  require_once __DIR__ . '/../app/controladores/UsuarioController.php';


  $mensaje = "";
  $tipo = "";

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $usuarioController = new UsuarioController();
    $usuario = $usuarioController->login($email, $password);

    if ($usuario) {
      // Guardar datos de sesión
      $_SESSION['usuario_id'] = $usuario['id'];
      $_SESSION['usuario_email'] = $usuario['email'];
      $_SESSION['usuario_rol'] = $usuario['rol'];

      // Mensaje de éxito y redirección
      $_SESSION['flash_message'] = "Inicio de sesión exitoso.";
      $_SESSION['flash_type'] = "success";

      $rol = strtolower(trim($usuario['rol']));
      if ($rol === 'admin') {
        header("Location: admin.php");
        exit;
      }elseif ($rol === 'cliente'){
        header("Location: dashboard.php");
      exit;
      }else {
        $_SESSION['flash_message'] = "Usuario o contraseña incorrectos";
        $_SESSION['flash_type'] = "error";
         header("Location: login_error.php");
        exit;
      }
  } else {
    header("Location: login_error.php");
        exit;
  }
    
   }

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  
<section class="login">
  <h1>Bienvenido</h1>
  <p class="subtitulo">Elige una opción para continuar</p>

  <!-- Opción: Tengo una cuenta -->
   <input type="radio" name="opcion" id="opLogin" hidden>
   <label for="opLogin" class="btn-opcion">Tengo una cuenta</label>

   <input type="radio" name="opcion" id="opRegistro" hidden>
    <label for="opRegistro" class="btn-opcion">Crear cuenta</label>

    <!-- mensaje de alerta  -->
     <?php if (!empty($mensaje)): ?>
      <div class="alert <?php echo $tipo; ?>">
        <?php echo htmlspecialchars($mensaje); ?>
      </div>
      <?php endif; ?>

   <form class="form-login oculto" method="POST" action="login.php">
    <h2 class="centrado">Iniciar sesión</h2>
    <div class="input-group">
      <img src="images/incons/user_icon.png" alt="Usuario" class="icon">
      <input type="text" name="email" placeholder="Usuario o correo" required> 
    </div>
    <div class="input-group">
      <img src="images/incons/password_icon.png" alt="Contraseña" class="icon">
      <input type="password" name="password" placeholder="Contraseña" 
      title="Debe tener entre 8 y 15 caracteres, incluir mayúscula, minúscula, números y símbolos especiales" required>
    </div>

    <!-- Bóton regresar arriba -->

    <button type="submit" class="btn-login">Iniciar Sesión</button>

    <!-- 
    <div class="social-login">
      <p>inicia sesión con:</p>
      <button class="btn-social google">Google</button>
      <button class="btn-social facebook">Facebook</button>
      <button class="btn-social apple">Apple</button>
    </div>
    -->

    
    

   <!-- Opción: Crear cuenta -->
    <label for="opRegistro" class="btn-opciones">Crear cuenta</label>


     <input type="radio" name="opcion" id="opRegistro" hidden>
      <label for="opRegistro" class="btn-opcion">Crear cuenta</label>
      
    <div class="centrado">
      <a href="index.php" class="btn-regresar">Regresar al inicio</a>
    </div>
     </form>

   <form class="form-registro oculto" method="POST" action="register.php" >
    <h2>Crear cuenta</h2>
    <div class="input-group">
      <img src="images/incons/user_icon.png" alt="Usuario" class="icon">
      <input type="text" name="usuario" placeholder="Usuario" required>
    </div>
    <div class="input-group">
      <img src="images/incons/mail_icon.png" alt="Correo" class="icon">
      <input type="email" name="email" placeholder="Correo electrónico" required>
    </div>
    <div class="input-group">
      <img src="images/incons/password_icon.png" alt="Validar Contraseña" class="icon">
      <input type="password" name="password" placeholder="Contraseña" 
      title="Debe tener entre 8 y 15 caracteres, incluir mayúscula, minúscula, números y símbolos especiales" required>
    </div>
    <div class="input-group">
      <img src="images/incons/password_icon.png" alt="Validar Contraseña" class="icon">
      <input type="password" name="password_confirm" placeholder="Validar contraseña"
      title="Repite la contraseña para confirmarla" required>
    </div>

    <!-- Botón regresar arriba -->
    
    <button type="submit" class="btn-login">Crear Cuenta</button>
   <!--  
    <div class="social-login">
      <p>Regístrate con:</p>
      <button class="btn-social google">Google</button>
      <button class="btn-social facebook">Facebook</button>
      <button class="btn-social apple">Apple</button>
    </div>
    -->
    <!-- Boton de regresar -->
     <div class="centrado">
      <a href="index.php" class="btn-regresar">Regresar al inicio</a>
     </div>
    </form>

</section>

</body>
</html>