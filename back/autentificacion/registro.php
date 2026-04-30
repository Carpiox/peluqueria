<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Método no permitido'], 405);
}

$body = getBody();
$nombre   = trim($body['nombre']   ?? '');
$email    = trim($body['email']    ?? '');
$password = trim($body['password'] ?? '');

if (!$nombre || !$email || !$password) {
    jsonResponse(['error' => 'Todos los campos son obligatorios'], 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Email no válido'], 400);
}
if (strlen($password) < 6) {
    jsonResponse(['error' => 'La contraseña debe tener al menos 6 caracteres'], 400);
}

$pdo = getDB();

$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    jsonResponse(['error' => 'El email ya está registrado'], 409);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)');
$stmt->execute([$nombre, $email, $hash]);

jsonResponse(['mensaje' => 'Usuario registrado correctamente'], 201);