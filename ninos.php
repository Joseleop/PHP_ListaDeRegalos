<?php
require_once("clases/Ninos.php");
require_once("clases/Formato.php");
require_once("clases/Validacion.php");

$objetoNinos = new Ninos();
$objetoFormato = new Formato();
$objetoValidacion = new Validacion();

$mensaje = "";

$valorNombre = "";
$valorApellidos = "";
$valorFecha = "";
$valorBueno = 1;
$valorId = "";

// Fecha máxima para el calendario del formulario (hoy)
$fechaMaxima = $objetoValidacion->fechaMaximaNacimiento();

if (isset($_POST["insertar"])) {
    $nombre = trim($_POST["nombre"]);
    $apellidos = trim($_POST["apellidos"]);
    $fechaNacimiento = $_POST["fechaNacimiento"];
    $esBueno = $_POST["bueno"];

    $errorValidacion = $objetoValidacion->validarNino($nombre, $apellidos, $fechaNacimiento);
    if ($errorValidacion != "") {
        $mensaje = $errorValidacion;
    } else {
        $consultaCorrecta = $objetoNinos->insertarNino($nombre, $apellidos, $fechaNacimiento, $esBueno);
        $mensaje = $consultaCorrecta ? "Niño agregado correctamente" : "No se ha podido agregar el niño";
    }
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
    $nombre = trim($_POST["nombre"]);
    $apellidos = trim($_POST["apellidos"]);
    $fechaNacimiento = $_POST["fechaNacimiento"];
    $esBueno = $_POST["bueno"];

    $errorValidacion = $objetoValidacion->validarNino($nombre, $apellidos, $fechaNacimiento);
    if ($errorValidacion != "") {
        $mensaje = $errorValidacion;
    } else {
        $consultaCorrecta = $objetoNinos->modificarNino($id, $nombre, $apellidos, $fechaNacimiento, $esBueno);
        $mensaje = $consultaCorrecta ? "Niño modificado correctamente" : "No se ha podido modificar el niño";
    }
}

$listaNinos = $objetoNinos->listarNinos();

require("vistas/ninos.vista.php");
