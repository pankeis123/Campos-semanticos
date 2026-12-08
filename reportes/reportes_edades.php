<?php
require_once("../conexion/conexion.php");
$sql = "SELECT edad, COUNT(*) AS total FROM encuestas GROUP BY edad";
$resultado = mysqli_query($conexion,$sql);
//Yo todo inocente intentando terminar mis trabajos del baby
//los unicos profes que saben de programacion
//dejandonos ell trabajo mas pequeño como proyecto final:
?>
<h1>Encuestados por Edades o generacion</h1>
<table border="1">
<tr> <th>Edad</th> <th>Total</th> </tr>
<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>
<tr> <td><?php echo $fila['edad']; ?></td> <td><?php echo $fila['total']; ?></td> </tr>
<?php } ?>
</table>