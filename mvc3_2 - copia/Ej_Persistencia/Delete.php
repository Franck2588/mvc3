<?php
include("con.php");
$ids = 2;
$sql = "DELETE FROM entiejemplo WHERE idx = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$ids]);

echo "eliminado $ids :)";
?>
