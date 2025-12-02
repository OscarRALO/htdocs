<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class controllerProforma {
    // ========================================
    // MÉTODOS AUXILIARES
    // ========================================


    private function refrescarTotal() {
        $total = 0;
        foreach($_SESSION['proforma_ram']['detalles'] as $d) {
            $total += $d['subtotal'];
        }
        $_SESSION['proforma_ram']['total'] = $total;
    }


    public function nuevaProforma() {
        if(!isset($_SESSION['proforma_ram'])) {
            $_SESSION['proforma_ram'] = array(
                'cliente' => null,
                'detalles' => array(),
                'receta' => null,
                'total' => 0
            );
        }
    }


    public function setCliente($cliente) {
        $this->nuevaProforma();
        $_SESSION['proforma_ram']['cliente'] = $cliente;
    }


    public function obtenerProformaActual() {
        $this->nuevaProforma();
        return $_SESSION['proforma_ram'];
    }

    // ========================================
    // MOSTRAR PROFORMA ACTUAL
    // ========================================

    public function mostrarProformaActual() {
        $proformaActual = $this->obtenerProformaActual();

        include_once(__DIR__ . "/formularioProforma.php");
        $objForm = new formularioProforma();
        $objForm->formularioProformaShow($proformaActual['cliente'], null, $proformaActual);
    }

    // ========================================
    // PASO 1: INICIAR PROFORMA
    // ========================================

    public function iniciarProforma() {
        $this->nuevaProforma();

        // Mostrar formulario cliente
        include_once("formularioCliente.php");
        $form = new FormularioCliente();
        $form->formularioClienteShow();
    }

    // ========================================
    // PASO 2: BUSCAR Y PROCESAR CLIENTE
    // ========================================

    public function buscarYProcesarCliente($dni) {
        // Buscar cliente
        include_once("controllerCliente.php");
        $objControllerCliente = new controllerCliente();
        $resultado = $objControllerCliente->buscarCliente($dni);

        if ($resultado['success']) {
            // Cliente encontrado - guardar y mostrar proforma
            $this->setCliente($resultado['data']);
            $this->mostrarProformaActual();
        } else {
            // Cliente NO encontrado - mostrar error
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 02 - Cliente con DNI <b>{$resultado['dni']}</b> no encontrado",
                "<form action='getEnlaceProforma.php' method='post' style='display:inline'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' style='padding:10px 20px; background:#007bff; 
                            color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                        🔄 Buscar otro cliente
                    </button>
                </form>"
            );
        }
    }

    // ========================================
    // PASO 3: BUSCAR Y MOSTRAR PRODUCTOS
    // ========================================

    public function buscarYMostrarProductos($nombreProducto) {
        // Buscar productos
        include_once("controllerProducto.php");
        $objControllerProducto = new controllerProducto();
        $resultado = $objControllerProducto->buscarProductos($nombreProducto);

        if ($resultado['success']) {
            // Productos encontrados - mostrar lista
            $proformaActual = $this->obtenerProformaActual();

            include_once(__DIR__ . "/formularioProforma.php");
            $objForm = new formularioProforma();
            $objForm->formularioProformaShow($proformaActual['cliente'], $resultado['data'], $proformaActual);
        } else {
            // NO encontrados - mostrar mensaje
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                2,
                "ℹ️ No se encontraron productos con el nombre: '<b>$nombreProducto</b>'",
                "<button onclick='history.back()' style='padding:10px 20px; background:#007bff; 
                        color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                    🔙 Volver a buscar
                </button>"
            );
        }
    }

    // ========================================
    // PASO 4: AGREGAR PRODUCTO A LA PROFORMA
    // ========================================

    public function agregarProductoAProforma($idProducto, $cantidad, $descuento) {
        // Obtener datos del producto
        include_once("controllerProducto.php");
        $objControllerProducto = new controllerProducto();
        $resultadoProducto = $objControllerProducto->obtenerProductoPorId($idProducto);

        if (!$resultadoProducto['success']) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 03 - Producto no encontrado",
                "<button onclick='history.back()' style='padding:10px 20px; background:#007bff; 
                        color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                    🔙 Volver
                </button>"
            );
            return;
        }

        $producto = $resultadoProducto['data'];

        // Validar stock
        if ($cantidad > $producto['STOCK']) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 03 - Cantidad solicitada ($cantidad) excede el stock disponible ({$producto['STOCK']})",
                "<button onclick='history.back()' style='padding:10px 20px; background:#007bff; 
                        color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                    🔙 Volver
                </button>"
            );
            return;
        }

        // Validar descuento
        if ($descuento < 0 || $descuento > 20) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 03 - Descuento inválido. Máximo permitido: 20%",
                "<button onclick='history.back()' style='padding:10px 20px; background:#007bff; 
                        color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                    🔙 Volver
                </button>"
            );
            return;
        }

        // Verificar duplicados en la lista
        $this->nuevaProforma();
        foreach($_SESSION['proforma_ram']['detalles'] as $detalle) {
            if ($detalle['idProducto'] == $idProducto) {
                include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
                $objMensaje = new pantallaMensaje();
                $objMensaje->mensajeShow(
                    1,
                    "ERROR 03 - El producto '{$producto['NOMBRE']}' ya está en la lista. No puede agregarlo nuevamente.",
                    "<button onclick='history.back()' style='padding:10px 20px; background:#007bff;
                            color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                            Volver
                            </button>"
                );
                return;
            }
        }

        // Calcular subtotal con descuento
        $subtotalSinDescuento = $producto['PRECIO'] * $cantidad;
        $montoDescuento = $subtotalSinDescuento * ($descuento / 100);
        $subtotal = $subtotalSinDescuento - $montoDescuento;

        // Agregar a la lista
        $detalle = array(
            'idProducto' => $idProducto,
            'nombre' => $producto['NOMBRE'],
            'precio' => $producto['PRECIO'],
            'cantidad' => $cantidad,
            'descuento' => $descuento,
            'subtotalSinDescuento' => $subtotalSinDescuento,
            'montoDescuento' => $montoDescuento,
            'subtotal' => $subtotal
        );

        $_SESSION['proforma_ram']['detalles'][] = $detalle;
        $this->refrescarTotal();

        // Mensaje de éxito y mostrar proforma
        $_SESSION['mensaje_exito'] = "✅ Producto agregado correctamente";
        $this->mostrarProformaActual();
    }

    // ========================================
    // PASO 5: ELIMINAR PRODUCTO DE LA LISTA
    // ========================================

    public function eliminarProductoDeLista($index) {
        if(isset($_SESSION['proforma_ram']['detalles'][$index])) {
            unset($_SESSION['proforma_ram']['detalles'][$index]);
            $_SESSION['proforma_ram']['detalles'] = array_values($_SESSION['proforma_ram']['detalles']);
            $this->refrescarTotal();

            $_SESSION['mensaje_exito'] = "✅ Producto eliminado correctamente";
        }

        $this->mostrarProformaActual();
    }

    // ========================================
    // PASO 6: BUSCAR Y PROCESAR RECETA ÓPTICA
    // ========================================

    public function buscarYProcesarReceta() {
        $proformaActual = $this->obtenerProformaActual();

        // Validar que haya cliente
        if (empty($proformaActual['cliente'])) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 05 - No hay cliente seleccionado",
                "<button onclick='history.back()' style='padding:10px 20px; background:#007bff; 
                        color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                    🔙 Volver
                </button>"
            );
            return;
        }

        // Buscar receta
        $idCliente = $proformaActual['cliente']['idCliente'];

        include_once(__DIR__ . '/../../models/recetaOp.php');
        $objReceta = new RecetaOp();
        $receta = $objReceta->buscarReceta($idCliente);

        if ($receta) {
            // Receta encontrada - guardar y mostrar
            $_SESSION['proforma_ram']['receta'] = $receta;
            $_SESSION['mensaje_exito'] = "✅ Receta óptica asociada correctamente";
            $this->mostrarProformaActual();
        } else {
            // NO encontrada - mensaje informativo
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                2,
                "ℹ️ NO EXISTE RECETA PARA ESTE CLIENTE",
                "<button onclick='history.back()' style='padding:10px 20px; background:#28a745; 
                        color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                    ▶️ Continuar sin receta
                </button>"
            );
        }
    }

    // ========================================
    // PASO 7: VALIDAR Y MOSTRAR RESUMEN
    // ========================================

    public function validarYMostrarResumen() {
        $proformaActual = $this->obtenerProformaActual();

        // Validar cliente
        if (empty($proformaActual['cliente'])) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 06 - No hay cliente seleccionado",
                "<button onclick='history.back()' style='padding:10px 20px; background:#007bff; 
                        color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold;'>
                    🔙 Volver
                </button>"
            );
            return;
        }

        // Validar productos
        if (empty($proformaActual['detalles']) || count($proformaActual['detalles']) == 0) {
            $this->mostrarProformaActual();
            return;
        }

        // Mostrar resumen
        $receta = isset($proformaActual['receta']) ? $proformaActual['receta'] : null;

        include_once(__DIR__ . "/resumenProforma.php");
        $objResumen = new ResumenProforma();
        $objResumen->resumenProformaShow($proformaActual, $receta);
    }

    // ========================================
    // PASO 8: EMITIR PROFORMA (GUARDAR EN BD)
    // ========================================

    public function emitirProforma() {
        $proformaRam = $this->obtenerProformaActual();

        // Validar cliente
        if(empty($proformaRam['cliente'])) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "❌ ERROR 07 - No hay cliente seleccionado<br><br>
                <div style='background:#f8d7da; padding:15px; border-radius:8px; margin:15px 0;'>
                    <p style='margin:5px 0; color:#721c24;'>Por favor, intente nuevamente.</p>
                </div>",
                "<form action='../../securityModule/getPanel.php' method='POST' style='margin-top:20px;'>
                    <button type='submit' style='padding:12px 30px; background:#007bff; color:white; 
                            border:none; border-radius:5px; cursor:pointer; font-size:1.1em; font-weight:bold;'>
                        🏠 Volver al Panel de Control
                    </button>
                </form>"
            );
            return;
        }

        // Validar productos
        if(empty($proformaRam['detalles'])) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "❌ ERROR 07 - No hay productos en la proforma<br><br>
                <div style='background:#f8d7da; padding:15px; border-radius:8px; margin:15px 0;'>
                    <p style='margin:5px 0; color:#721c24;'>Por favor, intente nuevamente.</p>
                </div>",
                "<form action='../../securityModule/getPanel.php' method='POST' style='margin-top:20px;'>
                    <button type='submit' style='padding:12px 30px; background:#007bff; color:white; 
                            border:none; border-radius:5px; cursor:pointer; font-size:1.1em; font-weight:bold;'>
                        🏠 Volver al Panel de Control
                    </button>
                </form>"
            );
            return;
        }

        // Intentar guardar en BD
        try {
            include_once(__DIR__ . '/../../models/proforma.php');
            $objProformaModel = new proforma();

            $idCliente = $proformaRam['cliente']['idCliente'];
            $total = $proformaRam['total'];
            $detalles = $proformaRam['detalles'];

            $idGenerado = $objProformaModel->guardarProforma($idCliente, $total, $detalles);

            if($idGenerado > 0) {
                // ÉXITO - Limpiar sesión
                unset($_SESSION['proforma_ram']);

                // Mostrar mensaje de éxito
                include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
                $objMensaje = new pantallaMensaje();
                $objMensaje->mensajeShow(
                    3,
                    "✅ PROFORMA GENERADA EXITOSAMENTE<br><br>
                    <div style='background:#d4edda; padding:15px; border-radius:8px; margin:15px 0;'>
                        <p style='margin:5px 0; font-size:1.1em;'><strong>Número de Proforma:</strong> 
                        <span style='color:#155724; font-size:1.3em;'>#$idGenerado</span></p>
                        <p style='margin:5px 0; color:#155724;'>La proforma ha sido registrada correctamente.</p>
                    </div>",
                    "<form action='../../securityModule/getPanel.php' method='POST' style='margin-top:20px;'>
                        <button type='submit' style='padding:12px 30px; background:#007bff; color:white; 
                                border:none; border-radius:5px; cursor:pointer; font-size:1.1em; font-weight:bold;'>
                            🏠 Volver al Panel de Control
                        </button>
                    </form>"
                );
            } else {
                // ERROR AL GUARDAR
                include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
                $objMensaje = new pantallaMensaje();
                $objMensaje->mensajeShow(
                    1,
                    "❌ ERROR 07 - No se pudo guardar la proforma en la base de datos<br><br>
                    <div style='background:#f8d7da; padding:15px; border-radius:8px; margin:15px 0;'>
                        <p style='margin:5px 0; color:#721c24;'>Por favor, intente nuevamente.</p>
                    </div>",
                    "<form action='../../securityModule/getPanel.php' method='POST' style='margin-top:20px;'>
                        <button type='submit' style='padding:12px 30px; background:#007bff; color:white; 
                                border:none; border-radius:5px; cursor:pointer; font-size:1.1em; font-weight:bold;'>
                            🏠 Volver al Panel de Control
                        </button>
                    </form>"
                );
            }

        } catch (Exception $e) {
            // ERROR DE EXCEPCIÓN
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "❌ ERROR 07 - Error en el sistema: " . $e->getMessage() . "<br><br>
                <div style='background:#f8d7da; padding:15px; border-radius:8px; margin:15px 0;'>
                    <p style='margin:5px 0; color:#721c24;'>Por favor, intente nuevamente.</p>
                </div>",
                "<form action='../../securityModule/getPanel.php' method='POST' style='margin-top:20px;'>
                    <button type='submit' style='padding:12px 30px; background:#007bff; color:white; 
                            border:none; border-radius:5px; cursor:pointer; font-size:1.1em; font-weight:bold;'>
                        🏠 Volver al Panel de Control
                    </button>
                </form>"
            );
        }
    }

}
?>

