<?php
require_once("../conexion/conexion.php");
$sql = "SELECT
SUM(r.horas_uso) AS total
FROM respuestas r INNER JOIN aplicaciones a
ON r.id_app = a.id_app WHERE a.tipo='No Productiva'";
$resultado = mysqli_query($conexion,$sql);
$fila = mysqli_fetch_assoc($resultado);
//EN el infierno no los vi coomandos de php con sql
?>
<h1>horas anti productivas</h1>
<?php echo $fila['total']; ?>