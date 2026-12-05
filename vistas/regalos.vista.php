<?php

/**
 * Vista de regalos.php
 * Variables que recibe desde regalos.php:
 *
 * @var array   $listaRegalos   Regalos con su rey (JOIN): idRegalo, nombreRegalo, precioRegalo, idReyFK, nombreRey
 * @var array   $listaReyes     Reyes para el desplegable: idRey, nombreRey
 * @var string  $mensaje        Resultado de la última acción (vacío si no hay)
 * @var Formato $objetoFormato  Para formatear el precio
 * @var string  $valorId        Id del regalo en edición ("" = modo añadir)
 * @var string  $valorNombre    Nombre del regalo para el formulario
 * @var string  $valorPrecio    Precio del regalo para el formulario
 * @var string  $valorIdRey     Id del rey a preseleccionar en el desplegable
 */
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>Regalos</title>
    <?php include("includes/head.php"); ?>
</head>

<body>
    <header>
        <?php include("includes/menu.php"); ?>
    </header>

    <main>
    <h1>Regalos</h1>
    <?php if ($mensaje != ""): ?>
        <div class="aviso"><?= $mensaje ?></div>
    <?php endif; ?>
    <table>
        <!-- Header de la tabla -->
        <tr>
            <th>Regalo</th>
            <th>Precio</th>
            <th>Rey Mago</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($listaRegalos as $regalo): ?>
            <tr>
                <td><?= htmlspecialchars($regalo["nombreRegalo"]) ?> </td>
                <td><?= $objetoFormato->formatearPrecio($regalo["precioRegalo"]) ?></td>
                <td><?= htmlspecialchars($regalo["nombreRey"]) ?></td>
                <td>
                    <form action="regalos.php" method="post">
                        <input type="hidden" name="idRegalo" value="<?= $regalo["idRegalo"] ?>">
                        <button type="submit" name="borrar">Borrar</button>
                        <button type="submit" name="editar">Modificar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2><?= ($valorId == "") ? "Añadir regalo" : "Modificar regalo"; ?></h2>
    <form action="regalos.php" method="post">
        <input type="hidden" name="idRegalo" value="<?= $valorId ?>">

        <label>Nombre:
            <input type="text" name="nombre" maxlength="100" required value="<?= htmlspecialchars($valorNombre) ?>">
        </label>

        <label>Precio (€):
            <input type="number" name="precio" min="0" max="9999.99" step="0.01" required
                value="<?= $valorPrecio ?>">
        </label>

        <label>Rey Mago:
            <select name="idRey">
                <?php foreach ($listaReyes as $rey): ?>
                    <option
                        value="<?= $rey["idRey"] ?>"
                        <?=
                        /* Vemos si el option es selected o no || el etiquetita final no es una errata, cierra el elemento <option> tras el value y el (selected)*/
                        ($rey["idRey"] == $valorIdRey) ? "selected" : "" ?>>
                        <?= htmlspecialchars($rey["nombreRey"]) ?>
                    </option>

                <?php endforeach; ?>
            </select>
        </label>

        <?php if ($valorId == ""): ?>
            <button type="submit" name="insertar">Añadir</button>
        <?php else: ?>
            <button type="submit" name="modificar">Guardar cambios</button>
            <a href="regalos.php">Cancelar</a>
        <?php endif; ?>
    </form>
    </main>
</body>

</html>
