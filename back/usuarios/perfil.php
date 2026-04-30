<?php
require_once __DIR__ . '/../config.php';

session_start();
if (empty($_SESSION['usuario_id'])) {
    jsonResponse(['error' => 'No autenticado'], 401);
}

$pdo  = getDB();
$id   = $_SESSION['usuario_id'];

// GET /usuarios/perfil.php → devuelve datos del usuario
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT id, nombre, email, rol, creado_en FROM usuarios WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    if (!$user) jsonResponse(['error' => 'Usuario no encontrado'], 404);
    jsonResponse($user);
}

// PUT /usuarios/perfil.php → actualiza nombre o contraseña
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $body   = getBody();
    $nombre = trim($body['nombre']   ?? '');
    $pass   = trim($body['password'] ?? '');

    if ($nombre) {
        $pdo->prepare('UPDATE usuarios SET nombre = ? WHERE id = ?')->execute([$nombre, $id]);
    }
    if ($pass) {
        if (strlen($pass) < 6) jsonResponse(['error' => 'La contraseña debe tener al menos 6 caracteres'], 400);
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $pdo->prepare('UPDATE usuarios SET password = ? WHERE id = ?')->execute([$hash, $id]);
    }
    jsonResponse(['mensaje' => 'Perfil actualizado correctamente']);
}

jsonResponse(['error' => 'Método no permitido'], 405);