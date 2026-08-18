<?php
session_start();
require __DIR__ . "/../core/Database.php";
$db = new Database();
$pdo = $db->conectar();

if (!isset($_SESSION['usuario_id'])) {
  header("Location:../../../../public/login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $reserva_id = $_POST['reserva_id'];

  $db = new Database();
  $conn = $db->conectar();

  // Eliminar actividades asociadas
  $sql = "DELETE FROM reservas_actividades WHERE reserva_id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->execute([$reserva_id]);

  // Eliminar la reservación
  $sql = "DELETE FROM reservaciones WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->execute([$reserva_id]);

  header("Location: ../vista/reservas/reservaciones.php");
  exit;
}
?>