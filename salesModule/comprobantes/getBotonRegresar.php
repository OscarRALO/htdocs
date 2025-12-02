<?php
session_start();

function validarBotonVolver($botonRegresar){
    return isset($botonRegresar) ;
}

$botonRegresar = $_POST['btnRegresar']?? null;
if (validarBotonVolver($botonRegresar)) {
    include_once("formularioCliente.php");
    $vista = new formularioCliente();
    $vista->FormularioClienteShow();
}
else{
    include_once(_DIR_ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR 01 - Acceso Denegado",
        "<form action='getEnlaceComprobante.php' method='post' style='display:inline'>
            <input type='hidden' name='botonEnlace' value='1'>
            <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a intentar</button>
    </form>"
    );
}
?>