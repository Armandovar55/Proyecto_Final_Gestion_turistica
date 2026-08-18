<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$mail = $_SESSION['fake_mail'] ?? null;

if (isset($_GET['token'])) {
  require __DIR__ . "/reset_password.php";
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bandeja de simulada</title>
  <link rel="stylesheet" href="../../public/css/inbox_mail.css">
</head>
<body>
  <section class="inbox-container">
    <div class="inbox-card">
      <img src="../../public/images/incons/mail_icon.png" alt="Correo" class="mail-icon">
      <h1>Bandeja simulada</h1>
    
      <p>Este apartado simula la llegada de un correo de recuperación.</p>

  <?php if ($mail): ?>
    <div class="mail">
      <h2><?php echo $mail['subject']; ?></h2>
      <p><?php echo $mail['body']; ?></p>
      <small>Recibido a las <?php echo $mail['time']; ?></small>
    </div>
  <?php else: ?>
      <p>No tienes correos nuevos.</p>
  <?php endif; ?>
   </div>
  </section>
  </body>
  </html>