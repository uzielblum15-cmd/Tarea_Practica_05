<?php
require_once __DIR__ . '/../includes/conexion.php';

$newHash = password_hash('123456', PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("UPDATE usuarios SET contrasena = ? WHERE email = 'admin@admin.com'");
$stmt->bind_param('s', $newHash);
$stmt->execute();

echo "Nuevo hash generado y guardado:<br>";
echo $newHash;
