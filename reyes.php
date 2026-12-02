<?php
require_once("clases/Reyes.php");

$objetoReyes = new Reyes();

$listaReyes = $objetoReyes->listarReyes();

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reyes Magos</title>
</head>

<body>
    <?php include("includes/menu.php"); ?>
    <h1>Reyes Magos</h1>

    <?php
    foreach ($listaReyes as $rey) {
        $entregas = $objetoReyes->listarEntregas($rey['idRey']);

        echo "<h2>" . $rey['nombreRey'] . "</h2>";
        echo "<table border='1'>";

        echo "<tr>";
        echo "<th>Regalo</th>";
        echo "<th>Niño</th>";
        echo "</tr>";

        $total = 0;
        foreach ($entregas as $entrega) {
            if ($entrega['esBuenoNino'] == 1) {
                $regaloEntregado = $entrega['nombreRegalo'];
                $total += $entrega['precioRegalo'];
            } else {
                $regaloEntregado = "Carbón";
                $regaloEntregado = "Carbón (pidió " . $entrega['nombreRegalo'] . ")";
            }

            echo "<tr>";
            echo "<td>" . $regaloEntregado . "</td>";
            echo "<td>" . $entrega['nombreNino'] . " " . $entrega['apellidosNino'] . "</td>";
            echo "</tr>";
        }
        echo "<tr>";
        echo "<th>Total</th>";
        echo "<th>" . number_format($total, 2, ',', '.') . " €</th>";
        echo "</tr>";
        echo "</table>";
    }
    ?>
</body>

</html>
