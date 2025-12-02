<?php
session_start();

function validarBotonEmitir($botonEmitir) {
    return isset($botonEmitir);
}

function validarDatosEmision($metodo_pago, $estado_final, $total_a_pagar, $doc_id, $doc_tipo, $tipo_comprobante, $fecha_garantia) {
    return !empty($metodo_pago) && 
           !empty($estado_final) && 
           !empty($total_a_pagar) && 
           !empty($doc_id) && 
           !empty($doc_tipo) &&
           !empty($tipo_comprobante) &&
           !empty($fecha_garantia);
}

$botonEmitir = $_POST["btnEmitirPago"] ?? null;

if (validarBotonEmitir($botonEmitir)) {
    
    // Capturar datos del formulario
    $metodo_pago = $_POST['metodo_pago'] ?? null;
    $estado_final = $_POST['estado_final'] ?? null;
    $total_a_pagar = $_POST['total_a_pagar'] ?? null;
    $doc_id = $_POST['doc_id'] ?? null;
    $doc_tipo = $_POST['doc_tipo'] ?? null;
    $tipo_comprobante = $_POST['tipo_comprobante'] ?? null;
    $fecha_garantia = $_POST['fecha_garantia'] ?? null;
    $id_cliente = $_POST['id_cliente'] ?? null;
    
    // Validar que todos los datos estén presentes
    if (validarDatosEmision($metodo_pago, $estado_final, $total_a_pagar, $doc_id, $doc_tipo, $tipo_comprobante, $fecha_garantia)) {
        
        // Guardar en sesión por si se necesita después
        $_SESSION['datos_emision'] = [
            'metodo_pago' => $metodo_pago,
            'estado_final' => $estado_final,
            'total_a_pagar' => $total_a_pagar,
            'doc_id' => $doc_id,
            'doc_tipo' => $doc_tipo,
            'tipo_comprobante' => $tipo_comprobante,
            'fecha_garantia' => $fecha_garantia,
            'id_cliente' => $id_cliente
        ];
        
        // Pasar al controlador
        include_once("controlComprobante.php");
        $objControl = new controlComprobante();
        $objControl->emitirComprobante($doc_id, $doc_tipo, $metodo_pago, $estado_final, $total_a_pagar, $tipo_comprobante, $fecha_garantia, $id_cliente);
        
    } else {
        include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
        $objMensaje = new pantallaMensaje();
        $objMensaje->mensajeShow(
            1,
            "ERROR 02 - Datos incompletos",
            "<form action='getBtnCancelar.php' method='post' style='display:inline'>
                <input type='hidden' name='btnCancelar' value='1'>
                <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver</button>
             </form>"
        );
    }
    
} else {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR 01 - ACCESO DENEGADO",
        "<form action='getEnlaceComprobante.php' method='post' style='display:inline'>
            <input type='hidden' name='botonEnlace' value='1'>
            <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver al panel</button>
         </form>"
    );
}
?>