<?php
require_once("clases/Ninos.php");
require_once("clases/Regalos.php");

$objetoNinos = new Ninos();
$objetoRegalos = new Regalos();

$regalosDelNino = [];
$ninoSeleccionado = null;

$mensaje = "";

if (isset($_POST["anadirRegalo"])) {
    if ($objetoNinos->pedirRegalo($_POST["idNino"], $_POST["idRegalo"])) {
        $mensaje = "Regalo añadido correctamente";
    } else {
        $mensaje = "No se ha podido añadir el regalo";
    }
}

if (isset($_POST["idNino"])) {
    $idNinoSeleccionado = $_POST["idNino"];
    $ninoSeleccionado = $objetoNinos->obtenerNino($idNinoSeleccionado);
    $regalosDelNino = $objetoRegalos->listarRegalosDeNino($idNinoSeleccionado);
}

$listaNinos = $objetoNinos->listarNinos();
$listaRegalos = $objetoRegalos->listarRegalos();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include("includes/menu.php"); ?>
    <h1>Búsqueda de regalos</h1>

    <p><?php echo $mensaje; ?></p>
    <form action="busqueda.php" method="post">
        <label>Niño:
            <select name="idNino">
                <?php
                foreach ($listaNinos as $nino) {
                    $seleccionado = ($nino['idNino'] == $idNinoSeleccionado) ? "selected" : "";
                    echo "<option value='" . $nino['idNino'] . "' " . $seleccionado . ">"
                        . $nino['nombreNino'] . " " . $nino['apellidosNino'] . "</option>";
                }
                ?>
            </select>
        </label>
        <button type="submit">Ver regalos</button>
    </form>
    <?php
    if ($ninoSeleccionado != null) {
        echo "<h2>Regalos de " . $ninoSeleccionado['nombreNino'] . " " . $ninoSeleccionado['apellidosNino'] . "</h2>";

        if (count($regalosDelNino) == 0) {
            echo "<p>Este niño todavía no ha pedido ningún regalo.</p>";
        } else {
            echo "<ul>";
            foreach ($regalosDelNino as $regalo) {
                echo "<li>" . $regalo['nombreRegalo'] . "</li>";
            }
            echo "</ul>";
        }
        $idsYaPedidos = [];
        foreach ($regalosDelNino as $regalo) {
            $idsYaPedidos[] = $regalo['idRegalo'];
        }
        echo "<form action='busqueda.php' method='post'>";
        echo "<input type='hidden' name='idNino' value='" . $idNinoSeleccionado . "'>";
        echo "<label>Añadir regalo: <select name='idRegalo'>";
        foreach ($listaRegalos as $regalo) {
            if (!in_array($regalo['idRegalo'], $idsYaPedidos)) {
                echo "<option value='" . $regalo['idRegalo'] . "'>" . $regalo['nombreRegalo'] . "</option>";
            }
        }
        echo "</select></label>";
        echo "<button type='submit' name='anadirRegalo'>Añadir</button>";
        echo "</form>";
    }
    ?>
</body>

</html>
