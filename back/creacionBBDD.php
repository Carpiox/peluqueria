<?php
require_once __DIR__ . '/config.php';

$pdo = getDB();

$sql = "
CREATE TABLE IF NOT EXISTS usuarios (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100)        NOT NULL,
    email       VARCHAR(150)        NOT NULL UNIQUE,
    password    VARCHAR(255)        NOT NULL,
    rol         ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
    creado_en   DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS citas (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id      INT             NOT NULL,
    fecha           DATE            NOT NULL,
    hora            TIME            NOT NULL,
    servicio        VARCHAR(100)    NOT NULL,
    estado          ENUM('pendiente','confirmada','cancelada') NOT NULL DEFAULT 'pendiente',
    notas           TEXT,
    creado_en       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
";

try {
    $pdo->exec($sql);
    echo "Base de datos creada correctamente.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}