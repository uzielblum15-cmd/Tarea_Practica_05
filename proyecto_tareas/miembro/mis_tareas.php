<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();
if (!is_member()) { header('Location: /public/dashboard.php'); exit; }
require_once __DIR__ . '/../includes/header.php';
$uid = $_SESSION['user']['id'];
$stmt = $mysqli->prepare('SELECT id,titulo,descripcion,estado FROM tareas WHERE usuario_id = ?');
$stmt->bind_param('i',$uid);
$stmt->execute();
$res = $stmt->get_result();
?>
<section class="card">
  <h2>Mis tareas</h2>
  <table class="table">
    <tr><th>Título</th><th>Estado</th><th>Acciones</th></tr>
    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($r['titulo']); ?></td>
      <td><?php echo htmlspecialchars($r['estado']); ?></td>
      <td><a href="/miembro/actualizar_estado.php?id=<?php echo $r['id']; ?>" class="btn">Actualizar</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
