<?php

session_start();
require ("funzioni/fun_conn.php");

$nome_prod = mysqli_real_escape_string($c,$_POST["nome_prod"]);

$s = "DELETE FROM vestiti WHERE nome_prod = '$nome_prod'";
$q = mysqli_query($c, $s);

echo "<h4 style='text-align: center;'>Capo di abbigliamento eliminato con successo</h4>";
echo "<a href='pages/profilo.php' style='text-align: center;'>Torna alla pagina del profilo</a>";

mysqli_close($c);
?>