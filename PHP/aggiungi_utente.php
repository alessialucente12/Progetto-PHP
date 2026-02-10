<?php
    session_start();
    require ("funzioni/fun_conn.php");

    $nome=$_POST["nome"];
    $data=$_POST["data"];
    $tipo=$_POST["tipo"];
    $descr=$_POST["descr"];

    $s = "INSERT INTO vestiti (nome_prod, d_drop, tipo, descr) VALUES ('$nome', '$data', '$tipo', '$descr')";
    $q = mysqli_query($c, $s);

    mysqli_close($c);

    header ("Location: pages/scelta_adm.php");
?>
