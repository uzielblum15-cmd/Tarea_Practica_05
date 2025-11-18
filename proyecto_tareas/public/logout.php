<?php
require_once __DIR__ . '/../includes/funciones.php';
session_destroy();
header('Location: /proyecto_tareas/public/login.php');
exit;
