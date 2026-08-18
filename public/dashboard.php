<?php
  session_start();
  require __DIR__ . "/../app/core/Database.php";

  // Verificar sesión activa
  if (!isset($_SESSION['usuario_id'])) {
    header("Location: /../login.php");
    exit;
  }

  // Conectar y traer datos del usuario
  $db = new Database();
  $conn = $db->conectar();

  $stmt = $conn->prepare("SELECT nombre, email FROM usuarios WHERE id = :id");
  $stmt->bindParam(':id', $_SESSION['usuario_id']);
  $stmt->execute();
  $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="eS">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel del Cliente</title>
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
 <?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert <?php echo $_SESSION['flash_type']; ?>">
      <?php echo $_SESSION['flash_message']; ?>
    </div>
    <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
    <?php endif; ?>

  <header class="header">
    <h1>Turismo - Panel del Cliente</h1>
    <nav>
      <a href="index.php"><img src="images/incons/home_icon.png" alt="Inicio" class="icon">Incio</a>
      <a href="../app/controladores/perfilControler.php"><img src="images/incons/user_icon.png" alt="Perfil" class="icon">Perfil</a>
      <a href="/app/vista/reservas/reservaciones.php"><img src="images/incons/calendar_month_icon.png" alt="Reservaciones" class="icon">Reservaciones</a>
      <a href="logout.php"><img src="images/incons/logout_icon.png" alt="Salir" class="icon">Cerrar Sesión</a>
    </nav>
  </header>

  <main class="contenido">

   



    <section class="bienvenida">
      <h2>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?> </h2>
      <p>Tu correo registrado : <?php echo htmlspecialchars($usuario['email']); ?></p>
    </section>

    <section class="acciones">
      <div class="card">
        <img src="images/incons/calendar_month_icon.png" alt="Reservaciones" class="card-icon">
        <h3>Reservaciones</h3>
        <p>Consulta, crea o modifica tus reservaciones.</p>
        <a href="../app/vista/reservas/reservaciones.php" class="btn">Gestionar</a>
      </div>
      <div class="card">
        <img src="images/incons/user_icon.png" alt="Perfil" class="card-icon">
        <h3>Perfil</h3>
        <p>Actualiza tu información personal y contraseña.</p>
        <a href="../app/controladores/perfilControler.php" class="btn">Editar</a>
      </div>
    </section>
  </main>

  <footer class="footer">
    <p>&copy; 2026 Turismo. Todos los derechos reservados.</p>
  </footer>
  
</body>
</html>