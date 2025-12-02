<?php
session_start();

// ========== FUNCIONES DE VALIDACIÓN ==========

function validarBoton($boton) {
    return isset($boton);
}

function validarTexto($texto, $min = 2, $max = 100) {
    $len = strlen(trim($texto));
    return ($len >= $min && $len <= $max);
}

function validarPrecio($precio) {
    return (is_numeric($precio) && $precio > 0);
}

function validarStock($stock) {
    return (is_numeric($stock) && $stock >= 0);
}

function validarId($id) {
    return (is_numeric($id) && $id > 0);
}

function mostrarError($mensaje) {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        $mensaje,
        "<form action='getProducto.php' method='post'>
            <input type='hidden' name='botonEnlace' value='1'>
            <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver</button>
        </form>"
    );
}

// ========== CARGAR CONTROLLER ==========

include_once("controllerProducto.php");
$controller = new controllerProducto();

// ========== DETECTAR ACCIÓN Y PROCESAR ==========

// 1. ENTRADA DESDE EL PANEL (Primera vez)
if (validarBoton($_POST['botonEnlace'] ?? null)) {
    $controller->iniciarGestionProductos();
}

// 2. BUSCAR PRODUCTO
elseif (validarBoton($_POST['btnBuscarProducto'] ?? null)) {
    $nombre = trim($_POST['txtBuscarProducto'] ?? '');

    if (!validarTexto($nombre, 2, 100)) {
        mostrarError("ERROR - El nombre debe tener entre 2 y 100 caracteres");
        exit;
    }

    $controller->buscarProductos($nombre);
}

// 3. MOSTRAR FORMULARIO NUEVO PRODUCTO
elseif (validarBoton($_POST['btnNuevoProducto'] ?? null)) {
    $controller->mostrarFormularioNuevo();
}

// 4. CREAR PRODUCTO
elseif (validarBoton($_POST['btnCrear'] ?? null)) {
    $nombre = trim($_POST['txtNombre'] ?? '');
    $precio = $_POST['txtPrecio'] ?? '';
    $stock = $_POST['txtStock'] ?? '';

    if (!validarTexto($nombre, 3, 100)) {
        mostrarError("ERROR - El nombre debe tener entre 3 y 100 caracteres");
        exit;
    }

    if (!validarPrecio($precio)) {
        mostrarError("ERROR - El precio debe ser mayor a 0");
        exit;
    }

    if (!validarStock($stock)) {
        mostrarError("ERROR - El stock debe ser mayor o igual a 0");
        exit;
    }

    $controller->crearProducto($nombre, $precio, $stock);
}

// 5. MOSTRAR FORMULARIO EDITAR PRODUCTO
elseif (validarBoton($_POST['btnEditarProducto'] ?? null)) {
    $id = $_POST['idProducto'] ?? '';

    if (!validarId($id)) {
        mostrarError("ERROR - ID de producto inválido");
        exit;
    }

    $controller->mostrarFormularioEditar($id);
}

// 6. ACTUALIZAR PRODUCTO
elseif (validarBoton($_POST['btnActualizar'] ?? null)) {
    $id = $_POST['idProducto'] ?? '';
    $nombre = trim($_POST['txtNombre'] ?? '');
    $precio = $_POST['txtPrecio'] ?? '';
    $stock = $_POST['txtStock'] ?? '';

    if (!validarId($id)) {
        mostrarError("ERROR - ID de producto inválido");
        exit;
    }

    if (!validarTexto($nombre, 3, 100)) {
        mostrarError("ERROR - El nombre debe tener entre 3 y 100 caracteres");
        exit;
    }

    if (!validarPrecio($precio)) {
        mostrarError("ERROR - El precio debe ser mayor a 0");
        exit;
    }

    if (!validarStock($stock)) {
        mostrarError("ERROR - El stock debe ser mayor o igual a 0");
        exit;
    }

    $controller->actualizarProducto($id, $nombre, $precio, $stock);
}

// 7. ELIMINAR PRODUCTO
elseif (validarBoton($_POST['btnEliminarProducto'] ?? null)) {
    $id = $_POST['idProducto'] ?? '';

    if (!validarId($id)) {
        mostrarError("ERROR - ID de producto inválido");
        exit;
    }

    $controller->eliminarProducto($id);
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