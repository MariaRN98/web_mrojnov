<?php
session_start();
require_once "conexion.php";

$email = $_POST['email'] ?? "";
$password = $_POST['password'] ?? "";

// busca el usuario
$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    header("Location: login.php?msg=Credenciales incorrectas");
    exit;
}

$hashBD = $usuario['password'];

// intenta login normal con password_verify()
if (password_verify($password, $hashBD)) {

    // si el hash es antiguo (cost < 12), regenerarlo
    if (password_needs_rehash($hashBD, PASSWORD_DEFAULT, ['cost' => 12])) {
        $nuevoHash = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
        $upd = $pdo->prepare("UPDATE usuarios SET password = ? WHERE email = ?");
        $upd->execute([$nuevoHash, $email]);
    }

    $_SESSION['usuario'] = $usuario['email'];
    $_SESSION['rol'] = $usuario['rol'];
    header("Location: principal.php");
    exit;
}

// Si no coincide, comprobar si es MD5 antiguo

if ($hashBD === md5($password)) {

    // Actualizar a hash seguro
    $nuevoHash = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
    $upd = $pdo->prepare("UPDATE usuarios SET password = ? WHERE email = ?");
    $upd->execute([$nuevoHash, $email]);

    $_SESSION['usuario'] = $usuario['email'];
    $_SESSION['rol'] = $usuario['rol'];
    header("Location: principal.php");
    exit;
}

// Si nada coincide
header("Location: login.php?msg=Credenciales incorrectas");
exit;

