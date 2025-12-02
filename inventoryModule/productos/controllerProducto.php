<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class controllerProducto {

    // ========== PUNTO DE ENTRADA ==========

    public function iniciarGestionProductos() {
            $this->listarProductos();
        }

    // ========== LISTAR PRODUCTOS ==========

    public function listarProductos() {
        include_once(__DIR__ . '/../../models/product.php');
        $objProducto = new Product();
        $listaProductos = $objProducto->listarProducto();

        include_once("formularioListaProducto.php");
        $objForm = new formularioListaProducto();
        $objForm->formularioListaProductoShow($listaProductos);
    }

    // ========== BUSCAR PRODUCTOS ==========

    public function buscarProductos($nombreProducto) {
        include_once(__DIR__ . '/../../models/product.php');
        $objProducto = new Product();
        $listaProductos = $objProducto->buscarProducto($nombreProducto);

        if (empty($listaProductos)) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                2,
                "No se encontraron productos con: '$nombreProducto'",
                "<form action='getProducto.php' method='post'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver</button>
                </form>"
            );
        } else {
            include_once("formularioListaProducto.php");
            $objForm = new formularioListaProducto();
            $objForm->formularioListaProductoShow($listaProductos, $nombreProducto);
        }
    }

    // ========== CREAR PRODUCTO ==========

    public function mostrarFormularioNuevo() {
        include_once("formularioNuevoProducto.php");
        $objForm = new formularioNuevoProducto();
        $objForm->formularioNuevoProductoShow();
    }

    public function crearProducto($nombre, $precio, $stock) {
        include_once(__DIR__ . '/../../models/product.php');
        $objProducto = new Product();

        $resultado = $objProducto->crearProducto($nombre, $precio, $stock);

        if ($resultado) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                3,
                "PRODUCTO CREADO EXITOSAMENTE",
                "<form action='getProducto.php' method='post'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a la lista</button>
                </form>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR AL CREAR PRODUCTO",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }

    // ========== EDITAR PRODUCTO ==========

    public function mostrarFormularioEditar($idProducto) {
        include_once(__DIR__ . '/../../models/product.php');
        $objProducto = new Product();
        $producto = $objProducto->obtenerPorId($idProducto);

        if ($producto) {
            include_once("formularioEditarProducto.php");
            $objForm = new formularioEditarProducto();
            $objForm->formularioEditarProductoShow($producto);
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR - PRODUCTO NO ENCONTRADO",
                "<form action='getProducto.php' method='post'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver</button>
                </form>"
            );
        }
    }

    public function actualizarProducto($idProducto, $nombre, $precio, $stock) {
        include_once(__DIR__ . '/../../models/product.php');
        $objProducto = new Product();

        $resultado = $objProducto->editarProducto($idProducto, $nombre, $precio, $stock);

        if ($resultado) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                3,
                "PRODUCTO ACTUALIZADO EXITOSAMENTE",
                "<form action='getProducto.php' method='post'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a la lista</button>
                </form>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR AL ACTUALIZAR PRODUCTO",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }

    // ========== ELIMINAR PRODUCTO ==========

    public function eliminarProducto($idProducto) {
        include_once(__DIR__ . '/../../models/product.php');
        $objProducto = new Product();

        $resultado = $objProducto->eliminarProducto($idProducto);

        if ($resultado) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                3,
                "PRODUCTO ELIMINADO EXITOSAMENTE",
                "<form action='getProducto.php' method='post'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a la lista</button>
                </form>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR AL ELIMINAR PRODUCTO",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }
}
?>