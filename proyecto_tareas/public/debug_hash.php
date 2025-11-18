<?php
require_once __DIR__ . '/../includes/conexion.php';

$stmt = $mysqli->prepare("SELECT id, nombre, email, contrasena FROM usuarios WHERE email = 'admin@admin.com'");
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

var_dump($row);

echo "<hr>Hash from DB:<br>";
echo htmlentities($row['contrasena'])."<br>";

echo "<hr>Binary dump:<br>";
echo bin2hex($row['contrasena'])."<br>";
