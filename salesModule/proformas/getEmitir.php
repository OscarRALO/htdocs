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

$botonEmitir = isset($_POST["btnEmitir"]) ? $_POST["btnEmitir"] : null;

if (!validarBoton($botonEmitir)) {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR 08 - ACCESO DENEGADO",
        "<form action='../../securityModule/getPanel.php' method='POST' style='display:inline;'>
            <button type='submit' style='padding:10px 20px; background:#007bff; color:white; 
            border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                🏠 Volver al Panel
            </button>
        </form>"
    );
    exit;
}

// ✅ Delegar al orquestador
include_once("controllerProforma.php");
$objControllerProforma = new controllerProforma();
$objControllerProforma->emitirProforma();
?>