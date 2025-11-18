<?php
require_once __DIR__ . '/../includes/conexion.php';
$email = 'admin@admin.com';
$stmt = $mysqli->prepare('SELECT id, nombre, contrasena FROM usuarios WHERE email = ? LIMIT 1');
if (!$stmt) { echo 'prepare error: '.$mysqli->error; exit; }
$stmt->bind_param('s',$email);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
var_dump($row);
if (!$row) { echo 'No existe usuario con ese email.'; exit; }
$plain = '123456';
echo '<br>Plain: '.$plain.'<br>';
$hash = $row['contrasena'] ?? $row['contrasena'] ?? null;
echo 'Hash (desde BD): ' . htmlentities($hash) . '<br>';
if ($hash === null) { echo 'La columna de hash no existe o es null.'; exit; }
echo 'password_verify => ' . (password_verify($plain, $hash) ? 'TRUE' : 'FALSE');
