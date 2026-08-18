<?php
  require 'Database.php';
  $db = new Database();
  $conn = $db->conectar();

  
  if ($conn) {
    echo "Conexión exitosa a la base de datos turismo.";
  } else {
    echo "Error al conectarse  la base de datos turismo.";
  }

?>