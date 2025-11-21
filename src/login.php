<?php

session_start();
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') header('Location: index.php');

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && hash('sha256', $password) === $user['password']) {
    $_SESSION['user'] = $user['username'];
    header('Location: students.php'); exit;
}

header('Location: index.php?error=' . urlencode('Usuario o contraseña incorrectos'));
