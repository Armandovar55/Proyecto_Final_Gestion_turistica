<?php
include __DIR__ . "/../../app/core/Database.php";

include_once __DIR__ .  "/Actividad.php";


$db = new Database();
$pdo = $db->conectar();

$hotel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM hoteles WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$hotel_id]);
$hotel = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hotel) {
  echo "Hotel no encontrado.";
  exit;
}

// Mostrar reseñas guardadas
$sql = "SELECT * FROM reseñas WHERE hotel_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$hotel['id']]);
$reseñas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// tarer precio del dolar API 
$url = "https://open.er-api.com/v6/latest/CRC";
$response = file_get_contents($url);
$data = json_decode($response, true);
$tasa = $data['rates']['USD'] ?? 0;

// Calcular precio en dólares
$precio_usd = ($tasa > 0) ? round($hotel['precio'] * $tasa, 2) : null;

$actividades = obtenerActividadesPorHotel($pdo, $hotel['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="../../public/css/hotel.css">
</head>
<body>
  

<?php if ($hotel): ?>
  <h2 class="hotel-nombre"><?php echo $hotel['nombre']; ?></h2>
  <img src="<?php echo $hotel['imagen']; ?>" alt="<?php echo $hotel['nombre']; ?>">
  <p class="precio">
    <strong>Precio base: ₡<?php echo $hotel['precio']; ?> / noche</strong><br>
    <?php if ($precio_usd !== null): ?>
      <strong>Precio en dólares: $<?php echo $precio_usd; ?> / noche</strong>
  <?php else: ?>
    <em>No disponible en dolares </em>
  <?php endif; ?>
</p>


<?php endif; ?>
<!-- Mostrar reseñas guardadas -->
<?php foreach ($reseñas as $r): ?>
  <div class="reseña">
    <p>
      <?php echo str_repeat("★", $r['estrellas']); ?>
      <?php echo str_repeat("☆", $r['estrellas']); ?>
    </p>
    <p><?php echo $r['comentario']; ?></p>
    <small><?php $r['creado_en']; ?></small>
  </div>
  <?php endforeach; ?>

<!-- Comentario -->
 <section class="comentarios">
  <h2 class="comentarios">Comentarios</h2>
  <!-- aquí se listan comentarios desde la BD -->
 </section>



 <!-- Actividades  -->

      <?php foreach ($actividades as $act): ?>
        <div class="actividad">
          <input type="checkbox" name="actividades[]" value="<?php echo $act['id']; ?>">
          <label>
            <strong><?php echo $act['nombre']; ?></strong> -
            ₡<?php echo $act['precio']; ?>
            $<?php echo $act['precio_usd']; ?><br>
            <em><?php echo $act['descripcion']; ?></em>
          </label>
        </div>
        <?php endforeach; ?>

    <!-- Aquí van actividades, fechas, personas, metodo de pago -->
     <button type="submit">Confirmar reserva</button>
   </form>

   <form action="../config/guardar_resena.php" method="POST">
    <input type="hidden" name="hotel_id" value="<?php echo $hotel['id']; ?>">


     <!-- Dar reseña -->
    <label>Tu calificación:</label>
    <div class="rating">
      <input type="radio" name="estrellas" id="star5" value="5"><label for="star5">★</label>
      <input type="radio" name="estrellas" id="star4" value="4"><label for="star4">★</label>
      <input type="radio" name="estrellas" id="star3" value="3"><label for="star3">★</label>
      <input type="radio" name="estrellas" id="star2" value="2"><label for="star2">★</label>
      <input type="radio" name="estrellas" id="star1" value="1"><label for="star1">★</label>
    </div>

    <textarea name="comentario" placeholder="Escribe tu reseña..." required></textarea>
    <button type="submit">Enviar reseña</button>
   </form>

    <!-- Boton de reservar Hotel -->
      <a href="../modelos/Reservacion.php?id=<?php echo $hotel['id']; ?>" class="btn-reservar">
        Reservar este Hotel
      </a>

   <!-- Contacto -->
    <section class="contacto">
      <h2 class="titulo-seccion">Contacto</h2>
      <p>
        <img src="../../public/images/incons/telefono_icon.png" alt="Teléfono" class="icono">
        <a href="tel:<?php echo $hotel['telefono']; ?>">
          <?php echo $hotel['telefono']; ?>
        </a>
      </p>
      <p>
      <img src="../../public/images/incons/mail_icon.png" alt="Correo" class="icono">
        <a href="mailto:<?php echo $hotel['correo']; ?>">
          <?php echo $hotel['correo']; ?>
      </p>    
    </section>
</body>
</html>
