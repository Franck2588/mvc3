<?php
include("con.php");
$des = 'estoy actuali';
$ids = 2;

$sql = "UPDATE entiejemplo SET descripcion = ? WHERE idx = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$des, $ids]);

echo "actualizado $ids :).";
?>
