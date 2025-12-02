<?php
session_start();

function validarBotonCompletarPago($botonCompletarPago) {
    return isset($botonCompletarPago);
}

function validarDatosCompletarPago($id_comprobante, $numero_comprobante) {
    return !empty($id_comprobante) && !empty($numero_comprobante);
}

$botonCompletarPago = $_POST["btnCompletarPago"] ?? null;

if (validarBotonCompletarPago($botonCompletarPago)) {
    
    $id_comprobante = $_POST['id_comprobante'] ?? null;
    $numero_comprobante = $_POST['numero_comprobante'] ?? null;
    
    if (validarDatosCompletarPago($id_comprobante, $numero_comprobante)) {
        
        // Pasar al controlador
        include_once("controlComprobante.php");
        $objControl = new controlComprobante();
        $objControl->completarPagoComprobante($id_comprobante, $numero_comprobante);
        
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