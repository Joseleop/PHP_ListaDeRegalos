<?php

/**
 * Vista de busqueda.php
 * Variables que recibe desde busqueda.php:
 *
 * @var string     $mensaje             Resultado de añadir un regalo (vacío si no hay)
 * @var array      $listaNinos          Niños para el desplegable: idNino, nombreNino, apellidosNino...
 * @var string     $idNinoSeleccionado  Id del niño elegido ("" si aún no se ha elegido)
 * @var array|null $ninoSeleccionado    Datos del niño elegido (null si aún no se ha elegido)
 * @var array      $regalosDelNino      Regalos que ya ha pedido: idRegalo, nombreRegalo
 * @var array      $regalosDisponibles  Regalos que todavía no ha pedido: idRegalo, nombreRegalo
 */
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>Búsqueda</title>
    <?php include("includes/head.php"); ?>
</head>

<body>
    <header>
        <?php include("includes/menu.php"); ?>
    </header>

    <main>
    <h1>Búsqueda de regalos</h1>

    <?php if ($mensaje != ""): ?>
        <div class="aviso"><?= $mensaje ?></div>
    <?php endif; ?>
    <form action="busqueda.php" method="post">
        <label>Niño:
            <select name="idNino">
                <?php foreach ($listaNinos as $nino): ?>
                    <option
                        value="<?= $nino["idNino"] ?>"
                        <?= ($nino["idNino"] == $idNinoSeleccionado) ? "selected" : "" ?>>
                        <?= htmlspecialchars($nino["nombreNino"] . " " . $nino["apellidosNino"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Ver regalos</button>
    </form>

    <?php if ($ninoSeleccionado != null): ?>
        <h2>Regalos de <?= htmlspecialchars($ninoSeleccionado["nombreNino"] . " " . $ninoSeleccionado["apellidosNino"]) ?></h2>

        <?php if (count($regalosDelNino) == 0): ?>
            <p>Este niño todavía no ha pedido ningún regalo.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($regalosDelNino as $regalo): ?>
                    <li><?= htmlspecialchars($regalo["nombreRegalo"]) ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif; ?>

        <form action="busqueda.php" method="post">
            <input type="hidden" name="idNino" value="<?= $idNinoSeleccionado ?>">
            <label>Añadir regalo:
                <select name="idRegalo">
                    <?php foreach ($regalosDisponibles as $regalo): ?>
                        <option
                            value="<?= $regalo["idRegalo"] ?>">
                            <?= htmlspecialchars($regalo["nombreRegalo"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" name="anadirRegalo">Añadir</button>
        </form>
    <?php endif; ?>
    </main>
</body>

</html>
