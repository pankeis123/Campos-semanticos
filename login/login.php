<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>inicio de seison</title>
</head>
<body>
<h2>Inciar sesion</h2>
<form action="validar.php" method="POST">
    <label>Usuario</label>
    <input type="text" name="usuario" required>
    <br><br>
    <label>Contraseña</label>
    <input type="password" name="password" required>
    <br><br>
    <button type="submit">
    Iniciemos
    </button>
</form>
</body>
</html>