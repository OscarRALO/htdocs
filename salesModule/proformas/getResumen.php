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

function mostrarError($mensaje, $rutaVolver) {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        $mensaje,
        "<form action='$rutaVolver' method='POST' style='display:inline;'>
            <input type='hidden' name='botonEnlace' value='1'>
            <button type='submit' style='padding:10px 20px; background:#007bff; color:white; 
            border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                🔄 Volver a Proforma
            </button>
        </form>"
    );
}

$botonResumen = isset($_POST["btnVerResumen"]) ? $_POST["btnVerResumen"] : null;

if (!validarBoton($botonResumen)) {
    mostrarError("ERROR 07 - ACCESO DENEGADO", "getEnlaceProforma.php");
    exit;
}

// ✅ Delegar al orquestador
include_once("controllerProforma.php");
$objControllerProforma = new controllerProforma();
$objControllerProforma->validarYMostrarResumen();
?>