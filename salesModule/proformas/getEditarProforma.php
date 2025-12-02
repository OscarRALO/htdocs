<?php
session_start();

// Verificar autenticación
if (!isset($_SESSION['login']) || !isset($_SESSION['autenticado'])) {
    header("Location: ../../index.php");
    exit;
}
// 1. Función de validación
function validarBoton($boton) {
    return isset($boton);
}

// 2. Capturamos el botón del POST
// Nota: Usamos POST porque vendrá de un formulario, es más seguro que GET para acciones
$botonVolver = isset($_POST["btnVolver"]) ? $_POST["btnVolver"] : null;

// 3. Validación de Seguridad
if (!validarBoton($botonVolver)) {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ACCESO DENEGADO",
        "<p>No se puede navegar a esta página directamente sin usar el botón de retorno.</p>
        <form action='../../securityModule/getPanel.php' method='POST' style='display:inline;'>
            <button type='submit' style='padding:10px 20px; background:#007bff; color:white; 
            border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                🏠 Volver al Panel
            </button>
        </form>"
    );
    exit;
}

// 4. Delegación al Controlador
include_once("controllerProforma.php");
$objControllerProforma = new controllerProforma();
$objControllerProforma->mostrarProformaActual();
?>
