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

$boton = isset($_POST["botonEnlace"]) ? $_POST["botonEnlace"] : null;

if (!validarBoton($boton)) {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR 01 - ACCESO DENEGADO",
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
$objControllerProforma->iniciarProforma();
?>