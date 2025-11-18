<?php
require_once __DIR__ . '/../includes/conexion.php';
echo "Base: " . $mysqli->query("SELECT DATABASE() AS db")->fetch_assoc()['db'];
