<?php
--PASEME el champan yo quiero pasrtel con nutella yo quiero tu amor
--Gracias por tanto actividad 2.1 de German perdon por tan poco

$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "encuesta_movil";

$conexion = mysqli_connect(
    $servidor,
    $usuario,
    $password,
    $bd
);

if(!$conexion){
    die("Error de conexión");
}

?>