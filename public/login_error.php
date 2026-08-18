<?php
  session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Error de inicio de sesión</title>
  <link rel="stylesheet" href="css/login_error.css">
</head>
<body>
  <section class="error-container">
    <div class="error-card">
      <img src="images/incons/warning_icon.png" alt="Error" class="error-icon">
      <h1>Usuario o contraseña incorrectos</h1>
      <p>Por favor, verifica tus datos o utiliza la opción de recuperación.</p>

      <div class="acciones">
        <a href="login.php" class="btn retry">
          <img src="images/incons/retry_icon.png" alt="Reintentar" class="btn-icon"> Intentar nuevamente
        </a>
        <a href="../app/controladores/RecuperarController.php" class="btn recover">
          <img src="images/incons/key_icon.png" alt="Recuperar" class="btn-icon"> Recuperar contraseña
        </a>
      </div>
    </div>
  </section>
  
</body>
</html>