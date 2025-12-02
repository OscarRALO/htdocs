<?php
include_once("conexion.php");

class comprobante extends conexion {

    // El constructor ya no es necesario si extiendes la clase conexion y usas conectarBD()

    /**
     * Registra un nuevo pago en la tabla 'pago'
     */
    public function registrarPago($id_metodo_pago, $monto_total) {
        $link = $this->conectarBD();

        // Sanitizar y preparar los datos
        $id_metodo_pago = (int)$id_metodo_pago;
        $monto_total = $link->real_escape_string($monto_total);

        $sql = "INSERT INTO pago (id_metodo_pago, monto_total, fecha_pago) 
                VALUES ($id_metodo_pago, '$monto_total', NOW())";

        $result = $link->query($sql);

        $id_insertado = $result ? $link->insert_id : NULL;

        $this->desConectarBD($link);
        return $id_insertado;
    }

    /**
     * Genera un número de comprobante automático en formato B001-0000100 o F001-0000100
     */
    public function generarNumeroComprobante($id_tipo_comprobante) {
        $link = $this->conectarBD();

        // Determinar prefijo según tipo (1=Boleta, 2=Factura)
        $prefijo = ($id_tipo_comprobante == 1) ? 'B' : 'F';

        // Obtener el último número de comprobante del mismo tipo
        $sql = "SELECT numero_comprobante 
                FROM comprobantes 
                WHERE numero_comprobante LIKE '{$prefijo}%' 
                ORDER BY id_comprobante DESC 
                LIMIT 1";

        $result = $link->query($sql);
        $numero_secuencial = 1;

        if ($result && $result->num_rows > 0) {
            $resultado = $result->fetch_assoc();
            // Extraer el número del formato B001-0000100
            $ultimo_numero = $resultado['numero_comprobante'];
            $partes = explode('-', $ultimo_numero);
            $numero_secuencial = intval($partes[1]) + 1;
        }

        // Formatear: B001-0000100 (serie fija 001, número con 7 dígitos)
        $numero_comprobante = $prefijo . '001-' . str_pad($numero_secuencial, 7, '0', STR_PAD_LEFT);

        $this->desConectarBD($link);
        return $numero_comprobante;
    }

    /**
     * Inserta un nuevo comprobante (desde una proforma)
     * NOTA: id_pago debe ser NULL si el estado es 'A' (Adelantado)
     */
    public function insertarComprobante($id_tipo_comprobante, $id_proforma, $id_pago, $numero_comprobante, $fecha_garantia, $estado) {
        $link = $this->conectarBD();

        // Sanitizar y preparar los datos
        $id_tipo_comprobante = (int)$id_tipo_comprobante;
        $id_proforma = (int)$id_proforma;
        // Si id_pago es NULL (no hay pago aún), lo convertimos a NULL en SQL
        $id_pago_sql = ($id_pago === NULL || $id_pago == 0) ? 'NULL' : (int)$id_pago;
        $numero_comprobante = $link->real_escape_string($numero_comprobante);
        $fecha_garantia = $link->real_escape_string($fecha_garantia);
        $estado = $link->real_escape_string($estado);

        $sql = "INSERT INTO comprobantes 
                (id_tipo_comprobante, id_proforma, id_pago, numero_comprobante, fecha_garantia, estado, fecha_emision) 
                VALUES 
                ($id_tipo_comprobante, $id_proforma, $id_pago_sql, '$numero_comprobante', '$fecha_garantia', '$estado', NOW())";

        $result = $link->query($sql);

        $this->desConectarBD($link);
        return $result;
    }

    /**
     * Actualiza el estado y el id_pago de un comprobante existente
     */
    public function actualizarEstadoYPago($id_comprobante, $estado, $id_pago) {
        $link = $this->conectarBD();

        $id_comprobante = (int)$id_comprobante;
        $estado = $link->real_escape_string($estado);
        $id_pago = (int)$id_pago;

        $sql = "UPDATE comprobantes 
                SET estado = '$estado', 
                    id_pago = $id_pago 
                WHERE id_comprobante = $id_comprobante";

        $result = $link->query($sql);

        $resultado = $result && $link->affected_rows > 0;

        $this->desConectarBD($link);
        return $resultado;
    }

    /**
     * Obtiene el estado de un comprobante por su número
     */
    public function obtenerEstadoComprobante($numero_comprobante) {
        $link = $this->conectarBD();

        $numero_comprobante = $link->real_escape_string($numero_comprobante);

        $sql = "SELECT estado FROM comprobantes WHERE numero_comprobante = '$numero_comprobante'";

        $result = $link->query($sql);
        $estado = NULL;

        if ($result && $result->num_rows > 0) {
            $resultado = $result->fetch_assoc();
            $estado = $resultado['estado'];
        }

        $this->desConectarBD($link);
        return $estado;
    }

    /**
     * Completa el pago de un comprobante adelantado (cambia de A a C)
     */
    public function completarPago($id_comprobante) {
        $link = $this->conectarBD();

        $id_comprobante = (int)$id_comprobante;

        $sql = "UPDATE comprobantes 
                SET estado = 'C' 
                WHERE id_comprobante = $id_comprobante 
                AND estado = 'A'";

        $result = $link->query($sql);

        $resultado = $result && $link->affected_rows > 0;

        $this->desConectarBD($link);
        return $resultado;
    }

    // Funciones que ya tenías y que he dejado intactas para tu referencia:

    /**
     * Obtiene comprobantes pendientes por DNI (función original)
     */
    public function obtenerComprobantesPorDNI($dni) {
        $link = $this->conectarBD();

        // IMPORTANTE: sanitizar DNI
        $dni = $link->real_escape_string($dni);

        $sql = "
                SELECT 
                    c.numero_comprobante AS NUMERO,
                    cl.nombres AS CLIENTE_NOMBRE,
                    SUM(dp.cantidad) AS CANTIDAD,
                    p.total AS IMPORTE,
                    c.estado AS ESTADO,
                    'Comprobante' AS TIPO
                FROM comprobantes c
                INNER JOIN proformas p ON c.id_proforma = p.idProforma
                INNER JOIN clientes cl ON p.idCliente = cl.idCliente
                INNER JOIN detalles_proforma dp ON p.idProforma = dp.idProforma
                WHERE cl.dni = '$dni'
                    AND c.estado = 'A'
                GROUP BY NUMERO, CLIENTE_NOMBRE, IMPORTE, ESTADO
            ";

        $result = $link->query($sql);

        $lista = [];

        if ($result && $result->num_rows > 0) {
            while ($fila = $result->fetch_assoc()) {
                $lista[] = $fila;
            }
        }

        $this->desConectarBD($link);
        return $lista;
    }

    /**
     * Obtiene el detalle completo de un comprobante por su número (función original)
     */
    public function obtenerDetalleCompletoPorNumero($numeroComprobante) {
        $link = $this->conectarBD();

        // 1. Sanitizar
        $numeroComprobante = $link->real_escape_string($numeroComprobante);

        // -- Consulta para obtener CABECERA y TOTALES (JOIN con proformas y clientes)
        $sqlCabecera = "
            SELECT 
                c.id_comprobante AS id_documento,
                c.id_proforma,
                c.numero_comprobante AS numero,
                tc.nombre AS tipo_documento,
                c.fecha_emision,
                cl.nombres AS cliente_nombre,
                cl.dni AS cliente_dni,
                cl.telefono AS cliente_telefono,
                p.total AS total_a_pagar,
                p.total AS subtotal,
                0.00 AS igv, -- No hay campo IGV/DESCUENTO en PROFORMAS en tu DDL, usamos 0.00
                0.00 AS descuento_total 
            FROM comprobantes c
            INNER JOIN proformas p ON c.id_proforma = p.idProforma
            INNER JOIN clientes cl ON p.idCliente = cl.idCliente
            INNER JOIN tipo_comprobante tc ON c.id_tipo_comprobante = tc.id_tipo_comprobante
            WHERE c.numero_comprobante = '$numeroComprobante' AND c.estado = 'A' 
        ";

        $resultCabecera = $link->query($sqlCabecera);

        if (!$resultCabecera || $resultCabecera->num_rows == 0) {
            $this->desConectarBD($link);
            return null;
        }

        $cabecera = $resultCabecera->fetch_assoc();
        $idProforma = $cabecera['id_proforma'];

        // -- Consulta para obtener DETALLE DE PRODUCTOS (desde detalles_proforma)
        $sqlDetalle = "
            SELECT 
                dp.cantidad,
                dp.precioUnitario,
                0.00 AS descuento, -- Asumimos 0 si no hay campo de descuento.
                dp.subtotal AS subtotal_linea,
                pr.nombre AS nombre_producto,
                pr.idProducto AS codigo_producto
            FROM detalles_proforma dp
            INNER JOIN productos pr ON dp.idProducto = pr.idProducto
            WHERE dp.idProforma = $idProforma
        ";

        $resultDetalle = $link->query($sqlDetalle);
        $detalle = [];
        if ($resultDetalle && $resultDetalle->num_rows > 0) {
            while ($fila = $resultDetalle->fetch_assoc()) {
                $detalle[] = $fila;
            }
        }

        $this->desConectarBD($link);

        // Asumimos que no hay adelanto, ya que solo estás buscando comprobantes 'A' (Adelantados)
        // Y el propósito de esta función es solo mostrar el detalle de algo pendiente.
        $adelanto = 0.00;

        // 2. Mapear y devolver la estructura final
        return [
            'cabecera' => [
                'id_documento' => $cabecera['id_documento'],
                'numero' => $cabecera['numero'],
                'cliente_nombre' => $cabecera['cliente_nombre'],
                'cliente_dni' => $cabecera['cliente_dni'],
                'cliente_telefono' => $cabecera['cliente_telefono'],
                'fecha_emision' => $cabecera['fecha_emision'],
                'tipo_documento' => $cabecera['tipo_documento']
            ],
            'detalle' => $detalle,
            'totales' => [
                'subtotal' => $cabecera['subtotal'],
                'descuento_total' => $cabecera['descuento_total'],
                'igv' => $cabecera['igv'],
                'adelanto' => $adelanto, // Mantenemos 0.00 si no se ha registrado adelanto
                'resta_pendiente' => $cabecera['total_a_pagar'],
                'total_a_pagar' => $cabecera['total_a_pagar']
            ]
        ];
    }

    /**
     * Obtiene el detalle completo de un comprobante ADELANTADO con info del pago adelantado (NUEVA FUNCIÓN ADAPTADA)
     */
    public function obtenerDetalleCompletoComprobanteAdelantado($numero_comprobante) {
        $link = $this->conectarBD();

        $numero_comprobante = $link->real_escape_string($numero_comprobante);

        // 1. Obtener cabecera con id_pago
        $sqlCabecera = "
            SELECT 
                c.id_comprobante AS id_documento,
                c.id_proforma,
                c.id_pago,
                c.numero_comprobante AS numero,
                c.fecha_emision,
                cl.nombres AS cliente_nombre,
                cl.dni AS cliente_dni,
                cl.telefono AS cliente_telefono,
                p.total AS total_a_pagar,
                p.total AS subtotal,
                0.00 AS igv, 
                0.00 AS descuento_total 
            FROM comprobantes c
            INNER JOIN proformas p ON c.id_proforma = p.idProforma
            INNER JOIN clientes cl ON p.idCliente = cl.idCliente
            WHERE c.numero_comprobante = '$numero_comprobante' AND c.estado = 'A'
        ";

        $resultCabecera = $link->query($sqlCabecera);
        if (!$resultCabecera || $resultCabecera->num_rows == 0) {
            $this->desConectarBD($link);
            return NULL;
        }

        $cabecera = $resultCabecera->fetch_assoc();
        $idProforma = $cabecera['id_proforma'];
        $idPago = $cabecera['id_pago'];

        $pago = ['monto_adelantado' => 0.00, 'metodo_nombre' => 'N/A'];

        // 2. Obtener información del pago adelantado (si existe id_pago)
        if ($idPago > 0) {
            $sqlPago = "
                SELECT 
                    p.monto_total AS monto_adelantado,
                    mp.nombre AS metodo_nombre
                FROM pago p
                INNER JOIN metodo_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                WHERE p.id_pago = $idPago
            ";
            $resultPago = $link->query($sqlPago);
            if ($resultPago && $resultPago->num_rows > 0) {
                $pago = $resultPago->fetch_assoc();
            }
        }

        // 3. Obtener detalle de productos (desde detalles_proforma)
        $sqlDetalle = "
            SELECT 
                dp.cantidad,
                dp.precioUnitario,
                0.00 AS descuento, 
                dp.subtotal AS subtotal_linea,
                pr.nombre AS nombre_producto,
                pr.idProducto AS codigo_producto
            FROM detalles_proforma dp
            INNER JOIN productos pr ON dp.idProducto = pr.idProducto
            WHERE dp.idProforma = $idProforma
        ";

        $resultDetalle = $link->query($sqlDetalle);
        $detalle = [];
        if ($resultDetalle && $resultDetalle->num_rows > 0) {
            while ($fila = $resultDetalle->fetch_assoc()) {
                $detalle[] = $fila;
            }
        }

        $this->desConectarBD($link);

        // 4. Calcular Totales
        $total = floatval($cabecera['total_a_pagar']);
        $adelanto = floatval($pago['monto_adelantado']);

        return [
            'cabecera' => [
                'id_documento' => $cabecera['id_documento'],
                'numero' => $cabecera['numero'],
                'cliente_nombre' => $cabecera['cliente_nombre'],
                'cliente_dni' => $cabecera['cliente_dni'],
                'cliente_telefono' => $cabecera['cliente_telefono'],
                'fecha_emision' => $cabecera['fecha_emision'],
                'id_pago' => $cabecera['id_pago']
            ],
            'detalle' => $detalle,
            'totales' => [
                'subtotal' => $cabecera['subtotal'],
                'descuento_total' => $cabecera['descuento_total'],
                'igv' => $cabecera['igv'],
                'adelanto' => $adelanto,
                'resta_pendiente' => $total - $adelanto, // La resta a pagar
                'total_a_pagar' => $total
            ],
            'pago' => $pago
        ];
    }
}
?>