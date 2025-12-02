<?php

include_once(__DIR__ . "/../../shared/formulario.php");

class comprobanteAdelantado extends formulario
{
    public function comprobanteAdelantadoShow($datosDocumento)
    {
        $cabecera = $datosDocumento['cabecera'];
        $detalle = $datosDocumento['detalle'];
        $totales = $datosDocumento['totales'];
        $pago_registrado = $datosDocumento['pago']; // Info del pago ya registrado
        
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
                background: #fff3cd;
                padding: 15px;
                border-radius: 8px;
                margin-bottom: 20px;
                border-left: 4px solid #ffc107;
            }
            
            .tipo-documento h3 {
                margin: 0;
                color: #856404;
                font-size: 18px;
            }
            
            .badge-adelantado {
                background: #ffc107;
                color: #856404;
                padding: 5px 15px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 700;
                margin-left: 10px;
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
            
            .info-pago-previo {
                background: #e7f3ff;
                padding: 15px;
                border-radius: 8px;
                border-left: 4px solid #0066cc;
                margin-bottom: 20px;
            }
            
            .info-pago-previo h4 {
                margin: 0 0 10px 0;
                color: #004085;
            }
            
            .info-pago-previo p {
                margin: 5px 0;
                color: #004085;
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
            
            .form-group input[type="text"] {
                width: 100%;
                padding: 10px;
                border: 2px solid #e2e8f0;
                border-radius: 6px;
                font-size: 14px;
                background: #f7fafc;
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
            
            .btn-completar {
                padding: 12px 25px;
                background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                font-size: 14px;
                transition: all 0.3s;
                box-shadow: 0 3px 8px rgba(72, 187, 120, 0.3);
            }
            
            .btn-completar:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(72, 187, 120, 0.4);
            }
            
            .clearfix {
                clear: both;
            }
        </style>

        <div class='container-pago'>
            <div class='header-pago'>
                <h2>💳 Completar Pago de Comprobante</h2>
            </div>
            
            <div class='tipo-documento'>
                <h3>
                    Comprobante N° <?php echo htmlspecialchars($cabecera['numero']); ?>
                    <span class='badge-adelantado'>ADELANTADO</span>
                </h3>
            </div>

            <!-- Información del pago anterior -->
            <div class='info-pago-previo'>
                <h4>📊 Información del Adelanto Registrado:</h4>
                <p><strong>Método de pago anterior:</strong> <?php echo htmlspecialchars($pago_registrado['metodo_nombre']); ?></p>
                <p><strong>Monto adelantado:</strong> S/ <?php echo number_format($pago_registrado['monto_adelantado'], 2); ?></p>
             <!--    <p><strong>Fecha del adelanto:</strong> <?php echo htmlspecialchars($pago_registrado['fecha_pago']); ?></p>-->
            </div>
            
            <table class='tabla-info'>
                <thead>
                    <tr>
                        <th>N° Comprobante</th>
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
                        <th>Precio/U</th>
                     <!--   <th>Descuento</th>-->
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
                      <!--  <td>S/ <?php echo number_format($item['descuento'], 2); ?></td>-->
                        <td><strong>S/ <?php echo number_format($item['subtotal_linea'], 2); ?></strong></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <!-- Formulario para Completar Pago -->
            <form id='formCompletarPago' action='getBtnCompletarPago.php' method='post'>
                <input type='hidden' name='id_comprobante' value='<?php echo htmlspecialchars($cabecera['id_documento']); ?>'>
                <input type='hidden' name='numero_comprobante' value='<?php echo htmlspecialchars($cabecera['numero']); ?>'>

                <div class='resumen-pago'>
                    <p><span>Sub total:</span> <span>S/ <?php echo number_format($totales['subtotal'], 2); ?></span></p>
                    <p><span>Descuento total:</span> <span>S/ <?php echo number_format($totales['descuento_total'], 2); ?></span></p>
                    <p><span>IGV (18%):</span> <span>S/ <?php echo number_format($totales['igv'], 2); ?></span></p>
                    <p><span>Adelanto:</span> <span>S/ <?php echo number_format($totales['adelanto'], 2); ?></span></p>
                    <p><span>Resta (Pendiente):</span> <span>S/ <?php echo number_format($totales['resta_pendiente'], 2); ?></span></p>
                    <h3>
                        <span>Total a pagar:</span> 
                        <span class='total-destacado'>S/ <?php echo number_format($totales['total_a_pagar'], 2); ?></span>
                    </h3>
                </div>
                
                <div class='formulario-pago'>
                    <div class='form-group'>
                        <label for='metodo_pago'>Método de pago registrado:</label>
                        <input type='text' id='metodo_pago' value='<?php echo htmlspecialchars($pago_registrado['metodo_nombre']); ?>' readonly>
                    </div>
                    
                    <div class='form-group'>
                        <label for='num_comprobante'>Número de comprobante:</label>
                        <input type='text' id='num_comprobante' value='<?php echo htmlspecialchars($cabecera['numero']); ?>' readonly>
                    </div>
                </div>
            </form>
            
            <div class='clearfix'></div>
            
            <div class='botones-accion' style='margin-top: 30px;'>
                <form action='getBtnCancelar.php' method='post' style='display:inline-block;'>
                    <button type='submit' name='btnCancelar' value='1' class='btn-cancelar'>
                        ← Cancelar
                    </button>
                </form>

                <button type='submit' name='btnCompletarPago' value='1' form='formCompletarPago' class='btn-completar'>
                    ✓ Completar pago
                    </button>
            </div>
        </div>
<?php
        $this->piePaginaShow();
    }
}
?>