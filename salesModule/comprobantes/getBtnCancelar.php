<?php
session_start();

function validarBotonVolver($botonCancelar){
    return isset($botonCancelar) ;
}

$botonCancelar = $_POST['btnCancelar']?? null;
if (validarBotonVolver($botonCancelar)) {
    $listaComprobantes = $_SESSION['listaComprobantes'] ;
    $listaProformas = $_SESSION['listaProformas'] ;
    include_once("ventasporConcretar.php");
    $vista = new ventasporConcretar();
    $vista->ventasporConcretarShow($listaComprobantes, $listaProformas);
}
else{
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