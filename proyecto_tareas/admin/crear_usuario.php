<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();
if (!is_admin()) { header('Location: /proyecto_tareas/public/dashboard.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $nombre = $_POST['nombre'];
  $email = $_POST['email'];
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $rol = intval($_POST['rol']);
  $sql = 'INSERT INTO usuarios (nombre,email,contrasena,rol_id) VALUES (?,?,?,?)';
  $stmt = $mysqli->prepare($sql);
  $stmt->bind_param('sssi',$nombre,$email,$pass,$rol);
  if ($stmt->execute()) { header('Location: /proyecto_tareas/admin/usuarios.php'); exit; } else { $err='Error al crear'; }
}
require_once __DIR__ . '/../includes/header.php';
$rolesRes = $mysqli->query('SELECT rol_id,rol_nombre FROM roles');
?>
<section class="card">
  <h2>Crear usuario</h2>
  <?php if($err): ?><div class="error"><?php echo $err; ?></div><?php endif; ?>
  <form method="post">
    <label>Nombre</label>
    <input name="nombre" required>
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Contraseña</label>
    <input name="password" type="password" required>
    <label>Rol</label>
    <select name="rol">
      <?php while($r = $rolesRes->fetch_assoc()): ?>
      <option value="<?php echo $r['rol_id']; ?>"><?php echo htmlspecialchars($r['rol_nombre']); ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn" type="submit">Crear</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
