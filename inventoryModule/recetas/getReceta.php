<?php
session_start();

// ========== FUNCIONES DE VALIDACIÓN ==========

function validarBoton($boton) {
    return isset($boton);
}

function validarId($id) {
    return (is_numeric($id) && $id > 0);
}

function validarMedida($valor) {
    // Puede ser positivo, negativo o vacío
    if (empty(trim($valor))) return true;
    return is_numeric($valor);
}

function mostrarError($mensaje) {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        $mensaje,
        "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
    );
}

// ========== CARGAR CONTROLLER ==========

include_once("controllerReceta.php");
$controller = new controllerReceta();

// ========== DETECTAR ACCIÓN Y PROCESAR ==========

// 1. MOSTRAR FORMULARIO NUEVA RECETA
if (validarBoton($_POST['btnNuevaReceta'] ?? null)) {
    $idCliente = $_POST['idCliente'] ?? '';

    if (!validarId($idCliente)) {
        mostrarError("ERROR - ID de cliente inválido");
        exit;
    }

    $controller->mostrarFormularioNuevo($idCliente);
}

// 2. CREAR RECETA
elseif (validarBoton($_POST['btnCrearReceta'] ?? null)) {
    $idCliente = $_POST['idCliente'] ?? '';
    $esfera_od = trim($_POST['esfera_od'] ?? '');
    $cilindro_od = trim($_POST['cilindro_od'] ?? '');
    $eje_od = trim($_POST['eje_od'] ?? '');
    $esfera_oi = trim($_POST['esfera_oi'] ?? '');
    $cilindro_oi = trim($_POST['cilindro_oi'] ?? '');
    $eje_oi = trim($_POST['eje_oi'] ?? '');

    if (!validarId($idCliente)) {
        mostrarError("ERROR - ID de cliente inválido");
        exit;
    }

    // Validar que al menos un campo tenga datos
    if (empty($esfera_od) && empty($cilindro_od) && empty($eje_od) &&
        empty($esfera_oi) && empty($cilindro_oi) && empty($eje_oi)) {
        mostrarError("ERROR - Debe ingresar al menos una medida");
        exit;
    }

    $controller->crearReceta($idCliente, $esfera_od, $cilindro_od, $eje_od,
        $esfera_oi, $cilindro_oi, $eje_oi);
}

// 3. LISTAR RECETAS DEL CLIENTE
elseif (validarBoton($_POST['btnListarRecetas'] ?? null)) {
    $idCliente = $_POST['idCliente'] ?? '';

    if (!validarId($idCliente)) {
        mostrarError("ERROR - ID de cliente inválido");
        exit;
    }

    $controller->listarRecetas($idCliente);
}

// 4. VER DETALLE DE RECETA
elseif (validarBoton($_POST['btnVerReceta'] ?? null)) {
    $idReceta = $_POST['idReceta'] ?? '';

    if (!validarId($idReceta)) {
        mostrarError("ERROR - ID de receta inválido");
        exit;
    }

    $controller->mostrarDetalleReceta($idReceta);
}

// 5. MOSTRAR FORMULARIO EDITAR RECETA
elseif (validarBoton($_POST['btnEditarReceta'] ?? null)) {
    $idReceta = $_POST['idReceta'] ?? '';

    if (!validarId($idReceta)) {
        mostrarError("ERROR - ID de receta inválido");
        exit;
    }

    $controller->mostrarFormularioEditar($idReceta);
}

// 6. ACTUALIZAR RECETA
elseif (validarBoton($_POST['btnActualizarReceta'] ?? null)) {
    $idReceta = $_POST['idReceta'] ?? '';
    $esfera_od = trim($_POST['esfera_od'] ?? '');
    $cilindro_od = trim($_POST['cilindro_od'] ?? '');
    $eje_od = trim($_POST['eje_od'] ?? '');
    $esfera_oi = trim($_POST['esfera_oi'] ?? '');
    $cilindro_oi = trim($_POST['cilindro_oi'] ?? '');
    $eje_oi = trim($_POST['eje_oi'] ?? '');

    if (!validarId($idReceta)) {
        mostrarError("ERROR - ID de receta inválido");
        exit;
    }

    $controller->actualizarReceta($idReceta, $esfera_od, $cilindro_od, $eje_od,
        $esfera_oi, $cilindro_oi, $eje_oi);
}

// 7. ELIMINAR RECETA
elseif (validarBoton($_POST['btnEliminarReceta'] ?? null)) {
    $idReceta = $_POST['idReceta'] ?? '';

    if (!validarId($idReceta)) {
        mostrarError("ERROR - ID de receta inválido");
        exit;
    }

    $controller->eliminarReceta($idReceta);
}

// 8. ACCESO DENEGADO
else {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR - ACCESO DENEGADO",
        "<a href='../../securityModule/pantallaPanelControl.php'>Volver al panel</a>"
    );
}
?>