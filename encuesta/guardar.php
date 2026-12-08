<?php
require_once("../conexion/conexion.php"); $nombre = $_POST['nombre']; $edad = $_POST['edad'];
$id_app = $_POST['id_app']; $horas = $_POST['horas_uso'];
$sql = "INSERT INTO encuestas (nombre,edad) VALUES
('$nombre','$edad')"; mysqli_query($conexion,$sql);
$id_encuesta = mysqli_insert_id($conexion);
$sql2 = "INSERT INTO respuestas (id_encuesta,id_app,horas_uso) VALUES
('$id_encuesta','$id_app','$horas')";
mysqli_query($conexion,$sql2);
echo "Encuestisima Saveada with exito";
?>
<?php
// no le diste funcion a esto ???
// olvide subirllo en git
//Esto ejecuta doom??
?>