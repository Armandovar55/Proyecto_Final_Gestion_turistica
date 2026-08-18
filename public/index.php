<?php include __DIR__ . "/../app/vista/includes/header.php"?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema Turístico Costa Rica</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Mensaje de cierre de sesion -->
<?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
  <div class="alert success">
    ¡Sesión cerrada correctamente!
  </div>
<?php endif; ?>



 
 <!-- Sección principal -->
  <section class="hero">
    <h1>Descubre Costa Rica</h1>
    <p class="hero-text">Explora destinos, hoteles y actividades únicas</p>
    <form class="busqueda">
      <input type="text" placeholder="¿A dónde quieres ir?">
      <input type="date">
      <input type="date">
      <input type="number" placeholder="Personas">
      <button>Buscar</button>
    </form>
  </section>

  <!-- Destinos destacados -->
   <section class="destinos">
    <h2>Destinos destacados</h2>
    <div class="cards">
      <div class="card">
        <img src="images/destinos/ManuelAntonio.jpeg" alt="Manuel Antonio">
        <h3>manuel Antonio</h3>
        <p>Playas paradisíacas y selva tropical.</p>
        <a href="../app/vista/hoteles/api_hoteles/hoteles.php?destino_id=1" class="btn-ver-mas">Ver mas</a>
      </div>
      <div class="card">
        <img src="images/destinos/VolcanArenal.jpg" alt="Volcán Arenal">
        <h3>Volcán Arenal</h3>
        <p>Volcán Activo y aguas termales.</p>
        <a href="../app/vista/hoteles/api_hoteles/hoteles.php?destino_id=3" class="btn-ver-mas">Ver mas</a>
      </div>
      <div class="card">
        <img src="images/destinos/MonteVerde.jpeg" alt="Monteverde">
        <h3>Monteverde</h3>
        <p>Bosque nuboso y biodiversidad.</p>
        <a href="../app/vista/hoteles/api_hoteles/hoteles.php?destino_id=4" class="btn-ver-mas">Ver mas</a>
      </div>
    </div>
    
    <a href="../app/vista/destinos/destinos.php" class="btn-ver-mas">Ver más destinos</a>
   </section>

   <!-- Footer -->
    <footer>
      <p>&copy; 2026 Turismo Costa Rica - Todos los derechos reservados</p>
    </footer>



</body>
</html>