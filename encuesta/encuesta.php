<?php
require_once("../conexion/conexion.php");
$sql = "SELECT * FROM aplicaciones";
$resultado = mysqli_query($conexion,$sql);
//Include <iosteam>
//Using namespace std;
//Que util es el training dojo en verdad
//COntniuando
// #include <iostream>
// using namespace std;
// int main() {
//     char operador;
//     double num1, GG;
//     cout << "Ingresa el operador (+, -, *, /): ";
//     cin >> operador;
//     cout << "Ingresa dos numeros: ";
//     cin >> num1 >> GG;
//     switch (operador) {
//         case '+':
//             cout << "papa final " << num1 + GG << endl;
//             break;
//         case '-':
//             cout << "papa final " << num1 - GG << endl;
//             break;
//         case '*':
//             cout << "PAPA final " << num1 * GG << endl;
//             break;
//         case '/':
//             if (num2 != 0) {
//                 cout << "PAPA FINAL: " << num1 / GG << endl;
//             } else {
//                cout << "mal: no se puede dibidir en 0 0 0 0 0" << endl; }
//             break;
//         default:
//             cout << "mal : este no es valido uwu" << endl;
//             break;
//     }
//     return 0;
// }
// habia mejores cosas que hacer quisa en este momento en ves de prpogramar una calduladora
//En comentarios de php? con c++ ??????
?>
<!DOCTYPE html>
<html lang="es"> <head><meta charset="UTF-8">    <title>Encuestionarios</title></head>
<body>
<h1>Encuesta de las Aplicaciones</h1>
<form action="guardar.php" method="POST">
<label>Nombre:</label>
<input type="text" name="nombre" required>
<br><br>
<label>Edad:</label>
<input type="number" name="edad" required>
<br><br>
<label>Aplicación:</label>
<select name="id_app">
<?php while($fila=mysqli_fetch_assoc($resultado)){ ?>
<option value="<?php echo $fila['id_app']; ?>">
<?php echo $fila['nombre_app']; ?> </option>
<?php } ?>
 </select>
  <br><br>
  <label>Horas de uso:</label>
   <input type="number" step="0.5" name="horas_uso" required>
    <br><br>
    <button type="submit">
    Savear La quest
    </button>
</form>
</body>
</html>