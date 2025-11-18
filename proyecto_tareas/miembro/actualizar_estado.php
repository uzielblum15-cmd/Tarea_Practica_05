<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();
if (!is_member()) { header('Location: /public/dashboard.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$uid = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $estado = $_POST['estado'];
  $stmt = $mysqli->prepare('UPDATE tareas SET estado = ? WHERE id = ? AND usuario_id = ?');
  $stmt->bind_param('sii',$estado,$id,$uid);
  $stmt->execute();
  header('Location: /miembro/mis_tareas.php');
  exit;
}
$stmt = $mysqli->prepare('SELECT id,titulo,estado FROM tareas WHERE id = ? AND usuario_id = ?');
$stmt->bind_param('ii',$id,$uid);
$stmt->execute();
$task = $stmt->get_result()->fetch_assoc();
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
  <h2>Actualizar estado</h2>
  <form method="post">
    <p><?php echo htmlspecialchars($task['titulo']); ?></p>
    <select name="estado">
      <option <?php if($task['estado']=='Pendiente') echo 'selected'; ?>>Pendiente</option>
      <option <?php if($task['estado']=='En proceso') echo 'selected'; ?>>En proceso</option>
      <option <?php if($task['estado']=='Completado') echo 'selected'; ?>>Completado</option>
    </select>
    <button class="btn" type="submit">Actualizar</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
