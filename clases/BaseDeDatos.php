<?php
require_once("Conexion.php");

class BaseDeDatos {
    protected $conexion;

    public function __construct() {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->abrirConexionBD();
    }
}
