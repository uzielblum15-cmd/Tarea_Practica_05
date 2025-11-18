<?php
session_start();
require_once __DIR__ . '/conexion.php';

function login($email, $password) {
    global $mysqli;

    // Seleccionar el usuario usando SOLO la columna correcta: contrasena
    $sql = "SELECT id, nombre, contrasena, rol_id FROM usuarios WHERE email = ? LIMIT 1";
    $stmt = $mysqli->prepare($sql);

    if (!$stmt) {
        die("Error en prepare(): " . $mysqli->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        // Verificación correcta del hash
        if (password_verify($password, $row['contrasena'])) {

            // Crear sesión válida
            $_SESSION['user'] = [
                'id' => $row['id'],
                'nombre' => $row['nombre'],
                'rol_id' => $row['rol_id']
            ];

            return true;
        }
    }

    return false;
}

function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: /public/login.php');
        exit;
    }
}

function is_admin() {
    return isset($_SESSION['user']) && $_SESSION['user']['rol_id'] == 1;
}

function is_manager() {
    return isset($_SESSION['user']) && $_SESSION['user']['rol_id'] == 2;
}

function is_member() {
    return isset($_SESSION['user']) && $_SESSION['user']['rol_id'] == 3;
}
