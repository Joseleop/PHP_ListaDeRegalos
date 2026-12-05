<?php


class Formato {

    // Convierte "aaaa-mm-dd" (formato de la BD) en "dd/mm/aaaa"
    public function formatearFecha($fecha) {
        return date("d/m/Y", strtotime($fecha));
    }

    public function formatearEsBueno($esBueno) {
        if ($esBueno == 1) {
            return "Sí";
        } else {
            return "No";
        }
    }

    public function formatearPrecio($precio) {
        return number_format($precio, 2, ',', '.') . " €";
    }
}
