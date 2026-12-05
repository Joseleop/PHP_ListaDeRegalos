<?php

/**
 * Vista de reyes.php
 * Variables que recibe desde reyes.php:
 *
 * @var array   $listaReyes     Reyes Magos: idRey, nombreRey
 * @var Reyes   $objetoReyes    Para pedir las entregas de cada rey (listarEntregas),
 *                              decidir qué recibe cada niño (decidirRegaloAEntregar)
 *                              y calcular el total de cada rey (calcularTotalGastado)
 * @var Formato $objetoFormato  Para formatear el total gastado
 */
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

    <?php foreach ($listaReyes as $rey): ?>
        <?php $entregasDelRey = $objetoReyes->listarEntregas($rey['idRey']); ?>

        <h2><?= htmlspecialchars($rey['nombreRey']) ?></h2>
        <table border="1">
            <!-- Cabecera de la tabla -->
            <tr>
                <th>Regalo</th>
                <th>Niño</th>
            </tr>

            <!-- Una fila por cada entrega -->
            <?php foreach ($entregasDelRey as $entrega): ?>
                <tr>
                    <td><?= htmlspecialchars($objetoReyes->decidirRegaloAEntregar($entrega)) ?></td>
                    <td><?= htmlspecialchars($entrega['nombreNino'] . " " . $entrega['apellidosNino']) ?></td>
                </tr>
            <?php endforeach; ?>

            <!-- Total gastado por el rey -->
            <tr>
                <th>Total</th>
                <th><?= $objetoFormato->formatearPrecio($objetoReyes->calcularTotalGastado($entregasDelRey)) ?></th>
            </tr>
        </table>
    <?php endforeach; ?>
</body>

</html>
