<?php
require_once("clases/Ninos.php");
require_once("clases/Regalos.php");

$objetoNinos = new Ninos();
$objetoRegalos = new Regalos();

$regalosDelNino = [];
$ninoSeleccionado = null;
$idNinoSeleccionado = "";
$regalosDisponibles = [];

$mensaje = "";

if (isset($_POST["anadirRegalo"])) {
    $consultaCorrecta = $objetoNinos->pedirRegalo($_POST["idNino"], $_POST["idRegalo"]);
    $mensaje = $consultaCorrecta ? "Regalo añadido correctamente" : "No se ha podido añadir el regalo";
}

if (isset($_POST["idNino"])) {
    $idNinoSeleccionado = $_POST["idNino"];
    $ninoSeleccionado = $objetoNinos->obtenerNino($idNinoSeleccionado);
    $regalosDelNino = $objetoRegalos->listarRegalosDeNino($idNinoSeleccionado);
    $regalosDisponibles = $objetoRegalos->listarRegalosNoPedidos($idNinoSeleccionado);
}

$listaNinos = $objetoNinos->listarNinos();

require("vistas/busqueda.vista.php");
