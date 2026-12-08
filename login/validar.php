<?php
    session_start();
    require_once("../conexion/conexion.php");

$usuario = $_POST['usuario'];
$password = $_POST['password'];
$sql = "SELECT * from usuarios
    where usuario='$usuario'
    and password='$password'";
        $resultado = mysqli_query($conexion,$sql);

if(mysqli_num_rows($resultado) > 0)
{$_SESSION['usuario'] = $usuario;
header("Location: ../dashboard/dashboard.php");}
    else
{echo "Escribiste uno o mas datos erroneos";
}
?>