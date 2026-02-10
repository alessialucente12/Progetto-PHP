<?php
    session_start();
    require ("fun_conn.php");

    $Nome=$_POST["nome"];
    $Descrizione=$_POST["descrizione"];
    $Ingrediente_principale=$_POST["ingrediente"];
    $Tipo=$_POST["tipo"];

    $sql = "INSERT INTO ricette (Nome, Descrizione, Ingrediente_principale, Tipo ) VALUES ('$Nome', '$Descrizione', '$Ingrediente_principale', '$Tipo')";
    $query = mysqli_query($connessione, $sql);

    mysqli_close($connessione);

    header ("Location: ../pagine/contatti.php");
?>