<?php
include __DIR__ . "/../app/vista/includes/header.php";
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Soporte y Ayuda</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/soporte.css">
</head>
<body>


<!--  
<header>
  <div class="logo">
    <img src="images/incons/Logo_sistema_turism_cr.PNG" alt="Logo Turismo CR">
    <span>Turismo CR</span>
  </div>
  <nav>
    <ul>
      <li><a href="index.php">Inicio</a></li>
      <li><a href="#">Destinos</a></li>
      <li><a href="#">Hoteles</a></li>
      <li><a href="#">Actividades</a></li>
      <li><a href="#">Reservaciones</a></li>
      <li><a href="#">Mi Perfil</a></li>
      <li><a href="#">Iniciar Sesión</a></li>
    </ul>
  </nav>
</header>
-->
<section class="soporte">
  <h1>Soporte y Ayuda</h1>
  <p class="hero-text">Estamos aquí para ayudarte en todo momento</p>

  <!-- Contacto -->
   <div class="contacto">
    <div class="card">
      <img src="images/incons/telefono_icon.png" alt="Teléfono">
      <h3>Teléfono</h3>
      <p><a href="tel:+50622223333">+506 2222 3333</a></p>
      <p>Lunes a Viernes: 8am - 6pm</p>
      
    </div>
    <div class="card">
      <img src="images/incons/mail_icon.png" alt="Correo">
      <h3>Correo</h3>
      <p>soporte@turismocr.com</p>
    </div>
    <div class="card">
      <img src="images/incons/chat_icon.png" alt="Chat">
      <h3>Chat en línea</h3>
      <p>Disponible en horario laboral</p>
    </div>
   </div>

   <!-- Preguntas frecuentes -->
    <div class="faq">
      <h2>Preguntas Frecuentes</h2>
      <ul>
        <li>¿Cómo hago una reservación?</li>
        <li>¿Cómo cancelo o modifico mi reserva?</li>
        <li>¿Qué métodos de pago aceptan?</li>
        <li>¿Cuáles son las políticas de reembolso?</li>
      </ul>
    </div>

    <!-- Formulario de contacto  -->
     <div class="formulario">
      <h2>Envíanos tu consulta</h2>
      <form>
        <input type="text" placeholder="Nombre">
        <input type="email" placeholder="Correo">
        <textarea placeholder="Escribe tu consulta"></textarea>
        <button>Enviar</button>
      </form>
     </div>

     <!-- Botón regresar -->
      <div class="regresar">
        <a href="index.php" class="btn-regresar"><- Regresar al inicio</a>
      </div>
</section>

<footer>
  <p>&copy; 2026 Turismo Costa Rica - Todos los derechos reservados</p>
</footer>
  
</body>
</html>