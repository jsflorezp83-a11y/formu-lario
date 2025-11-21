<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $nota1 = $_POST['nota1'] !== '' ? $_POST['nota1'] : null;
    $nota2 = $_POST['nota2'] !== '' ? $_POST['nota2'] : null;
    $nota3 = $_POST['nota3'] !== '' ? $_POST['nota3'] : null;

    if ($nombre && $apellido) {
        $stmt = $pdo->prepare('INSERT INTO students (nombre, apellido, nota1, nota2, nota3) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$nombre, $apellido, $nota1, $nota2, $nota3]);
        $message = 'Estudiante guardado correctamente.';
    } else {
        $message = 'Nombre y apellido son obligatorios.';
    }
}

try {
    $rows = $pdo->query('SELECT * FROM students ORDER BY created_at DESC')->fetchAll();
} catch (Exception $e) {
    $rows = [];
    $message = 'Error al obtener estudiantes: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Estudiantes</title>
</head>
<body>
<h2>Bienvenido <?php echo htmlspecialchars($_SESSION['user']); ?></h2>
<p><a href="logout.php">Cerrar sesión</a></p>

<?php
if ($message) {
    echo "<p style='color:green;'>" . htmlspecialchars($message) . "</p>";
}
?>

<h3>Agregar Estudiante</h3>
<form method="post" action="students.php">
    <label>Nombre: <input type="text" name="nombre" required></label><br><br>
    <label>Apellido: <input type="text" name="apellido" required></label><br><br>
    <label>Nota 1: <input type="number" step="0.01" name="nota1"></label><br><br>
    <label>Nota 2: <input type="number" step="0.01" name="nota2"></label><br><br>
    <label>Nota 3: <input type="number" step="0.01" name="nota3"></label><br><br>
    <button type="submit">Guardar</button>
</form>

<h3>Listado de Estudiantes</h3>

<?php
if (count($rows) === 0) {
    echo "<p>No hay estudiantes registrados.</p>";
} else {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Nota 1</th><th>Nota 2</th><th>Nota 3</th><th>Fecha</th></tr>";

    foreach ($rows as $r) {
        echo "<tr>";
        echo "<td>" . $r['id'] . "</td>";
        echo "<td>" . htmlspecialchars($r['nombre']) . "</td>";
        echo "<td>" . htmlspecialchars($r['apellido']) . "</td>";
        echo "<td>" . $r['nota1'] . "</td>";
        echo "<td>" . $r['nota2'] . "</td>";
        echo "<td>" . $r['nota3'] . "</td>";
        echo "<td>" . $r['created_at'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>
</body>
</html>
