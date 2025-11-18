<?php
require_once __DIR__ . '/../includes/funciones.php';
require_login();
if (!is_manager()) { http_response_code(403); exit; }

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $mysqli->prepare("DELETE FROM tareas WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}

http_response_code(200);
echo "OK";
