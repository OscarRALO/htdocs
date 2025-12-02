<?php

include_once(__DIR__ . "/../../shared/formulario.php");

class comprobantePago extends formulario
{
    public function comprobantePagoShow($datosDocumento,$tipo)
    {
        $cabecera = $datosDocumento['cabecera'];
        $detalle = $datosDocumento['detalle'];
        $totales = $datosDocumento['totales'];
        
        $this->cabeceraShow(2);
?>
        <style>
            .container-pago {
                max-width: 1200px;
                margin: 30px auto;
                padding: 30px;
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            
            .header-pago {
                text-align: center;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 20px;
            }
            
            .header-pago h2 {
                margin: 0;
                font-size: 24px;
                font-weight: 600;
            }
            
            .tipo-documento {
                background: #f8f9fa;
                padding: 15px;
                border-radius: 8px;
                margin-bottom: 20px;
                border-left: 4px solid #667eea;
            }
            
            .tipo-documento h3 {
                margin: 0;
                color: #2d3748;
                font-size: 18px;
            }
            
            .tabla-info {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 25px;
                table-layout: fixed;
            }
            
            .tabla-info th,
            .tabla-info td {
                padding: 12px;
                text-align: left;
                border: 1px solid #e2e8f0;
            }
            
            .tabla-info th {
                background: #4a5568;
                color: white;
                font-weight: 600;
                font-size: 13px;
            }
            
            .tabla-info tbody tr:hover {
                background-color: #f7fafc;
            }
            
            .seccion-titulo {
                font-weight: 600;
                font-size: 16px;
                margin: 25px 0 10px 0;
                color: #2d3748;
            }
            
            .tabla-detalle {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 25px;
                font-size: 14px;
                table-layout: auto;
            }
            
            .tabla-detalle th {
                background: linear-gradient(to right, #4a5568, #2d3748);
                color: white;
                padding: 12px 10px;
                text-align: left;
                font-weight: 600;
                font-size: 12px;
            }
            
            .tabla-detalle td {
                padding: 10px;
                border: 1px solid #e2e8f0;
            }
            
            .tabla-detalle tbody tr:hover {
                background-color: #f7fafc;
            }
            
            .resumen-pago {
                float: right;
                width: 45%;
                background: #f8f9fa;
                padding: 20px;
                border-radius: 8px;
                border: 2px solid #e2e8f0;
            }
            
            .resumen-pago p {
                display: flex;
                justify-content: space-between;
                margin: 10px 0;
                font-size: 15px;
            }
            
            .resumen-pago h3 {
                border-top: 2px solid #2d3748;
                padding-top: 15px;
                margin-top: 15px;
                display: flex;
                justify-content: space-between;
                font-size: 18px;
            }
            
            .total-destacado {
                color: #e53e3e;
                font-weight: 700;
            }
            
            .formulario-pago {
                float: left;
                width: 50%;
                padding-right: 20px;
            }
            
            .form-group {
                margin-bottom: 20px;
            }
            
            .form-group label {
                display: block;
                margin-bottom: 8px;
                font-weight: 600;
                color: #2d3748;
                font-size: 14px;
            }
            
            .form-group select,
            .form-group input[type="text"],
            .form-group input[type="date"] {
                width: 100%;
                padding: 10px;
                border: 2px solid #e2e8f0;
                border-radius: 6px;
                font-size: 14px;
                transition: border-color 0.3s;
            }
            
            .form-group select:focus,
            .form-group input[type="text"]:focus,
            .form-group input[type="date"]:focus {
                outline: none;
                border-color: #667eea;
            }
            
            .botones-accion {
                margin-top: 30px;
                display: flex;
                gap: 15px;
            }
            
            .btn-cancelar {
                padding: 12px 25px;
                background: #f7fafc;
                border: 2px solid #cbd5e0;
                color: #2d3748;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                font-size: 14px;
                transition: all 0.3s;
            }
            
            .btn-cancelar:hover {
                background: #e2e8f0;
                border-color: #a0aec0;
            }
            
            .btn-emitir {
                padding: 12px 25px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                font-size: 14px;
                transition: all 0.3s;
                box-shadow: 0 3px 8px rgba(102, 126, 234, 0.3);
            }
            
            .btn-emitir:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            }
            
            .clearfix {
                clear: both;
            }
        </style>

        <div class='container-pago'>
            <div class='header-pago'>
                <h2>💳 Comprobante de Pago</h2>
            </div>
            
            <div class='tipo-documento'>
                <h3>Tipo: <?php echo htmlspecialchars($tipo); ?> (N° <?php echo htmlspecialchars($cabecera['numero']); ?>)</h3>
            </div>
            
            <table class='tabla-info'>
                <thead>
                    <tr>
                        <th>N° Documento</th>
                        <th>Cliente</th>
                        <th>DNI</th>
                        <th>Fecha Emisión</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($cabecera['numero']); ?></strong></td>
                        <td><?php echo htmlspecialchars($cabecera['cliente_nombre']); ?></td>
                        <td><?php echo htmlspecialchars($cabecera['cliente_dni']); ?></td>                    
                        <td><?php echo htmlspecialchars($cabecera['fecha_emision']); ?></td>
                    </tr>
                </tbody>
            </table>
            
            <div class='seccion-titulo'>📦 Detalle de Productos:</div>
            <table class='tabla-detalle'>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalle as $item) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['codigo_producto']); ?></td>
                        <td><?php echo htmlspecialchars($item['nombre_producto']); ?></td>
                        <td><?php echo htmlspecialchars($item['cantidad']); ?></td>
                        <td>S/ <?php echo number_format($item['precioUnitario'], 2); ?></td>
                        <td><strong>S/ <?php echo number_format($item['subtotal_linea'], 2); ?></strong></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <!-- Formulario para Emitir Pago -->
            <form id='formEmitirPago' action='getBtnEmitir.php' method='post'>
                <input type='hidden' name='doc_id' value='<?php echo htmlspecialchars($cabecera['id_documento']); ?>'>
                <input type='hidden' name='doc_tipo' value='<?php echo htmlspecialchars($tipo); ?>'>
                <input type='hidden' name='total_a_pagar' value='<?php echo htmlspecialchars($totales['total_a_pagar']); ?>'>
                <input type='hidden' name='id_cliente' value='<?php echo htmlspecialchars($cabecera['id_cliente']); ?>'>

                <div class='resumen-pago'>
                    <p><span>Sub total:</span> <span>S/ <?php echo number_format($totales['subtotal'], 2); ?></span></p>
                    <p><span>Descuento total:</span> <span>S/ <?php echo number_format($totales['descuento_total'], 2); ?></span></p>
                    <p><span>IGV (18%):</span> <span>S/ <?php echo number_format($totales['igv'], 2); ?></span></p>
                    <p><span>Adelanto:</span> <span>S/ <?php echo number_format($totales['adelanto'] ?? 0, 2); ?></span></p>
                    <p><span>Resta (Pendiente):</span> <span>S/ <?php echo number_format($totales['resta_pendiente'], 2); ?></span></p>
                    <h3>
                        <span>Total a pagar:</span> 
                        <span class='total-destacado'>S/ <?php echo number_format($totales['total_a_pagar'], 2); ?></span>
                    </h3>
                </div>
                
                <div class='formulario-pago'>
                    <div class='form-group'>
                        <label for='tipo_comprobante'>Tipo de Comprobante: *</label>
                        <select name='tipo_comprobante' id='tipo_comprobante' required>
                            <option value=''>--- Seleccione tipo ---</option>
                            <option value='1'>📄 Boleta</option>
                            <option value='2'>📋 Factura</option>
                        </select>
                    </div>

                    <div class='form-group'>
                        <label for='fecha_garantia'>Fecha de Garantía: *</label>
                        <input type='date' name='fecha_garantia' id='fecha_garantia' required>
                    </div>
                    
                    <div class='form-group'>
                        <label for='metodo_pago'>Tipo de método de pago: *</label>
                        <select name='metodo_pago' id='metodo_pago' required>
                            <option value=''>--- Seleccione método ---</option>
                            <option value='1'>💵 Efectivo</option>
                            <option value='2'>💳 Crédito</option>
                            <option value='3'>📱 Yape</option>
                        </select>
                    </div>
                    
                    <div class='form-group'>
                        <label for='estado_final'>Estado: *</label>
                        <select name='estado_final' id='estado_final' required>
                            <option value='C'>✅ Cancelado</option>
                            <option value='A'>📄 Adelantado</option>
                        </select>
                    </div>
                </div>
            </form>
            
            <!-- Formulario separado para Cancelar -->
            <div class='clearfix'></div>
            
            <div class='botones-accion' style='margin-top: 30px;'>
                <form action='getBtnCancelar.php' method='post' style='display:inline-block;'>
                    <button type='submit' name='btnCancelar' value='1' class='btn-cancelar'>
                        ← Cancelar
                    </button>
                </form>

                <button type='submit' name='btnEmitirPago' value='1' form='formEmitirPago' class='btn-emitir'>
                    ✓ Emitir comprobante de pago
                </button>
            </div>
        </div>
<?php
        $this->piePaginaShow();
    }
}
?>