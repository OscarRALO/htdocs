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

function validarTextoProducto($texto) {
    return (strlen(trim($texto)) >= 2 && preg_match('/^[a-zA-Z0-9\sáéíóúÁÉÍÓÚñÑ]+$/', $texto));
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

$botonBuscar = isset($_POST["btnBuscarProducto"]) ? $_POST["btnBuscarProducto"] : null;

if (!validarBoton($botonBuscar)) {
    mostrarError("ERROR 03 - ACCESO DENEGADO");
    exit;
}

$nombreProducto = isset($_POST['txtProducto']) ? trim($_POST['txtProducto']) : '';

if (!validarTextoProducto($nombreProducto)) {
    mostrarError("ERROR 03 - DATOS NO VÁLIDOS<br>El nombre del producto debe tener al menos 2 caracteres válidos");
    exit;
}

// ✅ Delegar al orquestador
include_once("controllerProforma.php");
$objControllerProforma = new controllerProforma();
$objControllerProforma->buscarYMostrarProductos($nombreProducto);
?>