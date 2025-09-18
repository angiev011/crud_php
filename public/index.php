<?php

require_once __DIR__ . "/../app/config/database.php";

$conexion = new Database();
$db = $conexion->getConnection();

if ($db) {
    echo "Conexión exitosa a la base de datos";
} else {
    echo "No se pudo conectar a la base de datos";
}




?>