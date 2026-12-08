<?php
//que bien se ven asi las lineas niveladas, no?
session_start();
    require_once("../conexion/conexion.php");
$sql = "SELECT * FROM aplicaciones";
$resultado = mysqli_query($conexion, $sql);
//porf abor simplifiquen este lenguaje porque td se separa de tr si son derivacion identicas a diferntees lineas no?
?>
    <!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>listador de apps</title>
</head>
<body>
<h1>Apps registradass</h1>
<a href="agregar.php">Añade una nueva app   </a> <br><br>
<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Categoría</th>
    <th>Tipo</th>
    <th>Acciones</th>
</tr>
<?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
<tr>
    <td><?php echo $fila['id_app']; ?></td>
        <td><?php echo $fila['nombre_app']; ?></td>
                <td><?php echo $fila['categoria']; ?></td>
                    <td><?php echo $fila['tipo']; ?></td>
                        </tr>
<tr>
    <td><?php echo $fila['id_app']; ?></td>
    <td><?php echo $fila['nombre_app']; ?></td>
    <td><?php echo $fila['categoria']; ?></td>
    <td><?php echo $fila['tipo']; ?></td>

    <td>

        <a href="editar.php?id=<?php echo $fila['id_app']; ?>">
            Editar
        </a>

        |

        <a href="eliminar.php?id=<?php echo $fila['id_app']; ?>">
            Eliminar
        </a>

    </td>
</tr>
                        <?php } ?>
</table>
</body>
</html>