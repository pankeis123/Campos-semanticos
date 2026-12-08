<?php

require_once("../conexion/conexion.php");

// y si nos compramos el gta 67
$sql = "SELECT
a.nombre_app,
SUM(r.horas_uso) AS total_horas
FROM respuestas r
INNER JOIN aplicaciones a
ON r.id_app = a.id_app
GROUP BY a.nombre_app";

$resultado = mysqli_query($conexion, $sql);

//porquen o no habre este archivo ya busque la ruta media hora y no abre en localhost tamibiienenanov weihfasdjfkahsldfjkahsdf
//a lla vi oprque a no es cierto no la encontre
//  http://localhost/Encuesta/reportes/reportes_apps.php
//casi se me moja la laptop por los aspersores perop grasias
$apps = [];
$horas = [];

while($fila = mysqli_fetch_assoc($resultado))
{
    $apps[] = $fila['nombre_app'];
    $horas[] = $fila['total_horas'];
}

?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Reporte de Aplicaciones</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<h1>Horas por Aplicación</h1>

<canvas id="grafica"></canvas>

<script>

const aplicaciones =
<?php echo json_encode($apps); ?>;

const horas =
<?php echo json_encode($horas); ?>;

new Chart(
document.getElementById('grafica'),
{
    type: 'bar',
    data:
    {
        labels: aplicaciones,
        datasets:
    [{
            label: 'Horas de Uso',
            data: horas,
            backgroundColor:
            [
                '#ff0037',
                '#0099ff',
                '#ffb701',
                '#00ffff',
                '#5500ff',
                '#ff8000'
            ]
        }]
    }
});

</script>

</body>

</html>