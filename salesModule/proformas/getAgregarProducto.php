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

$botonAgregar = isset($_POST["btnAgregarProducto"]) ? $_POST["btnAgregarProducto"] : null;

if (!validarBoton($botonAgregar)) {
    mostrarError("ERROR 04 - ACCESO DENEGADO");
    exit;
}

$idProducto = isset($_POST['idProducto']) ? $_POST['idProducto'] : '';
$cantidad = isset($_POST['txtCantidad']) ? $_POST['txtCantidad'] : '';
$descuento = isset($_POST['txtDescuento']) ? $_POST['txtDescuento'] : 0;

// Validar ID producto
if (!is_numeric($idProducto) || $idProducto <= 0) {
    mostrarError("ERROR 04 - ID de producto inválido");
    exit;
}

// ✅ Delegar al orquestador
include_once("controllerProforma.php");
$objControllerProforma = new controllerProforma();
$objControllerProforma->agregarProductoAProforma($idProducto, $cantidad, $descuento);
?>
