<?php
$prodotti = array(
    array("nome" => "spaghetti", "marca" => "A", "prezzo" => 2),
    array("nome" => "fusilli", "marca" => "A", "prezzo" => 3),
    array("nome" => "spaghetti", "marca" => "B", "prezzo" => 1.5),
    array("nome" => "riso", "marca" => "A", "prezzo" => 3.5)
);

$marca = $_POST["marca"];
echo "<a1>Versione con foreach:</a1>";
echo "<table border='1'> <tr><th> nome </th><th>prezzo</th></tr>";
foreach ($prodotti as $prodotto) {
    if ($prodotto["marca"] == $marca) {
        $nome = $prodotto["nome"];
        $prezzo = $prodotto["prezzo"];
        echo "<tr> <td> $nome </td><td> $prezzo </td>";
    }
}
echo "</table>";
echo "<br></br>";


// con il for
echo "<a1>Versione con for:</a1>";
echo "<table border='1'> <tr><th> nome </th><th>prezzo</th></tr>";

for ($i = 0; $i < count($prodotti); $i++) {
    $prodotto = $prodotti[$i];
    if ($prodotto["marca"] == $marca) {
        $nome = $prodotto["nome"];
        $prezzo = $prodotto["prezzo"];
        echo "<tr> <td> $nome </td><td> $prezzo </td>";
    }
}

echo "</table>";
?>
