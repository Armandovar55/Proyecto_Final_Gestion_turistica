<?php
  session_start();
?>
<header>
  <div class="logo">
    <img src="/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/incons/Logo_sistema_turism_cr.PNG" alt="Logo Turismo CR">
    <link rel="stylesheet" href="/Proyecto_Final_PrograIV_Gestion_Turistica/public/css/header.css">
    <span>Turismo CR</span>
  </div>


  <nav>
    <ul>
      <li class="soporte">
        <a href="http://localhost/Proyecto_Final_PrograIV_Gestion_Turistica/public/soporte.php" class="btn-soporte">
          <img src="/Proyecto_Final_PrograIV_Gestion_Turistica/public/images/incons/contact_support.png" alt="Soporte y Ayuda">
          <span class="tooltip">Soporte y Ayuda</span>
        </a>
      </li>
    <li><a href="http://localhost/Proyecto_Final_PrograIV_Gestion_Turistica/public/index.php">Inicio</a></li>
    <li><a href="http://localhost/Proyecto_Final_PrograIV_Gestion_Turistica/app/vista/destinos/destinos.php">Destinos</a></li>
    <li><a href="http://localhost/Proyecto_Final_PrograIV_Gestion_Turistica/app/vista/hoteles/api_hoteles/hoteles.php">Hoteles</a></li>
    <li><a href="/Proyecto_Final_PrograIV_Gestion_Turistica/public/dashboard.php">perfil</a></li>
    

  <?php if (isset($_SESSION['usuario_id'])): ?>
    <?php 
      // Tomar solo la parte antes del @
      $username = explode('@', $_SESSION['usuario_email'])[0];
    ?>
    <!-- Opciones visibles solo si hay sesión -->
     <li><a href="#">Bienvenido, <?php echo htmlspecialchars($username); ?></a></li>
     <li><a href="Reservaciones link">Mis reservaciones</a></li>
      <li><a href="http://localhost/Proyecto_Final_PrograIV_Gestion_Turistica/public/logout.php">Cerrar sesión</a></li>
    <?php else: ?>
      <!-- Opciones visibles si NO hay sesión -->
       <li><a href="http://localhost/Proyecto_Final_PrograIV_Gestion_Turistica/public/login.php">Iniciar sesión</a></li>
    <?php endif; ?>
   </ul>
  </nav> 
  </header>
