<?php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}


if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
  header("Location: ../../../../../public/login.php");
  exit;
}

require_once __DIR__ . "/../../core/Database.php";
$db = new Database();
$conn = $db->conectar();

// Consultar todos los usuarios 
$stmt = $conn->query("SELECT id, nombre, email, rol, creado_en FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . "/../../core/Database.php";
$db = new Database();
$conn = $db->conectar();

// Consultar todos los usuarios
$stmt = $conn->query("SELECT id, nombre, email, rol, creado_en FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Consultar destinos
$stmt = $conn->query("SELECT id, nombre, descripcion FROM destinos");
$destinos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Consultar hoteles
$stmt = $conn->query("SELECT id, destino_id, nombre,  telefono FROM hoteles");
$hoteles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Consultar actividades
$stmt = $conn->query("SELECT id,  nombre, hotel_id, precio FROM actividades");
$actividades = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Administrador</title>
  <link rel="stylesheet" href="css/admin_dashboard.css">
</head>
<body>

<header>
  <h1>Panel de Adminsitración</h1>
  <nav>
    <a href="admin_dashboard.php">Usuarios</a>
    <a href="../destinos/destinos.php">Destinos</a>
    <a href="../hoteles/api_hoteles/hoteles.php">Hoteles</a>
    <a href="informes.php">Informes</a>
    <a href=""></a>
  </nav>
</header>

<main>
  <h2>Usuarios regsitrados</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Usuario</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Fecha de creación</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $u):?>
        <tr>
          <td><?php echo $u['id']; ?></td>
          <td><?php echo $u['nombre']; ?></td>
          <td><?php echo $u['email']; ?></td>
          <td><?php echo $u['rol']; ?></td>
          <td><?php echo $u['creado_en'];?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
  </table>

  <button onclick="window.location.href='export_usuarios.php'">Exportar Usuarios</button>

  <h2 id="destinos">Destinos</h2>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th></tr></thead>
    <tbody>
      <?php foreach ($destinos as $d): ?>
        <tr>
          <td><?= $d['id'] ?></td>
          <td><?= $d['nombre'] ?></td>
          <td><?= $d['descripcion'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h2 id="hoteles">Hoteles</h2>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>destino_id</th><th>telefono</th></tr></thead>
    <tbody>
      <?php foreach ($hoteles as $h): ?>
        <tr>
          <td><?= $h['id'] ?></td>
          <td><?= $h['destino_id'] ?></td>
          <td><?= $h['nombre'] ?></td>
          <td><?= $h['telefono'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h2 id="actividades">Actividades</h2>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>hotel_id</th><th>Precio</th></tr></thead>
    <tbody>
      <?php foreach ($actividades as $a): ?>
        <tr>
          <td><?= $a['id'] ?></td>
          <td><?= $a['nombre'] ?></td>
          <td><?= $a['hotel_id'] ?></td>
          <td><?= $a['precio'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <button onclick="window.location.href='logout.php'">Cerrar Sesión</button>
</main>

  
</body>
</html>