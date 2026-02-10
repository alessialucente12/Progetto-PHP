<?php

    session_start();
    require ("funzioni/fun_conn.php");

    $c_user = mysqli_real_escape_string($c,$_SESSION["username"]);
    $s = "SELECT passw FROM utenti WHERE username = '$c_user'";
    $r = mysqli_query($c, $s);
    $user = mysqli_fetch_assoc($r);

    $username = mysqli_real_escape_string($c,$_POST["username"]);
    $c_psw = $user['passw'];
    $v_pass = mysqli_real_escape_string($c,$_POST["v_psw"]);
    $n_pass = mysqli_real_escape_string($c,$_POST["n_psw"]);

    if ($username != $c_user)
    {
        echo "Username inesistente";
    }
    elseif ($v_pass != $c_psw)
    {
        echo "La vecchia password è errata";
    }
    elseif (strlen($n_pass) < 8)
    {
        echo "La nuova password è troppo corta, deve essere almeno di 8 caratteri";
    }
    else
    {
        $s2 = "UPDATE utenti SET passw = '$n_pass' WHERE username = '$username'";
        $q = mysqli_query($c, $s2); 

        echo "<h4 style='text-align: center;'>Password cambiata con successo</h4>";
    }

    echo "<a href='pages/profilo.php' style='text-align: center;'>Torna alla pagina del profilo</a>";

    mysqli_close($c);
?>