
<?php
// destinos.php
include __DIR__ . "/../includes/header.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Destinos</title>
  <link rel="stylesheet" href="../../../public/css/style.css">
  <link rel="stylesheet" href="../../../public/css/destinos.css">
</head>
<body>

<section class="hero-destinos">
  <h1>Explora nuestros destinos</h1>
  <p>Descubre lugares únicos, experiencias inolvidables y aventuras que te esperan.</p>
</section>

<section class="destinos">
  <div class="cards">

     <div class="card">
      <img src="../../../public/images/destinos/PuertoViejo.jpeg" alt="Puerto Viejo">
      <h3>Puerto Viejo</h3>
      <p>Playas caribeñas y cultura afrocaribeña.</p>
      <a href="../hoteles/api_hoteles/hoteles.php?destino_id=5" class="btn-ver-mas">Ver mas</a>
    </div>

   
     <div class="card">
      <img src="../../../public/images/destinos/Rincon_de_la_Vieja.jpg" alt="Rincón de la Vieja">
      <h3>Rincón de la Vieja</h3>
      <p>Volcán, aguas termales y aventura.</p>
      <a href="../hoteles/api_hoteles/hoteles.php?destino_id=6" class="btn-ver-mas">Ver mas</a>
    </div>


     <div class="card">
      <img src="../../../public/images/destinos/Playa_conchal.jpg" alt="Playa Conchal">
      <h3>Playa Conchal</h3>
      <p>Arena de conchas y guas cristalinas.</p>
      <a href="../hoteles/api_hoteles/hoteles.php?destino_id=7" class="btn-ver-mas">Ver mas</a>
    </div>

  </div>
</section>

<footer>
  <p>&copy; 2026 Agencia de Viajes. Todos los derechos reservados</p>
</footer>
</body>
</html>