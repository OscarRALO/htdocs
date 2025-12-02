<?php
include_once("conexion.php");

class RecetaOp extends conexion {

    public function buscarReceta($idCliente) {
        $link = $this->conectarBD();
        $idCliente = intval($idCliente);

        $sql = "SELECT * FROM recetas WHERE idCliente = $idCliente ORDER BY fechaReceta DESC LIMIT 1";
        $res = $link->query($sql);

        $receta = null;
        if($res && $res->num_rows > 0){
            $receta = $res->fetch_assoc();
        }

        $this->desConectarBD($link);
        return $receta;
    }

    public function crearReceta($idCliente, $esfera_od, $cilindro_od, $eje_od,
                                $esfera_oi, $cilindro_oi, $eje_oi) {
        $link = $this->conectarBD();

        $idCliente = intval($idCliente);
        $esfera_od = $link->real_escape_string($esfera_od);
        $cilindro_od = $link->real_escape_string($cilindro_od);
        $eje_od = $link->real_escape_string($eje_od);
        $esfera_oi = $link->real_escape_string($esfera_oi);
        $cilindro_oi = $link->real_escape_string($cilindro_oi);
        $eje_oi = $link->real_escape_string($eje_oi);

        $fechaActual = date('Y-m-d');

        $sql = "INSERT INTO recetas (idCliente, esfera_od, cilindro_od, eje_od, 
                                     esfera_oi, cilindro_oi, eje_oi, fechaReceta) 
                VALUES ($idCliente, 
                        " . ($esfera_od ? "'$esfera_od'" : "NULL") . ", 
                        " . ($cilindro_od ? "'$cilindro_od'" : "NULL") . ", 
                        " . ($eje_od ? "'$eje_od'" : "NULL") . ", 
                        " . ($esfera_oi ? "'$esfera_oi'" : "NULL") . ", 
                        " . ($cilindro_oi ? "'$cilindro_oi'" : "NULL") . ", 
                        " . ($eje_oi ? "'$eje_oi'" : "NULL") . ", 
                        '$fechaActual')";

        $resultado = $link->query($sql);

        $this->desConectarBD($link);
        return $resultado;
    }

    public function listarRecetasPorCliente($idCliente) {
        $link = $this->conectarBD();
        $idCliente = intval($idCliente);

        $sql = "SELECT * FROM recetas 
                WHERE idCliente = $idCliente 
                ORDER BY fechaReceta DESC";

        $resultado = $link->query($sql);

        $lista = [];
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $lista[] = $fila;
            }
        }

        $this->desConectarBD($link);
        return $lista;
    }

    public function obtenerPorId($idReceta) {
        $link = $this->conectarBD();
        $idReceta = intval($idReceta);

        $sql = "SELECT r.*, c.nombres AS nombreCliente, c.dni
                FROM recetas r
                INNER JOIN clientes c ON r.idCliente = c.idCliente
                WHERE r.idReceta = $idReceta
                LIMIT 1";

        $resultado = $link->query($sql);

        $receta = null;
        if ($resultado && $resultado->num_rows == 1) {
            $receta = $resultado->fetch_assoc();
        }

        $this->desConectarBD($link);
        return $receta;
    }

    public function actualizarReceta($idReceta, $esfera_od, $cilindro_od, $eje_od,
                                     $esfera_oi, $cilindro_oi, $eje_oi) {
        $link = $this->conectarBD();

        $idReceta = intval($idReceta);
        $esfera_od = $link->real_escape_string($esfera_od);
        $cilindro_od = $link->real_escape_string($cilindro_od);
        $eje_od = $link->real_escape_string($eje_od);
        $esfera_oi = $link->real_escape_string($esfera_oi);
        $cilindro_oi = $link->real_escape_string($cilindro_oi);
        $eje_oi = $link->real_escape_string($eje_oi);

        $sql = "UPDATE recetas SET 
                esfera_od = " . ($esfera_od ? "'$esfera_od'" : "NULL") . ", 
                cilindro_od = " . ($cilindro_od ? "'$cilindro_od'" : "NULL") . ", 
                eje_od = " . ($eje_od ? "'$eje_od'" : "NULL") . ", 
                esfera_oi = " . ($esfera_oi ? "'$esfera_oi'" : "NULL") . ", 
                cilindro_oi = " . ($cilindro_oi ? "'$cilindro_oi'" : "NULL") . ", 
                eje_oi = " . ($eje_oi ? "'$eje_oi'" : "NULL") . " 
                WHERE idReceta = $idReceta";

        $resultado = $link->query($sql);

        $this->desConectarBD($link);
        return $resultado;
    }

    public function eliminarReceta($idReceta) {
        $link = $this->conectarBD();
        $idReceta = intval($idReceta);

        $sql = "DELETE FROM recetas WHERE idReceta = $idReceta";
        $resultado = $link->query($sql);

        $this->desConectarBD($link);
        return $resultado;
    }
}
?>