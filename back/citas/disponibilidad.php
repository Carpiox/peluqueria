<?php
require_once __DIR__ . '/../config.php';

// Horario de la peluquería: 09:00 – 19:00 cada 30 minutos
$HORARIO_INICIO  = '09:00';
$HORARIO_FIN     = '19:00';
$INTERVALO_MIN   = 30;

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Método no permitido'], 405);
}

$fecha = $_GET['fecha'] ?? '';
if (!$fecha || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    jsonResponse(['error' => 'Parámetro "fecha" requerido (formato YYYY-MM-DD)'], 400);
}

// Horas ya reservadas ese día
$pdo  = getDB();
$stmt = $pdo->prepare('SELECT hora FROM citas WHERE fecha = ? AND estado != "cancelada"');
$stmt->execute([$fecha]);
$ocupadas = array_column($stmt->fetchAll(), 'hora');

// Generar todos los slots
$slots = [];
$actual = strtotime($HORARIO_INICIO);
$fin    = strtotime($HORARIO_FIN);

while ($actual < $fin) {
    $horaStr = date('H:i', $actual);
    $slots[] = [
        'hora'       => $horaStr,
        'disponible' => !in_array($horaStr . ':00', $ocupadas, true) && !in_array($horaStr, $ocupadas, true),
    ];
    $actual += $INTERVALO_MIN * 60;
}

jsonResponse(['fecha' => $fecha, 'slots' => $slots]);