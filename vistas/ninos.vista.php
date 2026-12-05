<?php

/**
 * Vista de ninos.php
 * Variables que recibe desde ninos.php:
 *
 * @var array   $listaNinos      Niños ordenados por nombre: idNino, nombreNino, apellidosNino, fechaNacimientoNino, esBuenoNino
 * @var string  $mensaje         Resultado de la última acción (vacío si no hay)
 * @var Formato $objetoFormato   Para formatear la fecha y el Sí/No
 * @var string  $valorId         Id del niño en edición ("" = modo añadir)
 * @var string  $valorNombre     Nombre del niño para el formulario
 * @var string  $valorApellidos  Apellidos del niño para el formulario
 * @var string  $valorFecha      Fecha de nacimiento para el formulario (aaaa-mm-dd)
 * @var int     $valorBueno      1 = bueno, 0 = malo (para preseleccionar el desplegable)
 */
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niños</title>
</head>

<body>
    <?php include("includes/menu.php"); ?>
    <h1>Niños</h1>
    <p><?= $mensaje ?></p>

    <table border="1">
        <!-- Header de la tabla -->
        <tr>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Fecha de nacimiento</th>
            <th>Bueno</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($listaNinos as $nino): ?>
            <tr>
                <td> <?= htmlspecialchars($nino["nombreNino"]) ?> </td>
                <td> <?= htmlspecialchars($nino["apellidosNino"]) ?> </td>
                <td> <?= $objetoFormato->formatearFecha($nino["fechaNacimientoNino"]) ?> </td>
                <td> <?= $objetoFormato->formatearEsBueno($nino["esBuenoNino"]) ?> </td>
                <td>
                    <form action="ninos.php" method="post">
                        <input type="hidden" name="idNino" value="<?= $nino["idNino"] ?>">
                        <button type="submit" name="borrar">Borrar</button>
                        <button type="submit" name="editar">Modificar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

    <h2><?= ($valorId == "") ? "Añadir niño" : "Modificar niño" ?></h2>
    <form action="ninos.php" method="post">
        <input type="hidden" name="idNino" value="<?= $valorId ?>">
        <label>Nombre:
            <input type="text" name="nombre" maxlength="45" required
                value="<?= htmlspecialchars($valorNombre) ?>">
        </label>
        <br>

        <label>Apellidos:
            <input type="text" name="apellidos" maxlength="100" required
                value="<?= htmlspecialchars($valorApellidos) ?>">
        </label>
        <br>

        <label>Fecha de nacimiento:
            <input type="date" name="fechaNacimiento" required
                value="<?= $valorFecha ?>">
        </label>
        <br>

        <label>¿Ha sido bueno?
            <select name="bueno">
                <option value="1">Sí</option>
                <option value="0" <?= ($valorBueno == 0) ? "selected" : "" ?>>No</option>
            </select>
        </label>
        <br>

        <?php if ($valorId == ""): ?>
            <button type="submit" name="insertar">Añadir</button>
        <?php else: ?>
            <button type="submit" name="modificar">Guardar cambios</button>
            <a href="ninos.php">Cancelar</a>
        <?php endif; ?>
    </form>
</body>

</html>
