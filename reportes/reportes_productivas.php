<?php
require_once("../conexion/conexion.php"); $sql = "SELECT
SUM(r.horas_uso) AS total FROM respuestas r
INNER JOIN aplicaciones a ON r.id_app = a.id_app
WHERE a.tipo='Productiva'"; $resultado = mysqli_query($conexion,$sql); $fila = mysqli_fetch_assoc($resultado);
// esta institucion me quito las ganas de vivir
?>
<h1>HOras que son productivas</h1>

<?php echo $fila['total']; ?>