<?php
session_start();
include __DIR__ . "/../core/Database.php";
$db = new Database();
$pdo = $db->conectar();

// variables del formulario
$usuario_id = $_SESSION['usuario_id'];
$hotel_id = $_POST['hotel_id'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];
$personas = $_POST['personas'];
$metodo_pago = $_POST['metodo_pago'];
$actividades_seleccionadas = $_POST['actividades'] ?? [];

/* Validar fechas exclusivas */
$sql = "SELECT COUNT(*) FROM reservaciones
        WHERE hotel_id = ? AND
        ((check_in <= ? AND check_out >= ?) OR (check_in <= ? AND check_out >= ?))";
$stmt = $pdo->prepare($sql);
$stmt->execute([$hotel_id, $check_in, $check_in, $check_out, $check_out]);
if ($stmt->fetchColumn() > 0) {
  die("Las fechas ya están reservadas para este hotel.");
}

/* Calcular precio total con IVA (13%) */
$sql = "SELECT precio FROM hoteles WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$hotel_id]);
$precio_hotel = $stmt->fetchColumn();

$total_colones = $precio_hotel;
foreach ($actividades_seleccionadas as $act_id) {
  $sql = "SELECT precio FROM actividades WHERE id = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$act_id]);
  $total_colones += $stmt->fetchColumn();
}
$total_colones = $total_colones * 1.13;

/* Guardar reservacion */
$sql = "INSERT INTO reservaciones (usuario_id, hotel_id, check_in, check_out, personas, precio_total, metodo_pago, estado)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmada')";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id, $hotel_id, $check_in, $check_out, $personas, $total_colones, $metodo_pago]);
$reserva_id = $pdo->lastInsertId();

/* Guardar actividades seleccioandas  */
foreach ($actividades_seleccionadas as $act_id) {
  $sql = "INSERT INTO reservas_actividades (reserva_id, actividad_id) VALUES (?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$reserva_id, $act_id]);
}

header("Location:/Proyecto_Final_PrograIV_Gestion_Turistica/app/vista/reservas/confirmaciones.php?reserva_id=" . $reserva_id);
exit;
?>

// COntrolador de procesar reservas 