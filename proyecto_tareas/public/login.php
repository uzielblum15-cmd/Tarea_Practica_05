<?php
require_once __DIR__ . '/../includes/funciones.php';

if (!empty($_SESSION['user'])) {
  header('Location: /proyecto_tareas/public/dashboard.php');
  exit;
}

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';

  if (login($email, $password)) {
    header('Location: /proyecto_tareas/public/dashboard.php');
    exit;
  } else {
    $err = 'Credenciales inválidas';
  }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
  <h2>Iniciar sesión</h2>
  <?php if($err): ?><div class="error"><?php echo $err; ?></div><?php endif; ?>
  <form method="post">
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Contraseña</label>
    <input name="password" type="password" required>
    <button type="submit" class="btn">Entrar</button>
  </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
