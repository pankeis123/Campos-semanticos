<?php
require_once("../conexion/conexion.php");
$id = $_POST['id_app'];
$nombre = $_POST['nombre_app'];
//SIento que es muy facil programar solo te demoras en conocer los comandos a decir verdad
//Es como si despues de aprenderlos la logica fuera sencilla y rebuscada a la ves
$categoria = $_POST['categoria'];
//a bueno no sabia pero ya c
// :C
$tipo = $_POST['tipo'];
$sql = "UPDATE aplicaciones SET nombre_app='$nombre',
categoria='$categoria', tipo='$tipo' WHERE id_app='$id'";
mysqli_query($conexion,$sql);
header("Location: listar.php");
?>