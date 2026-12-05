<?php

/**
 * Reglas de validación de los formularios (se comprueban en el servidor).
 * El navegador ya valida con required, maxlength, pattern, min, max...,
 * pero eso se puede saltar, así que aquí se repite lo importante.
 */
class Validacion {

    // ===== Reglas sueltas =====

    // El texto no está vacío ni es solo espacios
    public function textoNoVacio($texto) {
        return trim($texto) != "";
    }

    // El texto no contiene ningún dígito (0-9)
    public function sinDigitos($texto) {
        return !preg_match('/[0-9]/', $texto);
    }

    // Fecha máxima permitida para un nacimiento: hoy (formato aaaa-mm-dd)
    // Se usa también en la vista, en el atributo max del calendario
    public function fechaMaximaNacimiento() {
        return date("Y-m-d");
    }

    // La fecha tiene formato aaaa-mm-dd, existe en el calendario y no es futura
    public function fechaValidaNoFutura($fecha) {
        if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $fecha)) {
            return false;
        }

        $partes = explode("-", $fecha);   // [año, mes, día]
        if (!checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0])) {
            return false;
        }

        // Comparar como texto funciona porque el formato es aaaa-mm-dd
        return $fecha <= $this->fechaMaximaNacimiento();
    }

    // El precio es un número entre 0 y 9999,99 (lo máximo que cabe en DECIMAL(6,2))
    public function precioValido($precio) {
        return is_numeric($precio) && $precio >= 0 && $precio <= 9999.99;
    }

    // ===== Validación de cada formulario =====
    // Devuelven el texto del primer error encontrado, o "" si todo está bien

    public function validarNino($nombre, $apellidos, $fechaNacimiento) {
        if (!$this->textoNoVacio($nombre) || !$this->textoNoVacio($apellidos)) {
            return "El nombre y los apellidos no pueden estar vacíos";
        }
        if (!$this->sinDigitos($nombre) || !$this->sinDigitos($apellidos)) {
            return "El nombre y los apellidos no pueden contener números";
        }
        if (!$this->fechaValidaNoFutura($fechaNacimiento)) {
            return "La fecha de nacimiento no es válida o es futura";
        }
        return "";
    }

    public function validarRegalo($nombre, $precio) {
        if (!$this->textoNoVacio($nombre)) {
            return "El nombre del regalo no puede estar vacío";
        }
        if (!$this->precioValido($precio)) {
            return "El precio debe ser un número entre 0 y 9.999,99 €";
        }
        return "";
    }
}
