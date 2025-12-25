<?php

# Conexion a la Base de Datos

$host = "localhost";
$user = "root";
$password = "";
$database = "peluqueria";

//Creamos la conexion cob la BBDD
$conexion = new mysqli($host, $user, $password, $database);

//Comprobamos la conexion con la bbdd
if ($conexion->connect_error){
    die("Conexion fallida: " .$conexion->connect_error);
}
?>