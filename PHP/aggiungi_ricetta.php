<?php
    session_start();
    require ("funzioni/fun_conn.php");

    $titolo=$_POST["titolo"];
    $data=$_POST["data"];
    $album=$_POST["album"];
    $prod=$_POST["prod"];

    $s = "INSERT INTO canzoni (titolo, album, data_pubb, prod) VALUES ('$titolo', '$album', '$data', '$prod')";
    $q = mysqli_query($c, $s);

    mysqli_close($c);

    header ("Location: pages/scelta_adm.php");
?>