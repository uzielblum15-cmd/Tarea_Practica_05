<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();

if (is_admin()) {
  header('Location: /proyecto_tareas/admin/usuarios.php');
  exit;
}

if (is_manager()) {
  header('Location: /proyecto_tareas/gerente/tareas.php');
  exit;
}

if (is_member()) {
  header('Location: /proyecto_tareas/miembro/mis_tareas.php');
  exit;
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
  <h2>Dashboard</h2>
  <p>No tienes un rol válido asignado.</p>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
