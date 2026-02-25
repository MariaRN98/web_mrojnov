<?php
require_once "constantes.php";

try {
    $dsn = "mysql:host=" . HOST . ";dbname=" . BD . ";port=" . PORT . ";charset=utf8";
    $pdo = new PDO($dsn, USER, PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

