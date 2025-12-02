<?php
session_start();

// Verificar autenticación
if (!isset($_SESSION['login']) || !isset($_SESSION['autenticado'])) {
    header("Location: ../../index.php");
    exit;
}

function validarBotonBuscar($botonBuscar) {
    return isset($botonBuscar);
}

function validarTexto($dni) {
    return (ctype_digit($dni) && strlen($dni) == 8);
}

function mostrarError($mensaje, $rutaVolver, $textoBoton) {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        $mensaje,
        "<form action='$rutaVolver' method='POST' style='display:inline;'>
            <input type='hidden' name='botonEnlace' value='1'>
            <button type='submit' style='padding:10px 20px; background:#007bff; color:white; 
            border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                $textoBoton
            </button>
        </form>"
    );
}

$botonBuscar = isset($_POST["btnBuscar"]) ? $_POST["btnBuscar"] : null;

if (!validarBotonBuscar($botonBuscar)) {
    mostrarError(
        "ERROR 02 - ACCESO DENEGADO",
        "getEnlaceProforma.php",
        "🔄 Volver a intentar"
    );
    exit;
}

$dni = isset($_POST['txtDni']) ? trim($_POST['txtDni']) : '';

if (!validarTexto($dni)) {
    mostrarError(
        "ERROR 02 - DATOS NO VÁLIDOS<br>El DNI debe tener exactamente 8 dígitos numéricos",
        "getEnlaceProforma.php",
        "🔄 Volver a intentar"
    );
    exit;
}

include_once("controllerProforma.php");
$objControllerProforma = new controllerProforma();
$objControllerProforma->buscarYProcesarCliente($dni);
?>