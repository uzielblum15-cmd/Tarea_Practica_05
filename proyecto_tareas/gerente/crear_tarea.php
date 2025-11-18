<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();
if (!is_manager()) { header('Location: /proyecto_tareas/public/dashboard.php'); exit; }
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $titulo = $_POST['titulo'];
  $descripcion = $_POST['descripcion'];
  $usuario_id = intval($_POST['usuario_id']);
  $stmt = $mysqli->prepare('INSERT INTO tareas (titulo,descripcion,usuario_id) VALUES (?,?,?)');
  $stmt->bind_param('ssi',$titulo,$descripcion,$usuario_id);
  if ($stmt->execute()) { header('Location: /proyecto_tareas/gerente/tareas.php'); exit; } else { $err='Error al crear'; }
}
$users = $mysqli->query('SELECT id,nombre FROM usuarios WHERE rol_id=3');
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
  <h2>Crear tarea</h2>
  <?php if($err): ?><div class="error"><?php echo $err; ?></div><?php endif; ?>
  <form method="post">
    <label>Título</label>
    <input name="titulo" required>
    <label>Descripción</label>
    <textarea name="descripcion"></textarea>
    <label>Asignar a</label>
    <select name="usuario_id">
      <?php while($u = $users->fetch_assoc()): ?>
      <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['nombre']); ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn" type="submit">Crear</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
