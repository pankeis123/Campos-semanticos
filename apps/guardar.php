<?php
require_once("../conexion/conexion.php");
$nombre = $_POST['nombre_app'];
$categoria = $_POST['categoria'];
$tipo = $_POST['tipo'];
$sql = "INSERT INTO aplicaciones
(nombre_app,categoria,tipo)
--YA me canse de estar sentando profe porfabor haga que nos den educacion fisica ya no quiero ser programador sentado
VALUES
('$nombre','$categoria','$tipo')";
mysqli_query($conexion,$sql);
header("Location: listar.php");
?>