<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class controllerCliente {

    // ========== PUNTO DE ENTRADA ==========

    public function iniciarGestionClientes() {
        $this->mostrarFormularioBuscar();
    }

    // ========== BUSCAR CLIENTE ==========

    public function mostrarFormularioBuscar() {
        include_once("formularioBuscarCliente.php");
        $objForm = new formularioBuscarCliente();
        $objForm->formularioBuscarClienteShow();
    }

    public function buscarCliente($dni) {
        include_once(__DIR__ . '/../../models/client.php');
        $objCliente = new client();
        $cliente = $objCliente->verificar($dni);

        if ($cliente == null) {
            // Cliente NO encontrado
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                2,
                "Cliente con DNI $dni no encontrado",
                "<div style='margin-top:20px;'>
                    <form action='getCliente.php' method='post' style='display:inline; margin-right:10px;'>
                        <input type='hidden' name='botonEnlace' value='1'>
                        <button type='submit' class='btn-link' style='background:#6c757d;color:white;padding:8px 15px;border:none;border-radius:4px;cursor:pointer;'>
                            ⬅️ Volver a buscar
                        </button>
                    </form>
                    <form action='getCliente.php' method='post' style='display:inline;'>
                        <input type='hidden' name='dniPrefill' value='$dni'>
                        <input type='hidden' name='btnNuevoCliente' value='1'>
                        <button type='submit' style='background:#28a745;color:white;padding:8px 15px;border:none;border-radius:4px;cursor:pointer;'>
                            ➕ Registrar cliente con este DNI
                        </button>
                    </form>
                </div>"
            );
        } else {
            // Cliente SÍ encontrado - guardar en sesión
            $_SESSION['clienteActual'] = $cliente;
            $this->mostrarDatosCliente($cliente);
        }
    }

    // ========== MOSTRAR DATOS DEL CLIENTE ==========

    public function mostrarDatosCliente($cliente) {
        include_once("formularioDatosCliente.php");
        $objForm = new formularioDatosCliente();
        $objForm->formularioDatosClienteShow($cliente);
    }

    // ========== CREAR CLIENTE ==========

    public function mostrarFormularioNuevo($dniPrefill = '') {
        include_once("formularioNuevoCliente.php");
        $objForm = new formularioNuevoCliente();
        $objForm->formularioNuevoClienteShow($dniPrefill);
    }

    public function crearCliente($dni, $nombres, $direccion, $telefono) {
        include_once(__DIR__ . '/../../models/client.php');
        $objCliente = new client();

        // Verificar que no exista
        $existe = $objCliente->verificar($dni);
        if ($existe != null) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR - Ya existe un cliente con DNI $dni",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
            return;
        }

        $resultado = $objCliente->crearCliente($dni, $nombres, $direccion, $telefono);

        if ($resultado) {
            // Obtener el cliente recién creado
            $clienteNuevo = $objCliente->verificar($dni);
            $_SESSION['clienteActual'] = $clienteNuevo;

            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                3,
                "CLIENTE REGISTRADO EXITOSAMENTE",
                "<form action='getCliente.php' method='post'>
                    <input type='hidden' name='txtDni' value='$dni'>
                    <input type='hidden' name='btnBuscarCliente' value='1'>
                    <button type='submit' class='btn-link' style='background:#007bff;color:white;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;'>
                        Ver datos del cliente
                    </button>
                </form>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR AL REGISTRAR CLIENTE",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }

    // ========== EDITAR CLIENTE ==========

    public function mostrarFormularioEditar($idCliente) {
        include_once(__DIR__ . '/../../models/client.php');
        $objCliente = new client();
        $cliente = $objCliente->obtenerPorId($idCliente);

        if ($cliente) {
            include_once("formularioEditarCliente.php");
            $objForm = new formularioEditarCliente();
            $objForm->formularioEditarClienteShow($cliente);
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR - CLIENTE NO ENCONTRADO",
                "<form action='getCliente.php' method='post'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver</button>
                </form>"
            );
        }
    }

    public function actualizarCliente($idCliente, $nombres, $direccion, $telefono) {
        include_once(__DIR__ . '/../../models/client.php');
        $objCliente = new client();

        $resultado = $objCliente->editarCliente($idCliente, $nombres, $direccion, $telefono);

        if ($resultado) {
            // Actualizar sesión
            $clienteActualizado = $objCliente->obtenerPorId($idCliente);
            $_SESSION['clienteActual'] = $clienteActualizado;

            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                3,
                "DATOS ACTUALIZADOS EXITOSAMENTE",
                "<form action='getCliente.php' method='post'>
                    <input type='hidden' name='txtDni' value='{$clienteActualizado['dni']}'>
                    <input type='hidden' name='btnBuscarCliente' value='1'>
                    <button type='submit' class='btn-link' style='background:#007bff;color:white;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;'>
                        Ver datos actualizados
                    </button>
                </form>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR AL ACTUALIZAR CLIENTE",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }
}
?>