<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php?msg=Debe iniciar sesión para continuar");
    exit;
}
