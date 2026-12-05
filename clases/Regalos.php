<?php

require_once("BaseDeDatos.php");

class Regalos extends BaseDeDatos {

    public function listarRegalos() {
        $sql = "SELECT regalos.idRegalo, regalos.nombreRegalo, regalos.precioRegalo, regalos.idReyFK, reyes.nombreRey
            FROM regalos
            INNER JOIN reyes ON regalos.idReyFK = reyes.idRey
            ORDER BY regalos.nombreRegalo";

        $resultado = $this->conexion->query($sql);

        $regalosDelNino = [];

        while ($fila = $resultado->fetch_assoc()) {
            $regalosDelNino[] = $fila;
        }
        return $regalosDelNino;
    }

    public function insertarRegalo($nombre, $precio, $idRey) {
        $sql = "INSERT INTO regalos (nombreRegalo, precioRegalo, idReyFK) VALUES (?, ?, ?)";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("sdi", $nombre, $precio, $idRey);
        return $sentencia->execute();
    }

    public function borrarRegalo($id) {
        $sqlTablaPedidos = "DELETE FROM pedidos WHERE idRegaloFK = ?";
        $sqlTablaRegalos = "DELETE FROM regalos WHERE idRegalo = ?";

        $sentenciaTablaPedidos = $this->conexion->prepare($sqlTablaPedidos);
        $sentenciaTablaPedidos->bind_param("i", $id);
        $sentenciaTablaPedidos->execute();

        $sentenciaTablaRegalos = $this->conexion->prepare($sqlTablaRegalos);
        $sentenciaTablaRegalos->bind_param("i", $id);
        return $sentenciaTablaRegalos->execute();
    }

    public function obtenerRegalo($id) {
        $sql = "SELECT idRegalo, nombreRegalo, precioRegalo, idReyFK FROM regalos WHERE idRegalo = ?";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("i", $id);
        $sentencia->execute();

        $resultado = $sentencia->get_result();
        return $resultado->fetch_assoc();
    }
    public function modificarRegalo($id, $nombre, $precio, $idRey) {
        $sql = "UPDATE regalos SET nombreRegalo = ?, precioRegalo = ?, idReyFK = ? WHERE idRegalo = ?";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("sdii", $nombre, $precio, $idRey, $id);
        return $sentencia->execute();
    }

    public function listarRegalosDeNino($idNino) {
        $sql = "SELECT regalos.idRegalo, regalos.nombreRegalo
            FROM pedidos
            INNER JOIN regalos ON pedidos.idRegaloFK = regalos.idRegalo
            WHERE pedidos.idNinoFK = ?
            ORDER BY regalos.nombreRegalo";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("i", $idNino);
        $sentencia->execute();

        $resultado = $sentencia->get_result();

        $listaRegalos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $listaRegalos[] = $fila;
        }
        return $listaRegalos;
    }

    public function listarRegalosNoPedidos($idNino) {
        $sql = "SELECT idRegalo, nombreRegalo
            FROM regalos
            WHERE idRegalo NOT IN (SELECT idRegaloFK FROM pedidos WHERE idNinoFK = ?)
            ORDER BY nombreRegalo";

        $sentencia = $this->conexion->prepare($sql);
        $sentencia->bind_param("i", $idNino);
        $sentencia->execute();

        $resultado = $sentencia->get_result();

        $regalosNoPedidos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $regalosNoPedidos[] = $fila;
        }
        return $regalosNoPedidos;
    }
}
