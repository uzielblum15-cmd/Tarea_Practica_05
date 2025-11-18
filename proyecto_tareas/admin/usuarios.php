<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();
if (!is_admin()) { header('Location: /proyecto_tareas/public/dashboard.php'); exit; }

require_once __DIR__ . '/../includes/header.php';
global $mysqli;

$res = $mysqli->query('SELECT u.id, u.nombre, u.email, r.rol_nombre 
                       FROM usuarios u 
                       JOIN roles r ON u.rol_id = r.rol_id');
?>

<section class="card">
  <h2>Usuarios</h2>
  <a href="/proyecto_tareas/admin/crear_usuario.php" class="btn">Crear usuario</a>

  <table class="table">
    <tr>
      <th>Nombre</th>
      <th>Email</th>
      <th>Rol</th>
      <th>Acciones</th>
    </tr>

    <?php while ($row = $res->fetch_assoc()): ?>
    <tr id="user-<?php echo $row['id']; ?>">
      <td><?php echo htmlspecialchars($row['nombre']); ?></td>
      <td><?php echo htmlspecialchars($row['email']); ?></td>
      <td><?php echo htmlspecialchars($row['rol_nombre']); ?></td>
      <td>
        <button class="btn danger" onclick="eliminarUsuario(<?php echo $row['id']; ?>)">Eliminar</button>
      </td>
    </tr>
    <?php endwhile; ?>

  </table>
</section>

<script>
function eliminarUsuario(id) {
  if (!confirm("¿Seguro que quieres eliminar este usuario?")) return;

  fetch('/proyecto_tareas/admin/eliminar_usuario.php?id=' + id)
    .then(res => res.text())
    .then(resp => {
        if (resp.includes('OK')) {
            document.getElementById('user-' + id).remove();
        } else {
            alert("Error al eliminar: " + resp);
        }
    })
    .catch(err => alert("Error: " + err));
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
