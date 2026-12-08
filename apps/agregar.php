<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>añadir apps</title>
</head>
<body>
<h1>nueva app</h1>
<form action="guardar.php" method="POST">

    <label>Nombre:</label>
    <input type="text" name="nombre_app" required>
        <br><br>
    <label>Categoría:</label>
    <input type="text" name="categoria" required>
    <br><br>
    <label>Tipo:</label>
    <select name="tipo">
        <option value="Productiva">
Productiva
        </option>
    <option value="No Productiva">
    Inproductiva      </option>
    </select>
    <br><br>
    <button type="submit">
        Guardar
    </button>
</form>
</body>
</html>
<?php
//fabor de dejar de cambiar el no productivo por inproductivo nose siquiera si existe esa palabra

?>