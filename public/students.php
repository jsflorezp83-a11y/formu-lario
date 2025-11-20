<?php
// si no viene del login, redirigimos
if (!isset($_POST['login']) || !isset($_POST['password'])) {
    header("Location: index.php");
    exit;
}

echo "<h1>Formulario de Estudiantes</h1>";

echo '
<form method="POST" action="">
Nombre: <input type="text" name="nombre"><br><br>
Apellido: <input type="text" name="apellido"><br><br>
Nota 1: <input type="number" name="n1" step="0.01"><br><br>
Nota 2: <input type="number" name="n2" step="0.01"><br><br>
Nota 3: <input type="number" name="n3" step="0.01"><br><br>
<button type="submit">Guardar</button>
</form>
';

if ($_POST) {
    echo "<h2>Datos Recibidos:</h2>";
    echo "Nombre: " . $_POST['nombre'] . "<br>";
    echo "Apellido: " . $_POST['apellido'] . "<br>";
    echo "Nota1: " . $_POST['n1'] . "<br>";
    echo "Nota2: " . $_POST['n2'] . "<br>";
    echo "Nota3: " . $_POST['n3'] . "<br>";
}
