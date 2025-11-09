<?php
// Consulta para seleccionar todos los usuarios
include("con.php");

$stmt = $pdo->query('SELECT idx, descripcion FROM entiejemplo');

// Recorrer los resultados
while ($row = $stmt->fetch())
{
    echo "ID: {$row['idx']}, Descripcion: {$row['descripcion']} \n";
}
?>
