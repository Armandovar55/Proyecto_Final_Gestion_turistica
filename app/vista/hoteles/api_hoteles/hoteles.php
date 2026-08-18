<?php
// Control de acceso

include __DIR__ . "/../../includes/header.php"; 
require_once __DIR__ . "/../../../core/Database.php";

if (!isset($_SESSION['usuario_id'])) {
  header("Location: http://localhost/Proyecto_Final_PrograIV_Gestion_Turistica/public/login.php?error=login_required");
  exit;
}

$db = new Database();
$pdo = $db->conectar();
$destino_id = isset($_GET['destino_id']) ? (int)$_GET['destino_id'] : 1;

// Obtener coordenadas del destino
$sql = "SELECT lat, lon FROM destinos WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$destino_id]);
$destino = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener hoteles del destino
$sql = "SELECT * FROM hoteles WHERE destino_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$destino_id]);
$hoteles = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*----------------------------------------------------- */
// Colocar precio con covnersion a dolares por consumo de API
$url = "https://open.er-api.com/v6/latest/CRC";
$response = file_get_contents($url);
$data = json_decode($response, true);
$tasa = $data['rates']['USD'] ?? 0;
echo "Tasa actual CRC->USD" . $tasa;
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hoteles</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="/Proyecto_Final_PrograIV_Gestion_Turistica/public/css/hoteles.css">
  <style>
    #map { height: 400px; width: 100%; margin-top: 20px; }
  </style>
</head>
<body>

<img src="/public/images/hoteles/Hotel_Naoz/hotel-naoz.jpeg" alt="">
<div class="contenedor-hoteles">
<section class="hoteles-grid">
  <?php foreach ($hoteles as $hotel): ?>
    <div class="hotel-card">
      <img src="<?php echo $hotel['imagen']; ?>" alt="<?php echo $hotel['nombre']; ?>">
      <h3><?php echo $hotel['nombre']; ?></h3>
      <p><?php echo $hotel['descripcion']; ?></p>
      <p><strong>Desde ₡<?php echo $hotel['precio']; ?>
      ($<?php echo round($hotel['precio'] * $tasa, 2); ?>) / noche </strong></p>
      <p>Ubicación: Lat <?php echo $hotel['lat']; ?>, Lon <?php echo $hotel['lon']; ?></p>
      <a href="../../../modelos/Hotel.php?id=<?php echo $hotel['id']; ?>" class="btn-reservar">Reservar</a>
    </div>
    <?php endforeach; ?>
</section>

<!-- Mapa -->
 <div id="map"></div>
</div>



  <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

<?php if (!empty($hoteles)): ?>
  <script>

    
      var map = L.map("map").setView(
      [<?php echo $destino['lat']; ?>, <?php echo $destino['lon']; ?>], 13 /*14 */
    );
 

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { 
      attribution: '© OpenStreetMap contributors',
    subdomains: ['a', 'b', 'c']
    }).addTo(map);


    // Marcador de hoteles
    

    <?php foreach ($hoteles as $hotel): ?>
    
      L.marker([<?php echo $hotel['lat']; ?>, <?php echo $hotel['lon']; ?>]).addTo(map)
        .bindPopup("<?php echo $hotel['nombre']; ?>");
       
    <?php endforeach; ?>
 </script>
<?php else: ?>
  <p>No hay Hoteles registrados en la base de datos.</p>
  <?php endif; ?>
<!-- Botón regresar -->
 

</body>
</html>