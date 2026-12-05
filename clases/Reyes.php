<?php

require_once("BaseDeDatos.php");

class Reyes extends BaseDeDatos {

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

    public function decidirRegaloAEntregar($entrega) {
        if($entrega['esBuenoNino'] == 1){
            return $entrega['nombreRegalo'];
        }
        else {
            return 'Carbón';
        }
    }

    public function calcularTotalGastado($entregasDelRey){
        $total = 0;
        foreach($entregasDelRey as $entrega){
            if($entrega['esBuenoNino'] == 1){
                $total += $entrega['precioRegalo'];
            }
        }
        return $total;
    }
}
