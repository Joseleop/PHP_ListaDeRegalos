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
    <title>Reyes Magos</title>
    <?php include("includes/head.php"); ?>
</head>

<body>
    <header>
        <?php include("includes/menu.php"); ?>
    </header>

    <main>
    <h1>Reyes Magos</h1>

    <?php foreach ($listaReyes as $rey): ?>
        <?php $entregasDelRey = $objetoReyes->listarEntregas($rey['idRey']); ?>

        <h2><?= htmlspecialchars($rey['nombreRey']) ?></h2>
        <table class="tabla-reyes">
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
    </main>
</body>

</html>
