<?php 
session_start();
require __DIR__ . "/../core/Database.php";

if (!isset($_SESSION['usuario_id'])) {
  header("location: ../../../../public/login.php");
  exit;
}

$db = new Database();
$conn = $db->conectar();

// Obtener datos del usaurio
$stmt = $conn->prepare("SELECT id, nombre, email, rol FROM usuarios WHERE id = :id");
$stmt->bindParam(':id', $_SESSION['usuario_id'], PDO::PARAM_INT);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = trim($_POST['nombre']);
  $email = trim($_POST['email']);

  if (!empty($nombre) && !empty($email)) {
    $update = $conn->prepare("UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id");
    $update->bindParam(':nombre', $nombre);
    $update->bindParam(':email', $email);
    $update->bindParam(':id', $_SESSION['usuario_id'], PDO::PARAM_INT);
    $update->execute();

    $mensaje = "Datos actualizados correctamente.";
    // Refrescar Datos 
    $usuario['nombre'] = $nombre;
    $usuario['email'] = $email;
  }else {
    $mensaje = "No puedes dejar campos vacíos.";
  }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil de Usuario</title>
  <link rel="stylesheet" href="../../public/css/perfil_usuario.css">
</head>
<body>

<?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<form method="POST">
  <div class="perfil-field">
    <img src="../../public/images/incons/user_icon.png" alt="Usuario">
  <label>Nombre:</label>
  <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
  </div>

  <div class="perfil-field">
    <img src="../../public/images/incons/mail_icon.png" alt="Email">
  <label>Email:</label>
  <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>">
  </div>

  <div class="perfil-field">
  <label>Rol:</label>
  <input type="text" value="<?php echo htmlspecialchars($usuario['rol']); ?>" readonly>
  </div>

  <button type="submit">Actualizar</button>
</form>

<a href="../../public/dashboard.php"><button type="button">Regresar al Dashboard</button></a>
  
</body>
</html>