<?php
require_once("../conexion/conexion.php");
$id = $_GET['id'];
$sql = "SELECT * FROM aplicaciones  WHERE id_app = '$id'";
$resultado = mysqli_query($conexion,$sql);
$fila = mysqli_fetch_assoc($resultado);
//ahogandome en clase casi no falta nunca
?>
<!DOCTYPE html>
<html>
<head>
  <title>Editar</title>
</head>
<body>
<h1>Editar Aplicación</h1>
<form action="actualizar.php" method="POST">
    <inputtype="hidden" name="id_app"value="<?php echo $fila['id_app']; ?>" ><label>Nombre:</label> <input type="text" name="nombre_app" value="<?php echo $fila['nombre_app']; ?>" required    ><br><br>
  <label>Categoría:</label>
<input
type="text"
name="categoria"
value="<?php echo $fila['categoria']; ?>" required> <br><br>
<label>Tipo:</label>    <select name="tipo">
<option value="Productiva">
Productiva
        </option><option value="No Productiva">       Inproductiva</option>    </select>
<br><br>    <button type="submit">Actualizar</button>
</form>
</body>
</html>
