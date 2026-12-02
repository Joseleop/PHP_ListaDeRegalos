<?php

require_once("clases/Regalos.php");

require_once("clases/Reyes.php");

$objetoRegalos = new Regalos();
$objetoReyes = new Reyes();

$mensaje = "";

$regaloAEditar = null;

$valorNombre = "";
$valorPrecio = "";
$valorIdRey = "";
$valorId = "";


if (isset($_POST["insertar"])) {
    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"];
    $idRey = $_POST["idRey"];

    if ($objetoRegalos->insertarRegalo($nombre, $precio, $idRey)) {
        $mensaje = "Regalo añadido correctamente";
    } else {
        $mensaje = "No se ha podido añadir el regalo";
    }
}

if (isset($_POST["borrar"])) {
    if ($objetoRegalos->borrarRegalo($_POST["idRegalo"])) {
        $mensaje = "Regalo borrado correctamente";
    } else {
        $mensaje = "No se ha podido borrar el regalo";
    }
}

if (isset($_POST["editar"])) {
    $regaloAEditar = $objetoRegalos->obtenerRegalo($_POST["idRegalo"]);

    $valorNombre = $regaloAEditar['nombreRegalo'];
    $valorPrecio = $regaloAEditar['precioRegalo'];
    $valorIdRey = $regaloAEditar['idReyFK'];
    $valorId = $regaloAEditar['idRegalo'];
}
if (isset($_POST["modificar"])) {
    if ($objetoRegalos->modificarRegalo($_POST["idRegalo"], $_POST["nombre"], $_POST["precio"], $_POST["idRey"])) {
        $mensaje = "Regalo modificado correctamente";
    } else {
        $mensaje = "No se ha podido modificar el regalo";
    }
}

$listaRegalos = $objetoRegalos->listarRegalos();
$listaReyes = $objetoReyes->listarReyes();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regalos</title>
</head>

<body>
    <?php include("includes/menu.php"); ?>
    <h1>Regalos</h1>
    <p><?php echo $mensaje; ?></p>
    <?php
    echo "<table border='1'>";

    // Fila de cabecera
    echo "<tr>";
    echo "<th>Regalo</th>";
    echo "<th>Precio</th>";
    echo "<th>Rey Mago</th>";
    echo "<th>Acciones</th>";
    echo "</tr>";

    foreach ($listaRegalos as $regalo) {
        echo "<tr>";
        echo "<td>" . $regalo['nombreRegalo'] . "</td>";
        echo "<td>" . $objetoRegalos->formatearPrecio($regalo['precioRegalo']) . "</td>";
        echo "<td>" . $regalo['nombreRey'] . "</td>";
        echo "<td>";
        echo "<form action='regalos.php' method='post'>";
        echo "<input type='hidden' name='idRegalo' value='" . $regalo['idRegalo'] . "'>";
        echo "<button type='submit' name='borrar'>Borrar</button>";
        echo "<button type='submit' name='editar'>Modificar</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
    }

    echo "</table>";

    ?>
    <h2><?php echo ($valorId == "") ? "Añadir regalo" : "Modificar regalo"; ?></h2>
<form action="regalos.php" method="post">
    <input type="hidden" name="idRegalo" value="<?php echo $valorId; ?>">

    <label>Nombre:
        <input type="text" name="nombre" maxlength="100" required
               value="<?php echo $valorNombre; ?>">
    </label><br>

    <label>Precio (€):
        <input type="number" name="precio" min="0" max="9999.99" step="0.01" required
               value="<?php echo $valorPrecio; ?>">
    </label><br>

    <label>Rey Mago:
        <select name="idRey">
            <?php
            foreach ($listaReyes as $rey) {
                // Si este rey es el del regalo que se edita, se marca como seleccionado
                $seleccionado = ($rey['idRey'] == $valorIdRey) ? "selected" : "";
                echo "<option value='" . $rey['idRey'] . "' " . $seleccionado . ">" . $rey['nombreRey'] . "</option>";
            }
            ?>
        </select>
    </label><br>

    <?php if ($valorId == "") { ?>
        <button type="submit" name="insertar">Añadir</button>
    <?php } else { ?>
        <button type="submit" name="modificar">Guardar cambios</button>
        <a href="regalos.php">Cancelar</a>
    <?php } ?>
</form>
</body>

</html>
