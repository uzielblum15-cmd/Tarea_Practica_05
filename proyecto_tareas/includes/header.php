<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="/proyecto_tareas/css/estilo.css">
<title>Sistema de Tareas</title>
</head>
<body>
<header class="topbar">
  <div class="brand">Tareas</div>
  <nav class="nav">
    <?php if(!empty($_SESSION['user'])): ?>
    <span class="user">Hola, <?php echo htmlspecialchars($_SESSION['user']['nombre']); ?></span>
    <a href="/proyecto_tareas/public/logout.php" class="btn">Salir</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
