<?php
  // datos para enlace la base de datos
  $servidor = "localhost";
  $usuario = "root";
  $password = "admin";
  $base_datos = "proyectoejemplo";
  $conectaBD = new mysqli($servidor, $usuario, $password, $base_datos);

  if ($conectaBD->connect_error) {
    die("Error de conexión: " . $conectaBD->connect_error);
    }
?>
