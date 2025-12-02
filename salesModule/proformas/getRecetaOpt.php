<?php
session_start();

// Verificar autenticación
if (!isset($_SESSION['login']) || !isset($_SESSION['autenticado'])) {
    header("Location: ../../index.php");
    exit;
}

function validarBoton($boton) {
    return isset($boton);
}

function mostrarError($mensaje) {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        $mensaje,
        "<button onclick='history.back()' style='padding:10px 20px; background:#007bff; 
        color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
            🔙 Volver
        </button>"
    );
}

$botonBuscar = isset($_POST["btnBuscarReceta"]) ? $_POST["btnBuscarReceta"] : null;

if (!validarBoton($botonBuscar)) {
    mostrarError("ERROR 06 - ACCESO DENEGADO");
    exit;
}

//  Delegar al orquestador
include_once("controllerProforma.php");
$objControllerProforma = new controllerProforma();
$objControllerProforma->buscarYProcesarReceta();
?>