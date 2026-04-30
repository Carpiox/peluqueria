<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Método no permitido'], 405);
}

$body     = getBody();
$email    = trim($body['email']    ?? '');
$password = trim($body['password'] ?? '');

if (!$email || !$password) {
    jsonResponse(['error' => 'Email y contraseña son obligatorios'], 400);
}

$pdo  = getDB();
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    jsonResponse(['error' => 'Credenciales incorrectas'], 401);
}

// Token simple basado en sesión (sustituir por JWT en producción)
session_start();
$_SESSION['usuario_id'] = $user['id'];
$_SESSION['rol']        = $user['rol'];

jsonResponse([
    'mensaje' => 'Login correcto',
    'usuario' => [
        'id'     => $user['id'],
        'nombre' => $user['nombre'],
        'email'  => $user['email'],
        'rol'    => $user['rol'],
    ]
]);