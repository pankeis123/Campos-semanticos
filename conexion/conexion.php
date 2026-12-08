<?php

$servidor = "localhost";
$usuario = "root";
$password = "root09218743";
$bd = "encuestas";
// porque esa contraseña ademas porque hay dos admins en la bs 
// -- el otro era con el comando basico de pineda se lo copie de su trabajo 
// no borro la clase y lo dejo allii abandonado
$conexion = mysqli_connect(
    $servidor,
    $usuario,
    $password,
    $bd
);