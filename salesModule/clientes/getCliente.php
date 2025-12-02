<?php
session_start();

// ========== FUNCIONES DE VALIDACIÓN ==========

function validarBoton($boton) {
    return isset($boton);
}

function validarDni($dni) {
    return (ctype_digit($dni) && strlen($dni) == 8);
}

function validarTexto($texto, $min = 3, $max = 100) {
    $len = strlen(trim($texto));
    return ($len >= $min && $len <= $max);
}

function validarTelefono($telefono) {
    // Opcional: puede estar vacío o tener 9 dígitos
    if (empty(trim($telefono))) return true;
    return (ctype_digit($telefono) && strlen($telefono) == 9);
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
        "<form action='getCliente.php' method='post'>
            <input type='hidden' name='botonEnlace' value='1'>
            <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver</button>
        </form>"
    );
}

// ========== CARGAR CONTROLLER ==========

include_once("controllerCliente.php");
$controller = new controllerCliente();

// ========== DETECTAR ACCIÓN Y PROCESAR ==========

// 1. ENTRADA DESDE EL PANEL
if (validarBoton($_POST['botonEnlace'] ?? null)) {
    $controller->iniciarGestionClientes();
}

// 2. BUSCAR CLIENTE
elseif (validarBoton($_POST['btnBuscarCliente'] ?? null)) {
    $dni = trim($_POST['txtDni'] ?? '');

    if (!validarDni($dni)) {
        mostrarError("ERROR - El DNI debe tener 8 dígitos numéricos");
        exit;
    }

    $controller->buscarCliente($dni);
}

// 3. MOSTRAR FORMULARIO NUEVO CLIENTE
elseif (validarBoton($_POST['btnNuevoCliente'] ?? null)) {
    $dniPrefill = trim($_POST['dniPrefill'] ?? '');
    $controller->mostrarFormularioNuevo($dniPrefill);
}

// 4. CREAR CLIENTE
elseif (validarBoton($_POST['btnCrearCliente'] ?? null)) {
    $dni = trim($_POST['txtDni'] ?? '');
    $nombres = trim($_POST['txtNombres'] ?? '');
    $direccion = trim($_POST['txtDireccion'] ?? '');
    $telefono = trim($_POST['txtTelefono'] ?? '');

    if (!validarDni($dni)) {
        mostrarError("ERROR - El DNI debe tener 8 dígitos numéricos");
        exit;
    }

    if (!validarTexto($nombres, 3, 100)) {
        mostrarError("ERROR - El nombre debe tener entre 3 y 100 caracteres");
        exit;
    }

    if (!validarTelefono($telefono)) {
        mostrarError("ERROR - El teléfono debe tener 9 dígitos o estar vacío");
        exit;
    }

    $controller->crearCliente($dni, $nombres, $direccion, $telefono);
}

// 5. MOSTRAR FORMULARIO EDITAR CLIENTE
elseif (validarBoton($_POST['btnEditarCliente'] ?? null)) {
    $id = $_POST['idCliente'] ?? '';

    if (!validarId($id)) {
        mostrarError("ERROR - ID de cliente inválido");
        exit;
    }

    $controller->mostrarFormularioEditar($id);
}

// 6. ACTUALIZAR CLIENTE
elseif (validarBoton($_POST['btnActualizar'] ?? null)) {
    $id = $_POST['idCliente'] ?? '';
    $nombres = trim($_POST['txtNombres'] ?? '');
    $direccion = trim($_POST['txtDireccion'] ?? '');
    $telefono = trim($_POST['txtTelefono'] ?? '');

    if (!validarId($id)) {
        mostrarError("ERROR - ID de cliente inválido");
        exit;
    }

    if (!validarTexto($nombres, 3, 100)) {
        mostrarError("ERROR - El nombre debe tener entre 3 y 100 caracteres");
        exit;
    }

    if (!validarTelefono($telefono)) {
        mostrarError("ERROR - El teléfono debe tener 9 dígitos o estar vacío");
        exit;
    }

    $controller->actualizarCliente($id, $nombres, $direccion, $telefono);
}

// 7. ACCESO DENEGADO
else {
    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
    $objMensaje = new pantallaMensaje();
    $objMensaje->mensajeShow(
        1,
        "ERROR - ACCESO DENEGADO",
        "<a href='../../securityModule/getPanel.php'>Volver al panel</a>"
    );
}
?>