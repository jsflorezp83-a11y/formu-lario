<?php
session_start();
if (!empty($_SESSION['user'])) header('Location: students.php');
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if ($error): ?><div style="color:red;"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form method="post" action="login.php">
<label>Usuario: <input type="text" name="username" required></label><br><br>
<label>Contraseña: <input type="password" name="password" required></label><br><br>
<button type="submit">Enviar</button>
</form>
<p>Usuario/Contraseña: <b>admin / password</b></p>
</body>
</html>
