<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'gestion_tareas';
$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_errno) {
  die('Error de conexión');
}
$mysqli->set_charset('utf8mb4');
