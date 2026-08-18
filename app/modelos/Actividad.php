<?php 
function obtenerActividadesPorHotel($pdo, $hotel_id) {

  // Obtener tasa de cambio desde API
  $url = "https://open.er-api.com/v6/latest/CRC";
  $response = file_get_contents($url);
  $data = json_decode($response, true);
  $tasa = $data['rates']['USD'] ?? 0;

  // Traer actividades del hotel 
  $sql = "SELECT id, nombre, descripcion, precio, precio_usd FROM actividades WHERE hotel_id = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$hotel_id]);
  $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $actividades = [];
  foreach ($result as $row) {
    $row['precio_usd'] = ($tasa > 0) ? round($row['precio'] * $tasa, 2) : null;
    $actividades[] = $row;
  }
  
  return $actividades;

  }
  

?>