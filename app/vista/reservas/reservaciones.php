<?php 
session_start();
require __DIR__ . "../../../core/Database.php";

if (!isset($_SESSION['usuario_id'])) {
  header("Location:../../../../../public/login.php");
  exit;
}

$db = new Database();
$conn = $db->conectar();

$usuario_id = $_SESSION['usuario_id'];

// Traer todas las reservaciones del usuario
$sql = "SELECT r.id, h.nombre AS hotel, r.check_in, r.check_out, r.personas, r.precio_total, r.metodo_pago, r.estado, r.creado_en
        FROM reservaciones r
        INNER JOIN hoteles h ON r.hotel_id = h.id
        WHERE r.usuario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$usuario_id]);
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Reservaciones</title>
  <link rel="stylesheet" href="../../../public/css/reservaciones_dash.css">
</head>
<body>
  <h1>Mis Reservaciones</h1>

  <?php if (count($reservas) > 0): ?>
    <table class="tabla-reservas">
      <thead>
        <tr>
          <th>ID</th>
          <th>Hotel</th>
          <th>Check-In</th>
          <th>Check-Out</th>
          <th>Personas</th>
          <th>Precio Total</th>
          <th>Método de Pago</th>
          <th>Estado</th>
          <th>Creado en</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservas as $reserva):?>
        <tr>
          <td><?php echo $reserva['id']; ?></td>
          <td><?php echo htmlspecialchars($reserva['hotel']); ?></td>
          <td><?php echo $reserva['check_in']; ?></td>
          <td><?php echo $reserva['check_out']; ?></td>
          <td><?php echo $reserva['personas']; ?></td>
          <td>₡<?php echo number_format($reserva['precio_total'], 2); ?></td>
          <td><?php echo $reserva['metodo_pago']; ?></td>
          <td><?php echo $reserva['estado']; ?></td>
          <td><?php echo $reserva['creado_en']; ?></td>
          <td>
            <form action="../../config/eliminar_reserva.php" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta reservacion?');">
              <input type="hidden" name="reserva_id" value="<?php echo $reserva['id']; ?>">
              <button type="submit" class="btn-eliminar">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
      <p>No tienes reservaciones registradas</p>
    <?php endif; ?>

    <div>
      <a href="../../../public/dashboard.php">
        <button type="button" class="btn-regresar">Regresar al Dashboard</button>
      </a>
    </div>
  
</body>
</html>