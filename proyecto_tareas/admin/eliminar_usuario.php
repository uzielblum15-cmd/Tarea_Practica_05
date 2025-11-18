<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();

if (!is_admin()) exit("NO");
if (!isset($_GET['id'])) exit("NO");

global $mysqli;
$id = intval($_GET['id']);

// Evitar que el admin se autoelimine a sí mismo
if ($id == $_SESSION['user']['id']) exit("NO");

// Ejecutar eliminación
$mysqli->query("DELETE FROM usuarios WHERE id = $id");

echo "OK";
