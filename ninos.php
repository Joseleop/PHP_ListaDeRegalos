<?php
require_once("clases/Ninos.php");
require_once("clases/Formato.php");

$objetoNinos = new Ninos();
$objetoFormato = new Formato();

$mensaje = "";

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

    $consultaCorrecta = $objetoNinos->insertarNino($nombre, $apellidos, $fechaNacimiento, $esBueno);
    $mensaje = $consultaCorrecta ? "Niño agregado correctamente" : "No se ha podido agregar el niño";
}

if (isset($_POST["borrar"])) {
    $consultaCorrecta = $objetoNinos->borrarNino($_POST["idNino"]);
    $mensaje = $consultaCorrecta ? "Niño borrado correctamente" : "No se ha podido borrar el niño";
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
    $id = $_POST["idNino"];
    $nombre = $_POST["nombre"];
    $apellidos = $_POST["apellidos"];
    $fechaNacimiento = $_POST["fechaNacimiento"];
    $esBueno = $_POST["bueno"];

    $consultaCorrecta = $objetoNinos->modificarNino($id, $nombre, $apellidos, $fechaNacimiento, $esBueno);
    $mensaje = $consultaCorrecta ? "Niño modificado correctamente" : "No se ha podido modificar el niño";
}

$listaNinos = $objetoNinos->listarNinos();

require("vistas/ninos.vista.php");
