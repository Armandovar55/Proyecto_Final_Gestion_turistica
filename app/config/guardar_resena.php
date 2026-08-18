<?php
require_once __DIR__ . "/../core/Database.php";
$db = new Database();
$pdo = $db->conectar();

// Recibir datos del formulario
$hotel_id = isset($_POST['hotel_id']) ? (int)$_POST['hotel_id'] : 0;
$estrellas = isset($_POST['estrellas']) ? (int)$_POST['estrellas'] : 0;
$comentario = isset($_POST['comentario']) ? trim($_POST['comentario']) : "";

// Validar datos básicos
if ($hotel_id > 0 && $estrellas >= 1 && $estrellas <= 5 && !empty($comentario)) {
  $sql = "INSERT INTO reseñas (hotel_id, estrellas, comentario) VALUES (?, ?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$hotel_id, $estrellas, $comentario]);
  echo "Conexion con base de datos exitosa ";
}

// Redirigir de vuelta al hotelh
header("Location:/Proyecto_Final_PrograIV_Gestion_Turistica/app/modelos/Hotel.php?id=" . $hotel_id);
exit;
?>

