<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();
if (!is_manager()) { header('Location: /public/dashboard.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $titulo = $_POST['titulo'];
  $descripcion = $_POST['descripcion'];
  $estado = $_POST['estado'];
  $usuario_id = intval($_POST['usuario_id']);
  $stmt = $mysqli->prepare('UPDATE tareas SET titulo=?, descripcion=?, estado=?, usuario_id=? WHERE id=?');
  $stmt->bind_param('sssii',$titulo,$descripcion,$estado,$usuario_id,$id);
  if ($stmt->execute()) { header('Location: /proyecto_tareas/gerente/tareas.php'); exit; } else { $err='Error al actualizar'; }
}
$taskRes = $mysqli->query('SELECT * FROM tareas WHERE id = ' . $id);
$task = $taskRes->fetch_assoc();
$users = $mysqli->query('SELECT id,nombre FROM usuarios WHERE rol_id=3');
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
  <h2>Editar tarea</h2>
  <?php if($err): ?><div class="error"><?php echo $err; ?></div><?php endif; ?>
  <form method="post">
    <label>Título</label>
    <input name="titulo" value="<?php echo htmlspecialchars($task['titulo']); ?>" required>
    <label>Descripción</label>
    <textarea name="descripcion"><?php echo htmlspecialchars($task['descripcion']); ?></textarea>
    <label>Estado</label>
    <select name="estado">
      <option <?php if($task['estado']=='Pendiente') echo 'selected'; ?>>Pendiente</option>
      <option <?php if($task['estado']=='En proceso') echo 'selected'; ?>>En proceso</option>
      <option <?php if($task['estado']=='Completado') echo 'selected'; ?>>Completado</option>
    </select>
    <label>Asignar a</label>
    <select name="usuario_id">
      <?php while($u = $users->fetch_assoc()): ?>
      <option value="<?php echo $u['id']; ?>" <?php if($u['id']==$task['usuario_id']) echo 'selected'; ?>><?php echo htmlspecialchars($u['nombre']); ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn" type="submit">Guardar</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
