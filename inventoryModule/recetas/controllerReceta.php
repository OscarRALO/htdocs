<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class controllerReceta {

    // ========== CREAR RECETA ==========

    public function mostrarFormularioNuevo($idCliente) {
        // Obtener datos del cliente
        include_once(__DIR__ . '/../../models/client.php');
        $objCliente = new client();
        $cliente = $objCliente->obtenerPorId($idCliente);

        if ($cliente) {
            include_once("formularioNuevaReceta.php");
            $objForm = new formularioNuevaReceta();
            $objForm->formularioNuevaRecetaShow($cliente);
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR - CLIENTE NO ENCONTRADO",
                "<a href='../../salesModule/clientes/getCliente.php'>Volver</a>"
            );
        }
    }

    public function crearReceta($idCliente, $esfera_od, $cilindro_od, $eje_od,
                                $esfera_oi, $cilindro_oi, $eje_oi) {
        include_once(__DIR__ . '/../../models/recetaOp.php');
        $objReceta = new RecetaOp();

        $resultado = $objReceta->crearReceta($idCliente, $esfera_od, $cilindro_od, $eje_od,
            $esfera_oi, $cilindro_oi, $eje_oi);

        if ($resultado) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                3,
                "RECETA REGISTRADA EXITOSAMENTE",
                "<div style='margin-top:15px;'>
                    <form action='getReceta.php' method='post' style='display:inline; margin-right:10px;'>
                        <input type='hidden' name='idCliente' value='$idCliente'>
                        <input type='hidden' name='btnListarRecetas' value='1'>
                        <button type='submit' style='background:#17a2b8;color:white;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;'>
                            📋 Ver historial
                        </button>
                    </form>
                    <form action='getReceta.php' method='post' style='display:inline;'>
                        <input type='hidden' name='idCliente' value='$idCliente'>
                        <input type='hidden' name='btnNuevaReceta' value='1'>
                        <button type='submit' style='background:#28a745;color:white;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;'>
                            ➕ Agregar otra
                        </button>
                    </form>
                    <a href='../../salesModule/clientes/getCliente.php'>Volver</a>
                        ⬅️ Volver a clientes
                    </a>
                </div>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR AL REGISTRAR RECETA",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }

    // ========== LISTAR RECETAS ==========

    public function listarRecetas($idCliente) {
        include_once(__DIR__ . '/../../models/client.php');
        $objCliente = new client();
        $cliente = $objCliente->obtenerPorId($idCliente);

        include_once(__DIR__ . '/../../models/recetaOp.php');
        $objReceta = new RecetaOp();
        $listaRecetas = $objReceta->listarRecetasPorCliente($idCliente);

        if ($cliente) {
            include_once("formularioListaRecetas.php");
            $objForm = new formularioListaRecetas();
            $objForm->formularioListaRecetasShow($cliente, $listaRecetas);
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR - CLIENTE NO ENCONTRADO",
                "<a href='../../salesModule/clientes/getCliente.php'>Volver</a>"
            );
        }
    }

    // ========== VER DETALLE RECETA ==========

    public function mostrarDetalleReceta($idReceta) {
        include_once(__DIR__ . '/../../models/recetaOp.php');
        $objReceta = new RecetaOp();
        $receta = $objReceta->obtenerPorId($idReceta);

        if ($receta) {
            include_once("formularioDetalleReceta.php");
            $objForm = new formularioDetalleReceta();
            $objForm->formularioDetalleRecetaShow($receta);
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR - RECETA NO ENCONTRADA",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }

    // ========== EDITAR RECETA ==========

    public function mostrarFormularioEditar($idReceta) {
        include_once(__DIR__ . '/../../models/recetaOp.php');
        $objReceta = new RecetaOp();
        $receta = $objReceta->obtenerPorId($idReceta);

        if ($receta) {
            include_once("formularioEditarReceta.php");
            $objForm = new formularioEditarReceta();
            $objForm->formularioEditarRecetaShow($receta);
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR - RECETA NO ENCONTRADA",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }

    public function actualizarReceta($idReceta, $esfera_od, $cilindro_od, $eje_od,
                                     $esfera_oi, $cilindro_oi, $eje_oi) {
        include_once(__DIR__ . '/../../models/recetaOp.php');
        $objReceta = new RecetaOp();

        $resultado = $objReceta->actualizarReceta($idReceta, $esfera_od, $cilindro_od, $eje_od,
            $esfera_oi, $cilindro_oi, $eje_oi);

        if ($resultado) {
            // Obtener idCliente para redireccionar
            $receta = $objReceta->obtenerPorId($idReceta);
            $idCliente = $receta['idCliente'];

            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                3,
                "RECETA ACTUALIZADA EXITOSAMENTE",
                "<form action='getReceta.php' method='post'>
                    <input type='hidden' name='idCliente' value='$idCliente'>
                    <input type='hidden' name='btnListarRecetas' value='1'>
                    <button type='submit' style='background:#17a2b8;color:white;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;'>
                        Ver historial
                    </button>
                </form>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR AL ACTUALIZAR RECETA",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }

    // ========== ELIMINAR RECETA ==========

    public function eliminarReceta($idReceta) {
        include_once(__DIR__ . '/../../models/recetaOp.php');
        $objReceta = new RecetaOp();

        // Obtener idCliente antes de eliminar
        $receta = $objReceta->obtenerPorId($idReceta);
        $idCliente = $receta['idCliente'];

        $resultado = $objReceta->eliminarReceta($idReceta);

        if ($resultado) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                3,
                "RECETA ELIMINADA EXITOSAMENTE",
                "<form action='getReceta.php' method='post'>
                    <input type='hidden' name='idCliente' value='$idCliente'>
                    <input type='hidden' name='btnListarRecetas' value='1'>
                    <button type='submit' style='background:#17a2b8;color:white;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;'>
                        Ver historial
                    </button>
                </form>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR AL ELIMINAR RECETA",
                "<button onclick='history.back()' style='padding:8px 15px; cursor:pointer;'>Volver</button>"
            );
        }
    }
}
?>