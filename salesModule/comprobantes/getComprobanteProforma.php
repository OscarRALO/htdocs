<?php
session_start();

function validarBotonSeleccion($botonSeleccion){
    return isset($botonSeleccion);
}



$botonSeleccion =$_POST['botonSeleccion'] ;
if (validarBotonSeleccion($botonSeleccion))
{
    $tipoDocumento = $_POST['tipo'] ; 
    $numeroDocumento = $_POST['numero'];
    include_once("controlComprobante.php");
    $objControl = new controlComprobante();
    $objControl->seleccionarDocumento($tipoDocumento, $numeroDocumento);
}
else
{
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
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