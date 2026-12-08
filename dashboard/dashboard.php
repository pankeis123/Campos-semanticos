<?php
session_start();
if(!isset($_SESSION['usuario']))
{header("Location: ../login/login.php");
// que es un dashboard ¿¿¿¿¿¿¿??????
// ----esta en la funcion inferior del git cheekealo
exit();}
?>


<!DOCTYPE html>
<html>
<head>
    <title>El Dashboard</title>
</head>
<body>
<h1>Holaa <?php echo $_SESSION['usuario']; ?></h1>
<a href="../login/logout.php">
Cierra mi sesion ya me voy
</a>

</body>
</html>
