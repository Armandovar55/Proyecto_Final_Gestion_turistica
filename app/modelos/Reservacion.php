<?php

include __DIR__ . "/../core/Database.php";
include_once __DIR__ . "/Actividad.php";

$db = new Database();
$pdo = $db->conectar();

// Obtener todos los hoteles

$hotel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM hoteles WHERE id = ?");
$stmt->execute([$hotel_id]);
$hotel = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hotel) {
  die("Hotel no encontrado.");
}

// Calcular precio en dólares
$url = "https://open.er-api.com/v6/latest/CRC";
$response = file_get_contents($url);
$data = json_decode($response, true);
$tasa = $data['rates']['USD'] ?? 0;
$hotel['precio_usd'] = ($tasa > 0) ? round($hotel['precio'] * $tasa, 2) : null;

// Obtener actividades
$actividades = obtenerActividadesPorHotel($pdo, $hotel['id']);

?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reserva Hotel</title>
  <link rel="stylesheet" href="../../public/css/reservaciones.css">
</head>
<body>

<form action="../controladores/ReservaController.php" method="POST"></form>
<input type="hidden" name="hotel_id" value="<?php echo $hotel['id']; ?>">

<main>
    <!-- Informacion del hotel -->
  <section class="hotel-info">
    <h1><?php echo $hotel['nombre']; ?></h1>
    <p><strong>Ubicación:</strong> lat <?php echo $hotel['lat']; ?>, lon <?php echo $hotel['lon']; ?></p>
    <p><strong>Precio por noche:</strong> ₡<?php echo $hotel['precio']; ?> / 
    $<?php echo $hotel['precio_usd']; ?></p>
  </section>

  <form action="../controladores/ReservaController.php" method="POST">
  <input type="hidden" name="hotel_id" value="<?php echo $hotel['id']; ?>">
</form>

  <!-- Actividades  -->
   <section class="actividades">
    <h2 class="titulo-actividades">Actividades disponibles</h2>
    <form action="../controladores/ReservaController.php" method="POST">
      <input type="hidden" name="hotel_id" value="<?php echo $hotel['id']; ?>">

      <?php foreach ($actividades as $act): ?>
        <div class="actividad">
          <input type="checkbox" name="actividades[]" value="<?php echo $act['id']; ?>">
          <label>
            <strong><?php echo $act['nombre']; ?></strong>
            ₡<?php echo $act['precio']; ?> /
            $<?php echo $act['precio_usd']; ?><br>
            <em><?php echo $act['descripcion']; ?></em>
          </label>
        </div>
        <?php endforeach; ?>

        <!-- Fechas -->
         <label for="check_in">Check-in:</label>
         <input type="date" id="check_in" name="check_in" required>

          <label for="check_out">Check-out:</label>
         <input type="date" id="check_out" name="check_out" required>

         <!-- Cantidad de personas -->
         <label for="personas">Cantidad de personas:</label>
         <input type="number" id="personas" name="personas" min="1" max="8" required>

         <!-- Método de pago -->
          <label for="metodo_pago">Método de pago:</label>
          <select name="metodo_pago" id="metodo_pago" required>
            <option value="tarjeta">Tarjeta de crédito</option>
            <option value="paypal">Paypal</option>
            <option value="transferencia">Tranferecnia bancaria</option>
          </select>

          <!-- Botón -->
           <button type="submit">Confirmar reserva</button>

    </form>
   </section>
   

</main>
</body>
</html>