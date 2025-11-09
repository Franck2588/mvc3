<?php
include("con.php");
// Datos a guardar
$ids = '2';
$des = '';

// 1. Sentencia SQL preparada para seguridad
$sql = "INSERT INTO entiejemplo (idx, descripcion) VALUES (?,?)";

// 2. Preparar y ejecutar la sentencia
$stmt = $pdo->prepare($sql);
$stmt->execute([$ids, $des]);

echo "Nuevo usuario insertado con ID: " . $pdo->lastInsertId();
?>
