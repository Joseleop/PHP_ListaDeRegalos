<?php

require_once("Conexion.php");

class Reyes {
    private $conexion;

    public function __construct() {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->abrirConexionBD();
    }

    public function listarReyes() {
        $sql = "SELECT idRey, nombreRey FROM reyes ORDER BY idRey";

        $resultado = $this->conexion->query($sql);

        $lista = [];

        while ($fila = $resultado->fetch_assoc()) {
            $lista[] = $fila;
        }
        return $lista;
    }

    public function listarEntregas($idRey) {
        $sql = "SELECT regalos.nombreRegalo, regalos.precioRegalo,
                   ninos.nombreNino, ninos.apellidosNino, ninos.esBuenoNino
            FROM pedidos
            INNER JOIN ninos   ON pedidos.idNinoFK   = ninos.idNino
            INNER JOIN regalos ON pedidos.idRegaloFK = regalos.idRegalo
            WHERE regalos.idReyFK = ?
            ORDER BY ninos.nombreNino, regalos.nombreRegalo";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("i", $idRey);
        $sentencia->execute();

        $resultado = $sentencia->get_result();

        $lista = [];
        while ($fila = $resultado->fetch_assoc()) {
            $lista[] = $fila;
        }
        return $lista;
    }
}
