<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();
if (!is_manager()) { header('Location: /proyecto_tareas/public/dashboard.php'); exit; }
require_once __DIR__ . '/../includes/header.php';

$res = $mysqli->query('SELECT t.id, t.titulo, t.descripcion, t.estado, u.nombre as responsable 
                       FROM tareas t 
                       JOIN usuarios u ON t.usuario_id = u.id');
?>
<section class="card">
  <h2>Tareas</h2>
  <a href="/proyecto_tareas/gerente/crear_tarea.php" class="btn">Crear tarea</a>

  <table class="table">
    <tr>
      <th>Título</th>
      <th>Responsable</th>
      <th>Estado</th>
      <th>Acciones</th>
    </tr>

    <?php while($row = $res->fetch_assoc()): ?>
    <tr id="tarea-<?php echo $row['id']; ?>">
      <td><?php echo htmlspecialchars($row['titulo']); ?></td>
      <td><?php echo htmlspecialchars($row['responsable']); ?></td>
      <td><?php echo htmlspecialchars($row['estado']); ?></td>
      <td>
        <a href="/proyecto_tareas/gerente/editar_tarea.php?id=<?php echo $row['id']; ?>" class="btn">Editar</a>

        <!-- BOTÓN AJAX -->
        <button class="btn danger" onclick="eliminarTarea(<?php echo $row['id']; ?>)">
          Eliminar
        </button>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</section>

<script>
function eliminarTarea(id) {
    if (!confirm("¿Eliminar esta tarea?")) return;

    fetch('/proyecto_tareas/gerente/eliminar_tarea.php?id=' + id)
    .then(response => {
        if (response.ok) {
            const fila = document.getElementById('tarea-' + id);
            fila.style.transition = "opacity 0.4s";
            fila.style.opacity = "0";
            setTimeout(() => fila.remove(), 400);
        } else {
            alert("Error al eliminar la tarea.");
        }
    })
    .catch(error => {
        alert("Error de conexión.");
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
