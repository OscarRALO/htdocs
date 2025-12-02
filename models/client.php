<?php
include_once("conexion.php");

class client extends conexion {

    public function verificar($dni) {
        $link = $this->conectarBD();
        $dni = $link->real_escape_string($dni);

        $sql = "SELECT * FROM clientes WHERE dni = '$dni' AND estado = 1";
        $cliente = $link->query($sql);

        $respuesta = null;
        if ($cliente && $cliente->num_rows == 1) {
            $respuesta = $cliente->fetch_assoc();
        }

        $this->desConectarBD($link);
        return $respuesta;
    }

    public function obtenerPorId($id) {
        $link = $this->conectarBD();
        $id = intval($id);

        if ($id <= 0) {
            $this->desConectarBD($link);
            return null;
        }

        $sql = "SELECT * FROM clientes WHERE idCliente = $id AND estado = 1 LIMIT 1";
        $resultado = $link->query($sql);

        $respuesta = null;
        if ($resultado && $resultado->num_rows == 1) {
            $respuesta = $resultado->fetch_assoc();
        }

        $this->desConectarBD($link);
        return $respuesta;
    }

    public function crearCliente($dni, $nombres, $direccion, $telefono) {
        $link = $this->conectarBD();

        $dni = $link->real_escape_string($dni);
        $nombres = $link->real_escape_string($nombres);
        $direccion = $link->real_escape_string($direccion);
        $telefono = $link->real_escape_string($telefono);

        $sql = "INSERT INTO clientes (dni, nombres, direccion, telefono, estado) 
                VALUES ('$dni', '$nombres', '$direccion', '$telefono', 1)";

        $resultado = $link->query($sql);

        $this->desConectarBD($link);
        return $resultado;
    }

    public function editarCliente($idCliente, $nombres, $direccion, $telefono) {
        $link = $this->conectarBD();

        $idCliente = intval($idCliente);
        $nombres = $link->real_escape_string($nombres);
        $direccion = $link->real_escape_string($direccion);
        $telefono = $link->real_escape_string($telefono);

        $sql = "UPDATE clientes 
                SET nombres = '$nombres', 
                    direccion = '$direccion', 
                    telefono = '$telefono'
                WHERE idCliente = $idCliente 
                  AND estado = 1";

        $resultado = $link->query($sql);

        $this->desConectarBD($link);
        return $resultado;
    }

    public function listarClientes() {
        $link = $this->conectarBD();

        $sql = "SELECT * FROM clientes WHERE estado = 1 ORDER BY nombres ASC";
        $resultado = $link->query($sql);

        $respuesta = [];
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $respuesta[] = $fila;
            }
        }

        $this->desConectarBD($link);
        return $respuesta;
    }
}
?>