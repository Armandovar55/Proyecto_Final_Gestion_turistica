<?php 
$reserva_id = isset($_GET['reserva_id']) ? (int)$_GET['reserva_id'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reserva confimada</title>
  <link rel="stylesheet" href="../../../public/css/reservaciones.css">
</head>
<body>
  <main>
    <h1>!Reserva confirmada¡</h1>
    <p>Tu reservación ha sido registrada con éxito.</p>
    <p><strong>Número de reserva:</strong><?php echo $reserva_id; ?></p>

    <a href="/Proyecto_Final_PrograIV_Gestion_Turistica/public/index.php" class="btn-volver">Volver al inicio</a>
  </main>
  
</body>
</html>