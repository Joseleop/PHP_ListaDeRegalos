<?php

require_once("Conexion.php");

class Ninos {
    private $conexion;

    public function __construct() {
        $objetoConexion = new Conexion();
        $this->conexion = $objetoConexion->abrirConexionBD();
    }

    public function listarNinos() {
        $sql = "SELECT idNino, nombreNino, apellidosNino, fechaNacimientoNino, esBuenoNino
                FROM ninos
                ORDER BY nombreNino";

        $resultado = $this->conexion->query($sql);

        $lista = [];

        while ($fila = $resultado->fetch_assoc()) {
            $lista[] = $fila;
        }
        return $lista;
    }

    public function insertarNino($nombre, $apellidos, $fechaNacimiento, $esBueno) {
        $sql = "INSERT INTO ninos (nombreNino, apellidosNino, fechaNacimientoNino, esBuenoNino) VALUES (?, ?, ?, ?)";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("sssi", $nombre, $apellidos, $fechaNacimiento, $esBueno);
        return $sentencia->execute();
    }

    public function borrarNino($id) {
        $sqlTablaPedidos = "DELETE FROM pedidos WHERE idNinoFK = ?";
        $sqlTablaNinos = "DELETE FROM ninos WHERE idNino = ?";

        $sentenciaTablaPedidos = $this->conexion->prepare($sqlTablaPedidos);
        $sentenciaTablaPedidos->bind_param("i", $id);
        $sentenciaTablaPedidos->execute();

        $sentenciaTablaNinos = $this->conexion->prepare($sqlTablaNinos);
        $sentenciaTablaNinos->bind_param("i", $id);
        return $sentenciaTablaNinos->execute();
    }

    public function obtenerNino($id) {
        $sql = "SELECT idNino, nombreNino, apellidosNino, fechaNacimientoNino, esBuenoNino
        FROM ninos WHERE idNino = ?";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("i", $id);
        $sentencia->execute();

        $resultado = $sentencia->get_result();
        return $resultado->fetch_assoc();
    }

    public function modificarNino($id, $nombre, $apellidos, $fechaNacimiento, $esBueno) {
        $sql = "UPDATE ninos
            SET nombreNino = ?, apellidosNino = ?, fechaNacimientoNino = ?, esBuenoNino = ?
            WHERE idNino = ?";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("sssii", $nombre, $apellidos, $fechaNacimiento, $esBueno, $id);
        return $sentencia->execute();
    }

    public function pedirRegalo($idNino, $idRegalo) {
        $sql = "INSERT INTO pedidos (idNinoFK, idRegaloFK) VALUES (?, ?)";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("ii", $idNino, $idRegalo);
        try {
            return $sentencia->execute();
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    public function formatearFecha($fecha) {
        // Convierte "aaaa-mm-dd" (formato de la BD) en "dd/mm/aaaa"
        return date("d/m/Y", strtotime($fecha));
    }

    public function formatearEsBueno($esBueno) {
        if ($esBueno == 1) {
            return "Sí";
        } else {
            return "No";
        }
    }
}
