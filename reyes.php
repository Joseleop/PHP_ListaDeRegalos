<?php
require_once("clases/Reyes.php");
require_once("clases/Formato.php");

$objetoReyes = new Reyes();
$objetoFormato = new Formato();

$listaReyes = $objetoReyes->listarReyes();

require("vistas/reyes.vista.php");
