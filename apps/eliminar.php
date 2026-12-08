
<?php
//a no funcionaba porque no exisita el lista rpero porque la base de datos desaparece?????????
require_once("../conexion/conexion.php");
$id = $_GET['id']; $sql = "DELETE FROM aplicaciones
WHERE id_app='$id'";
mysqli_query($conexion,$sql); header("Location: listar.php");
?>