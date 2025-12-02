<?php

class controlComprobante {

    public function buscarComprobantesPorDni($dni) {
        //COMPROBANTES
        include_once(__DIR__ . "/../../models/comprobante.php");
        $objComprob = new comprobante();
        $listaComprobantes = $objComprob->obtenerComprobantesPorDNI($dni);
        $_SESSION['listaComprobantes'] = $listaComprobantes;
        //======== PROFORMAS
        include_once(__DIR__ . "/../../models/proforma.php");
        $objProforma= new proforma();
        $listaProformas = $objProforma->obtenerProformasPorDNI($dni);
        $_SESSION['listaProformas'] = $listaProformas;   
        //======================================
        if (($listaComprobantes == NULL or count($listaComprobantes) == 0) and ($listaProformas == NULL or count($listaProformas) == 0) ) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "Comprobante y proforma no encontrado",
                "<form action='getEnlaceComprobante.php' method='post' style='display:inline'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver</button>
                 </form>"
            );
        } 
        else {
            include_once("ventasporConcretar.php");
            $vista = new ventasporConcretar();
            $vista->ventasporConcretarShow($listaComprobantes, $listaProformas);
        }  
    } 

    public function seleccionarDocumento($tipo, $numero) {
        $datosDocumento = null;
        
        // 1. Determinar el modelo y obtener los datos completos
        if ($tipo === 'Comprobante') {
            include_once(__DIR__ . "/../../models/comprobante.php");
            $objModelo = new comprobante();
            
            // Primero verificar el estado del comprobante
            $estadoComprobante = $objModelo->obtenerEstadoComprobante($numero);
            
            if ($estadoComprobante === 'A') {
                // Es un comprobante ADELANTADO, mostrar vista especial
                $datosDocumento = $objModelo->obtenerDetalleCompletoComprobanteAdelantado($numero);
                
                if ($datosDocumento === NULL || empty($datosDocumento)) {
                    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
                    $objMensaje = new pantallaMensaje();
                    $objMensaje->mensajeShow(
                        1, 
                        "ERROR: El comprobante N°$numero no fue encontrado.", 
                        "<a href='getEnlaceComprobante.php'>Volver a la lista</a>"
                    );
                } else {
                    include_once("comprobanteAdelantado.php"); 
                    $vistaAdelantado = new comprobanteAdelantado();
                    $vistaAdelantado->comprobanteAdelantadoShow($datosDocumento);
                }
                return;
            }
            
            // Si no es adelantado, obtener datos normales
            $datosDocumento = $objModelo->obtenerDetalleCompletoPorNumero($numero); 
        } 
        else if ($tipo === 'Proforma') {
            include_once(__DIR__ . "/../../models/proforma.php");
            $objModelo = new proforma();
            $datosDocumento = $objModelo->obtenerDetalleCompletoPorNumero($numero); 
        }
        
        // 2. Validar que se encontraron los datos
        $this->validarDatosDocumento($datosDocumento,$tipo,$numero);
    }

    public function validarDatosDocumento($datosDocumento,$tipo,$numero){
         if ($datosDocumento === NULL || empty($datosDocumento)) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1, 
                "ERROR: El documento $tipo N°$numero no tiene detalles o no fue encontrado.", 
                "<a href='getEnlaceComprobante.php'>Volver a la lista</a>"
            );
        } 
        else {
            include_once("ComprobantePago.php"); 
            $vistaPago = new ComprobantePago();
            $vistaPago->ComprobantePagoShow($datosDocumento, $tipo);
        }
    }

    public function emitirComprobante($doc_id, $doc_tipo, $metodo_pago, $estado_final, $total_a_pagar, $tipo_comprobante, $fecha_garantia, $id_cliente) {
        
        include_once(__DIR__ . '/../../models/comprobante.php');
        $objComprobante = new comprobante();
        
        // Primero insertar el pago y obtener su ID
        $id_pago = $objComprobante->registrarPago($metodo_pago, $total_a_pagar);
        
        if ($id_pago === NULL || $id_pago <= 0) {
            // Error al registrar el pago
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 03 - No se pudo registrar el pago",
                "<form action='getBtnCancelar.php' method='post' style='display:inline'>
                    <input type='hidden' name='btnCancelar' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a intentar</button>
                 </form>"
            );
        } else {
            
            // Si el documento es una PROFORMA, crear un nuevo COMPROBANTE
            if ($doc_tipo === 'Proforma') {
                
                // Generar número de comprobante automático
                $numero_comprobante = $objComprobante->generarNumeroComprobante($tipo_comprobante);
                
                // Insertar nuevo comprobante
                $resultado = $objComprobante->insertarComprobante(
                    $tipo_comprobante,
                    $doc_id, // id_proforma
                    $id_pago,
                    $numero_comprobante,
                    $fecha_garantia,
                    $estado_final
                );
                
                if ($resultado) {
                    // Actualizar estado de la proforma a "PROCESADA" o "COMPLETADA"
                    include_once(__DIR__ . '/../../models/proforma.php');
                    $objProforma = new proforma();
                    $objProforma->actualizarEstado($doc_id, 'PROCESADA');
                    
                    // Éxito
                    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
                    $objMensaje = new pantallaMensaje();
                    $objMensaje->mensajeShow(
                        2,
                        "✓ Comprobante emitido correctamente",
                        "Número de comprobante: <strong>$numero_comprobante</strong><br><br>
                        <form action='getEnlaceComprobante.php' method='post' style='display:inline'>
                            <input type='hidden' name='botonEnlace' value='1'>
                            <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver al panel</button>
                         </form>"
                    );
                } else {
                    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
                    $objMensaje = new pantallaMensaje();
                    $objMensaje->mensajeShow(
                        1,
                        "ERROR 04 - No se pudo crear el comprobante",
                        "<form action='getBtnCancelar.php' method='post' style='display:inline'>
                            <input type='hidden' name='btnCancelar' value='1'>
                            <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a intentar</button>
                         </form>"
                    );
                }
                
            } else {
                // Si es un COMPROBANTE existente, solo actualizar
                $resultado = $objComprobante->actualizarEstadoYPago($doc_id, $estado_final, $id_pago);
                
                if ($resultado) {
                    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
                    $objMensaje = new pantallaMensaje();
                    $objMensaje->mensajeShow(
                        2,
                        "✓ Comprobante actualizado correctamente",
                        "<form action='getEnlaceComprobante.php' method='post' style='display:inline'>
                            <input type='hidden' name='botonEnlace' value='1'>
                            <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver al panel</button>
                         </form>"
                    );
                } else {
                    include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
                    $objMensaje = new pantallaMensaje();
                    $objMensaje->mensajeShow(
                        1,
                        "ERROR 04 - No se pudo actualizar el comprobante",
                        "<form action='getBtnCancelar.php' method='post' style='display:inline'>
                            <input type='hidden' name='btnCancelar' value='1'>
                            <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a intentar</button>
                         </form>"
                    );
                }
            }
        }
    }

    public function completarPagoComprobante($id_comprobante, $numero_comprobante) {
        
        include_once(__DIR__ . '/../../models/comprobante.php');
        $objComprobante = new comprobante();
        
        // Actualizar estado de A (Adelantado) a C (Cancelado)
        $resultado = $objComprobante->completarPago($id_comprobante);
        
        if ($resultado) {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                2,
                "✓ Pago completado exitosamente",
                "El comprobante <strong>$numero_comprobante</strong> ha sido marcado como CANCELADO.<br><br>
                <form action='getEnlaceComprobante.php' method='post' style='display:inline'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver al panel</button>
                 </form>"
            );
        } else {
            include_once(__DIR__ . "/../../shared/pantallaMensaje.php");
            $objMensaje = new pantallaMensaje();
            $objMensaje->mensajeShow(
                1,
                "ERROR 05 - No se pudo completar el pago",
                "<form action='getBtnCancelar.php' method='post' style='display:inline'>
                    <input type='hidden' name='btnCancelar' value='1'>
                    <button type='submit' class='btn-link' style='background:none;border:none;color:#06c;padding:0;cursor:pointer;'>Volver a intentar</button>
                 </form>"
            );
        }
    }
}
?>