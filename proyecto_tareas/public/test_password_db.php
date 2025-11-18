<?php
error_reporting(E_ALL); ini_set('display_errors',1);
require_once __DIR__ . '/../includes/conexion.php';

$email = 'admin@admin.com';
$stmt = $mysqli->prepare("SELECT id,nombre,email,contrasena FROM usuarios WHERE email = ?");
$stmt->bind_param('s',$email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

var_dump($row);

$plain = '123456';
$hash_db = $row['contrasena'] ?? null;

echo "<br>plain: ".htmlentities($plain)."<br>\n";
echo "hash_db: ".htmlentities($hash_db)."<br>\n";
echo "strlen(hash_db): ".(is_null($hash_db)?'NULL':strlen($hash_db))."<br>\n";
echo "bin2hex(hash_db): ".(is_null($hash_db)?'NULL':bin2hex($hash_db))."<br>\n";
echo "password_verify => ".(password_verify($plain,$hash_db)?'TRUE':'FALSE')."<br>\n";
