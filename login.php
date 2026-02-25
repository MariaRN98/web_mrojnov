<?php
session_start();
$mensaje = $_GET['msg'] ?? "";
?>

<form action="validar_login.php" method="POST">
    <input type="email" name="email" placeholder="Correo" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Entrar</button>
</form>

<p style="color:red;">
    <?= htmlspecialchars($mensaje) ?>
</p>
