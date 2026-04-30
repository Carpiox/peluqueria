<?php
require_once __DIR__ . '/../config.php';

session_start();
if (empty($_SESSION['usuario_id'])) {
    jsonResponse(['error' => 'No autenticado'], 401);
}
if ($_SESSION['rol'] !== 'admin') {
    jsonResponse(['error' => 'Acceso denegado'], 403);
}

$pdo = getDB();

// GET → lista todos los usuarios
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query('SELECT id, nombre, email, rol, creado_en FROM usuarios ORDER BY creado_en DESC');
    jsonResponse($stmt->fetchAll());
}

// DELETE /usuarios/admin.php?id=X → elimina un usuario
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) jsonResponse(['error' => 'ID no válido'], 400);

    $pdo->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
    jsonResponse(['mensaje' => 'Usuario eliminado']);
}

jsonResponse(['error' => 'Método no permitido'], 405);