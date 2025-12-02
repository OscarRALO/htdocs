<?php
include_once("conexion.php");

class proforma extends conexion {

    public function guardarProforma($idCliente, $total, $listaDetalles) {
        $link = $this->conectarBD();

        // Iniciar transacción para garantizar integridad
        $link->begin_transaction();

        try {
            // 1. Guardar Cabecera
            $fecha = date('Y-m-d');
            $stmt = $link->prepare("INSERT INTO proformas (idCliente, fecha, total) VALUES (?, ?, ?)");
            $stmt->bind_param("isd", $idCliente, $fecha, $total);

            if (!$stmt->execute()) {
                throw new Exception("Error al guardar proforma");
            }

            $idProforma = $link->insert_id;
            $stmt->close();

            // 2. Guardar Detalles
            $stmtDet = $link->prepare("INSERT INTO detalles_proforma (idProforma, idProducto, cantidad, precioUnitario, subtotal) VALUES (?, ?, ?, ?, ?)");

            foreach($listaDetalles as $det) {
                $idProd = $det['idProducto'];
                $cant = $det['cantidad'];
                $pu = $det['precio'];
                $sub = $det['subtotal'];

                $stmtDet->bind_param("iiidd", $idProforma, $idProd, $cant, $pu, $sub);

                if (!$stmtDet->execute()) {
                    throw new Exception("Error al guardar detalle");
                }
            }

            $stmtDet->close();

            // Confirmar transacción
            $link->commit();
            $this->desConectarBD($link);

            return $idProforma;

        } catch (Exception $e) {
            // Revertir cambios si hay error
            $link->rollback();
            $this->desConectarBD($link);
            return 0;
        }
    }
/*
    public function obtenerProformasPorDNI($dni) {
        $link = $this->conectarBD();

        $stmt = $link->prepare("
            SELECT
                p.idProforma AS NUMERO,
                c.nombres AS CLIENTE_NOMBRE,
                SUM(dp.cantidad) AS CANTIDAD,
                p.total AS IMPORTE,
                p.estado AS ESTADO,
                'Proforma' AS TIPO
            FROM proformas p
            INNER JOIN clientes c ON p.idCliente = c.idCliente
            INNER JOIN detalles_proforma dp ON p.idProforma = dp.idProforma
            WHERE c.dni = ? AND p.estado = 'P'
            GROUP BY NUMERO, CLIENTE_NOMBRE, IMPORTE, ESTADO
        ");

        $stmt->bind_param("s", $dni);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $lista = [];
        while ($fila = $resultado->fetch_assoc()) {
            $lista[] = $fila;
        }

        $stmt->close();
        $this->desConectarBD($link);
        return $lista;
    }
*/
    public function obtenerDetalleProforma($numero) {
        $link = $this->conectarBD();

        $stmt = $link->prepare("
            SELECT 
                p.idProforma AS numero,
                c.nombres AS cliente,
                c.dni,
                p.fecha,
                p.total,
                p.estado,
                d.cantidad,
                d.precioUnitario,
                d.subtotal,
                pr.nombre AS producto
            FROM proformas p
            INNER JOIN clientes c ON p.idCliente = c.idCliente
            INNER JOIN detalles_proforma d ON p.idProforma = d.idProforma
            INNER JOIN productos pr ON d.idProducto = pr.idProducto
            WHERE p.idProforma = ?
        ");

        $stmt->bind_param("i", $numero);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $lista = [];
        while ($fila = $resultado->fetch_assoc()) {
            $lista[] = $fila;
        }

        $stmt->close();
        $this->desConectarBD($link);
        return $lista;
    }


    public function obtenerProformasPorDNI($dni) {
        $link = $this->conectarBD();

        // Sanitizar DNI
        $dni = $link->real_escape_string($dni);

        $sql = "SELECT 
                        pf.idProforma AS id_documento,
                        CONCAT('PROF-', LPAD(pf.idProforma, 6, '0')) AS NUMERO,
                        cl.nombres AS CLIENTE_NOMBRE,
                        COUNT(dp.idDetalle) AS CANTIDAD,
                        pf.total AS IMPORTE,
                        pf.estado,
                        'Proforma' AS TIPO
                    FROM proformas pf
                    INNER JOIN clientes cl ON pf.idCliente = cl.idCliente
                    LEFT JOIN detalles_proforma dp ON pf.idProforma = dp.idProforma
                    WHERE cl.dni = '$dni' 
                    AND pf.estado = 'EMITIDA'
                    GROUP BY pf.idProforma, CLIENTE_NOMBRE, pf.total, pf.estado";

        $result = $link->query($sql);
        $lista = [];

        if ($result && $result->num_rows > 0) {
            while ($fila = $result->fetch_assoc()) {
                $lista[] = $fila;
            }
        }

        $this->desConectarBD($link);
        return $lista; // Devuelve una lista o un array vacío si no hay resultados
    }

    /**
     * Obtiene el detalle completo de una proforma por su número
     */

    public function obtenerDetalleCompletoPorNumero($numero_proforma) {
        $link = $this->conectarBD();

        // 1. Extraer el ID de la proforma del formato PROF-000001
        $id_proforma = intval(str_replace('PROF-', '', $numero_proforma));

        // 2. Sanitizar el ID
        $id_proforma_sql = (int)$id_proforma;

        // -- Obtener cabecera
        $sqlCabecera = "SELECT 
                            pf.idProforma AS id_documento,
                            CONCAT('PROF-', LPAD(pf.idProforma, 6, '0')) AS numero,
                            cl.idCliente AS id_cliente,
                            cl.nombres AS cliente_nombre,
                            cl.dni AS cliente_dni,
                            pf.fecha AS fecha_emision,
                            pf.total 
                        FROM proformas pf
                        INNER JOIN clientes cl ON pf.idCliente = cl.idCliente
                        WHERE pf.idProforma = $id_proforma_sql";

        $resultCabecera = $link->query($sqlCabecera);

        if (!$resultCabecera || $resultCabecera->num_rows == 0) {
            $this->desConectarBD($link);
            return NULL;
        }

        $cabecera = $resultCabecera->fetch_assoc();

        // -- Obtener detalle
        $sqlDetalle = "SELECT 
                            p.idProducto AS codigo_producto,
                            p.nombre AS nombre_producto,
                            dp.cantidad,
                            dp.precioUnitario,
                            (dp.precioUnitario * dp.cantidad) AS subtotal_linea -- Se usa solo la multiplicación
                        FROM detalles_proforma dp
                        INNER JOIN productos p ON dp.idProducto = p.idProducto
                        WHERE dp.idProforma = $id_proforma_sql";

        $resultDetalle = $link->query($sqlDetalle);
        $detalle = [];

        // Calcular totales mientras se itera
        $subtotal_calculado = 0;

        if ($resultDetalle && $resultDetalle->num_rows > 0) {
            while ($fila = $resultDetalle->fetch_assoc()) {
                $detalle[] = $fila;

                // Conversión explícita a float para cálculos
                $precioUnitario = floatval($fila['precioUnitario']);
                $cantidad = intval($fila['cantidad']);

                // Recalculamos para los totales (solo subtotal)
                $subtotal_calculado += ($precioUnitario * $cantidad);
            }
        }

        // Finalizar cálculos de totales
        // Aquí el total es igual al subtotal, ya que se eliminó el IGV y los descuentos
        $total = $subtotal_calculado;

        $this->desConectarBD($link);

        $totales = [
            'subtotal' => $subtotal_calculado, // Este es el total sin IGV/Descuentos
            'descuento_total' => 0.00,        // Fijo en 0
            'igv' => 0.00,                    // Fijo en 0 (eliminado)
            'adelanto' => 0.00,
            'resta_pendiente' => $total,
            'total_a_pagar' => $total
        ];

        return [
            'cabecera' => [
                'id_documento' => $cabecera['id_documento'],
                'numero' => $cabecera['numero'],
                'cliente_nombre' => $cabecera['cliente_nombre'],
                'cliente_dni' => $cabecera['cliente_dni'],
                'fecha_emision' => $cabecera['fecha_emision']
            ],
            'detalle' => $detalle,
            'totales' => $totales
        ];
    }

    /**
     * Actualiza el estado de una proforma
     */
    public function actualizarEstado($id_proforma, $nuevo_estado) {
        $link = $this->conectarBD();

        $id_proforma_sql = (int)$id_proforma;
        $nuevo_estado_sql = $link->real_escape_string($nuevo_estado);

        $sql = "UPDATE proformas 
                    SET estado = '$nuevo_estado_sql' 
                    WHERE idProforma = $id_proforma_sql";

        $result = $link->query($sql);

        $this->desConectarBD($link);
        return $result;
    }
}

?>

