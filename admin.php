<?php
require_once "proteger.php";

if ($_SESSION['rol'] !== "ROLE_ADMIN") {
    header("Location: no-autorizado.php");
    exit;
}

echo "Zona de administración";

