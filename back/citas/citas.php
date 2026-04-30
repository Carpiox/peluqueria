<?php
require_once __DIR__ . '/../config.php';

session_start();
if (empty($_SESSION['usuario_id'])) {
    jsonResponse(['error' => 'No autenticado'], 401);
}

$pdo  = getDB();
$uid  = $_SESSION['usuario_id'];
$rol  = $_SESSION['rol'];

// GET → cliente ve sus citas; admin ve todas
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($rol === 'admin') {
        $stmt = $pdo->query('
            SELECT c.*, u.nombre AS cliente
            FROM citas c
            JOIN usuarios u ON u.id = c.usuario_id
            ORDER BY c.fecha ASC, c.hora ASC
        ');
    } else {
        $stmt = $pdo->prepare('SELECT * FROM citas WHERE usuario_id = ? ORDER BY fecha ASC, hora ASC');
        $stmt->execute([$uid]);
    }
    jsonResponse($stmt->fetchAll());
}

// POST → crear nueva cita (cliente)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body     = getBody();
    $fecha    = $body['fecha']    ?? '';
    $hora     = $body['hora']     ?? '';
    $servicio = trim($body['servicio'] ?? '');
    $notas    = trim($body['notas']    ?? '');

    if (!$fecha || !$hora || !$servicio) {
        jsonResponse(['error' => 'Fecha, hora y servicio son obligatorios'], 400);
    }

    // Comprobar disponibilidad
    $stmt = $pdo->prepare('SELECT id FROM citas WHERE fecha = ? AND hora = ? AND estado != "cancelada"');
    $stmt->execute([$fecha, $hora]);
    if ($stmt->fetch()) {
        jsonResponse(['error' => 'Ese horario ya está ocupado'], 409);
    }

    $stmt = $pdo->prepare('INSERT INTO citas (usuario_id, fecha, hora, servicio, notas) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$uid, $fecha, $hora, $servicio, $notas]);

    jsonResponse(['mensaje' => 'Cita solicitada correctamente'], 201);
}

// PUT → admin confirma o cancela; cliente solo puede cancelar la suya
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $id     = intval($_GET['id'] ?? 0);
    $body   = getBody();
    $estado = $body['estado'] ?? '';

    if (!$id || !in_array($estado, ['confirmada', 'cancelada'], true)) {
        jsonResponse(['error' => 'Parámetros no válidos'], 400);
    }

    // El cliente solo puede cancelar sus propias citas
    if ($rol !== 'admin') {
        $stmt = $pdo->prepare('SELECT id FROM citas WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$id, $uid]);
        if (!$stmt->fetch()) jsonResponse(['error' => 'Cita no encontrada'], 404);
        if ($estado !== 'cancelada') jsonResponse(['error' => 'Solo puedes cancelar tus citas'], 403);
    }

    $pdo->prepare('UPDATE citas SET estado = ? WHERE id = ?')->execute([$estado, $id]);
    jsonResponse(['mensaje' => 'Cita actualizada']);
}

// DELETE → admin elimina una cita
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if ($rol !== 'admin') jsonResponse(['error' => 'Acceso denegado'], 403);

    $id = intval($_GET['id'] ?? 0);
    if (!$id) jsonResponse(['error' => 'ID no válido'], 400);

    $pdo->prepare('DELETE FROM citas WHERE id = ?')->execute([$id]);
    jsonResponse(['mensaje' => 'Cita eliminada']);
}

jsonResponse(['error' => 'Método no permitido'], 405);