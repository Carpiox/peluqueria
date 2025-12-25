<?php

# Creacion de la BBDD, una vez creada verificará que esta creadad para asi no reescribirla

$host = "localhost";
$user = "root";
$password = "";

#Conexion sin seleccionar BBDD
$conexion = new mysqli($host, $user, $password);
if ($conexion->connect_error){
    die("Conexion fallida: " .$conexion->connect_error);
}

#Creamos la BBDD si no exsite
$sql = "CREATE DATABASE IF NOT EXISTS peluqueria";

if ($conexion->query($sql) === TRUE ){
    echo "Base de datos creada correctamente";
}else{
    echo "Error al crear la bade de datos: " . $conexion->error;
}

#Seleccionamos la BBDD
$conexion->select_db("peluqueria");

#Creacion de la tabla usuarios
$usuarios = "CREATE TABLE IF NOT EXISTS usuarios(
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(20) NOT NULL,
email VARCHAR(50) NOT NULL UNIQUE,
password VARCHAR(30) NOT NULL,
rol ENUM('user','admin') DEFAULT 'user'
)";
$conexion->query($usuarios);

#Creacion de la tabla citas
$citas = "CREATE TABLE IF NOT EXISTS citas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado ENUM('pendiente','confirmada','denegada') DEFAULT 'pendiente'
    FROEIGN KEY (usuario_id) REFERENCES usuarios(id)
)";
$conexion->query($citas);

echo "Tablas creadas correctamente";

//Cerramos la conexion
$conexion->close();



?>