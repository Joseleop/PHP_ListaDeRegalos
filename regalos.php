<?php

require_once("clases/Regalos.php");

require_once("clases/Reyes.php");

require_once("clases/Formato.php");

require_once("clases/Validacion.php");

$objetoRegalos = new Regalos();
$objetoReyes = new Reyes();
$objetoFormato = new Formato();
$objetoValidacion = new Validacion();

$mensaje = "";

$valorNombre = "";
$valorPrecio = "";
$valorIdRey = "";
$valorId = "";


if (isset($_POST["insertar"])) {
    $nombre = trim($_POST["nombre"]);
    $precio = $_POST["precio"];
    $idRey = $_POST["idRey"];

    $errorValidacion = $objetoValidacion->validarRegalo($nombre, $precio);
    if ($errorValidacion != "") {
        $mensaje = $errorValidacion;
    } else {
        $consultaCorrecta = $objetoRegalos->insertarRegalo($nombre, $precio, $idRey);
        $mensaje = $consultaCorrecta ? "Regalo añadido correctamente" : "No se ha podido añadir el regalo";
    }
}

if (isset($_POST["borrar"])) {
    $consultaCorrecta = $objetoRegalos->borrarRegalo($_POST["idRegalo"]);
    $mensaje = $consultaCorrecta ? "Regalo borrado correctamente" : "No se ha podido borrar el regalo";
}

if (isset($_POST["editar"])) {
    $regaloAEditar = $objetoRegalos->obtenerRegalo($_POST["idRegalo"]);

    $valorNombre = $regaloAEditar['nombreRegalo'];
    $valorPrecio = $regaloAEditar['precioRegalo'];
    $valorIdRey = $regaloAEditar['idReyFK'];
    $valorId = $regaloAEditar['idRegalo'];
}
if (isset($_POST["modificar"])) {
    $id = $_POST["idRegalo"];
    $nombre = trim($_POST["nombre"]);
    $precio = $_POST["precio"];
    $idRey = $_POST["idRey"];

    $errorValidacion = $objetoValidacion->validarRegalo($nombre, $precio);
    if ($errorValidacion != "") {
        $mensaje = $errorValidacion;
    } else {
        $consultaCorrecta = $objetoRegalos->modificarRegalo($id, $nombre, $precio, $idRey);
        $mensaje = $consultaCorrecta ? "Regalo modificado correctamente" : "No se ha podido modificar el regalo";
    }
}

$listaRegalos = $objetoRegalos->listarRegalos();
$listaReyes = $objetoReyes->listarReyes();

require("vistas/regalos.vista.php");
