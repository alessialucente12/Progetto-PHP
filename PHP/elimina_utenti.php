<?php
    session_start();
    require ("funzioni/fun_conn.php");

    $username = mysqli_real_escape_string($c,$_POST["username"]);

    $s = "DELETE FROM utenti WHERE username = '$username'";
    $q = mysqli_query($c, $s);

    echo "<h4 style='text-align: center;'>Utente eliminato con successo</h4>";
    echo "<a href='pages/profilo.php' style='text-align: center;'>Torna alla pagina del profilo</a>";

    mysqli_close($c);
?>
