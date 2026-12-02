<?php

class Conexion {
    private $servidor = "localhost";
    private $usuario = "studium";
    private $clave = "studium__";
    private $base_de_datos = "studium_php";


    public function abrirConexionBD() {
        $conexion = new mysqli($this->servidor, $this->usuario, $this->clave, $this->base_de_datos);

        if (mysqli_connect_error()) {
            die('Error de conexión (' . mysqli_connect_errno() . ') ' . mysqli_connect_error());
        } else {
            $conexion->set_charset("utf8mb4");
            return $conexion;
        }
    }
}
