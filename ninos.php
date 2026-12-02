<?php
require_once("clases/Ninos.php");

$objetoNinos = new Ninos();
$mensaje = "";
$ninoAEditar = null;

$valorNombre = "";
$valorApellidos = "";
$valorFecha = "";
$valorBueno = 1;
$valorId = "";

if (isset($_POST["insertar"])) {
    $nombre = $_POST["nombre"];
    $apellidos = $_POST["apellidos"];
    $fechaNacimiento = $_POST["fechaNacimiento"];
    $esBueno = $_POST["bueno"];

    if ($objetoNinos->insertarNino($nombre, $apellidos, $fechaNacimiento, $esBueno)) {
        $mensaje = "Niño añadido correctamente";
    } else {
        $mensaje = "No se ha podido añadir el niño";
    }
}
if (isset($_POST["borrar"])) {
    if ($objetoNinos->borrarNino($_POST["idNino"])) {
        $mensaje = "Niño borrado correctamente";
    } else {
        $mensaje = "No se ha podido borrar el niño";
    }
}
if (isset($_POST["editar"])) {
    $ninoAEditar = $objetoNinos->obtenerNino($_POST["idNino"]);

    $valorNombre = $ninoAEditar['nombreNino'];
    $valorApellidos = $ninoAEditar['apellidosNino'];
    $valorFecha = $ninoAEditar['fechaNacimientoNino'];
    $valorBueno = $ninoAEditar['esBuenoNino'];
    $valorId = $ninoAEditar['idNino'];
}
if (isset($_POST["modificar"])) {
    if ($objetoNinos->modificarNino(
        $_POST["idNino"],
        $_POST["nombre"],
        $_POST["apellidos"],
        $_POST["fechaNacimiento"],
        $_POST["bueno"]
    )) {
        $mensaje = "Niño modificado correctamente";
    } else {
        $mensaje = "No se ha podido modificar el niño";
    }
}

$lista = $objetoNinos->listarNinos();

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
    <p><?php echo $mensaje; ?></p>
    <?php
    echo "<table border='1'>";

    // Fila de cabecera
    echo "<tr>";
    echo "<th>Nombre</th>";
    echo "<th>Apellidos</th>";
    echo "<th>Fecha de nacimiento</th>";
    echo "<th>Bueno</th>";
    echo "<th>Acciones</th>";
    echo "</tr>";

    foreach ($lista as $nino) {
        echo "<tr>";
        echo "<td>" . $nino['nombreNino'] . "</td>";
        echo "<td>" . $nino['apellidosNino'] . "</td>";
        echo "<td>" . $objetoNinos->formatearFecha($nino['fechaNacimientoNino']) . "</td>";
        echo "<td>" . $objetoNinos->formatearEsBueno($nino['esBuenoNino']) . "</td>";
        echo "<td>";
        echo "<form action='ninos.php' method='post'>";
        echo "<input type='hidden' name='idNino' value='" . $nino['idNino'] . "'>";
        echo "<button type='submit' name='borrar'>Borrar</button>";
        echo "<button type='submit' name='editar'>Modificar</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }

    echo "</table>";
    ?>

    <h2><?php echo ($valorId == "") ? "Añadir niño" : "Modificar niño"; ?></h2>
    <form action="ninos.php" method="post">
        <input type="hidden" name="idNino" value="<?php echo $valorId; ?>">
        <label>Nombre:
            <input type="text" name="nombre" maxlength="45" required
                value="<?php echo $valorNombre; ?>">
        </label><br>

        <label>Apellidos:
            <input type="text" name="apellidos" maxlength="100" required
                value="<?php echo $valorApellidos; ?>">
        </label><br>

        <label>Fecha de nacimiento:
            <input type="date" name="fechaNacimiento" required
                value="<?php echo $valorFecha; ?>">
        </label><br>

        <label>¿Ha sido bueno?
            <select name="bueno">
                <option value="1">Sí</option>
                <option value="0" <?php if ($valorBueno == 0) echo "selected"; ?>>No</option>
            </select>
        </label><br>

        <?php if ($valorId == "") { ?>
            <button type="submit" name="insertar">Añadir</button>
        <?php } else { ?>
            <button type="submit" name="modificar">Guardar cambios</button>
            <a href="ninos.php">Cancelar</a>
        <?php } ?>
    </form>

</body>

</html>
