<?php
include_once(__DIR__ . "/../../shared/formulario.php");

class ventasporConcretar extends formulario
{
    public function ventasporConcretarShow($listaComprobantes, $listaProformas)
    {
        $listaFinal = array_merge($listaComprobantes, $listaProformas);
        $nombreCliente = $listaFinal[0]["CLIENTE_NOMBRE"];
        
        // Calcular totales
        $totalPendientes = count($listaFinal);
        $importeTotal = array_sum(array_column($listaFinal, 'IMPORTE'));

        $this->cabeceraShow(2);

        echo "
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            .container-ventas {
                max-width: 1200px;
                margin: 30px auto;
                padding: 0 20px;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            
            .header-info {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 12px;
                padding: 25px;
                margin-bottom: 30px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
            
            .cliente-info {
                display: flex;
                align-items: center;
                gap: 15px;
                margin-bottom: 20px;
            }
            
            .cliente-label {
                color: #fff;
                font-size: 14px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            
            .cliente-nombre {
                background: rgba(255,255,255,0.95);
                padding: 12px 20px;
                border-radius: 8px;
                font-size: 18px;
                font-weight: 600;
                color: #333;
                border: none;
                flex: 1;
                max-width: 400px;
            }
            
            .stats-row {
                display: flex;
                gap: 20px;
                flex-wrap: wrap;
            }
            
            .stat-card {
                background: rgba(255,255,255,0.15);
                backdrop-filter: blur(10px);
                border-radius: 10px;
                padding: 15px 25px;
                color: white;
                flex: 1;
                min-width: 150px;
            }
            
            .stat-label {
                font-size: 12px;
                opacity: 0.9;
                margin-bottom: 5px;
            }
            
            .stat-value {
                font-size: 24px;
                font-weight: 700;
            }
            
            .content-card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                overflow: hidden;
            }
            
            .card-header {
                background: linear-gradient(to right, #f8f9fa, #e9ecef);
                padding: 20px 25px;
                border-bottom: 2px solid #dee2e6;
            }
            
            .card-title {
                font-size: 20px;
                font-weight: 600;
                color: #2d3748;
                margin: 0;
            }
            
            .table-wrapper {
                overflow-x: auto;
            }
            
            .tabla-ventas {
                width: 100%;
                border-collapse: collapse;
                font-size: 14px;
            }
            
            .tabla-ventas thead {
                background: linear-gradient(to right, #4a5568, #2d3748);
            }
            
            .tabla-ventas th {
                color: white;
                padding: 15px 12px;
                text-align: left;
                font-weight: 600;
                text-transform: uppercase;
                font-size: 12px;
                letter-spacing: 0.5px;
            }
            
            .tabla-ventas td {
                padding: 16px 12px;
                border-bottom: 1px solid #e2e8f0;
                color: #4a5568;
            }
            
            .tabla-ventas tbody tr {
                transition: all 0.2s ease;
            }
            
            .tabla-ventas tbody tr:hover {
                background-color: #f7fafc;
                transform: scale(1.01);
            }
            
            .badge-tipo {
                display: inline-block;
                padding: 6px 14px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            .badge-comprobante {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
            }
            
            .badge-proforma {
                background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                color: white;
            }
            
            .btn-seleccionar {
                padding: 8px 20px;
                background: linear-gradient(135deg, #0099ff 0%, #00c6ff 100%);
                color: white;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                font-weight: 600;
                font-size: 13px;
                transition: all 0.3s ease;
                box-shadow: 0 2px 4px rgba(0,153,255,0.3);
            }
            
            .btn-seleccionar:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0,153,255,0.4);
            }
            
            .btn-seleccionar:active {
                transform: translateY(0);
            }
            
            .importe {
                font-weight: 700;
                color: #2d3748;
                font-size: 15px;
            }
            
            .footer-actions {
                margin-top: 25px;
                padding: 20px 25px;
                background: white;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            }
            
            .btn-regresar {
                padding: 12px 30px;
                background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                font-size: 14px;
                transition: all 0.3s ease;
                box-shadow: 0 3px 8px rgba(0,0,0,0.15);
            }
            
            .btn-regresar:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            }
            
            .text-center {
                text-align: center;
            }
            
            @media (max-width: 768px) {
                .tabla-ventas {
                    font-size: 12px;
                }
                
                .tabla-ventas th,
                .tabla-ventas td {
                    padding: 10px 8px;
                }
                
                .stats-row {
                    flex-direction: column;
                }
            }
        </style>

        <div class='container-ventas'>
            <div class='header-info'>
                <div class='cliente-info'>
                    <span class='cliente-label'>Cliente:</span>
                    <input type='text' value='{$nombreCliente}' readonly class='cliente-nombre'>
                </div>
                
                <div class='stats-row'>
                    <div class='stat-card'>
                        <div class='stat-label'>Total Pendientes</div>
                        <div class='stat-value'>{$totalPendientes}</div>
                    </div>
                    <div class='stat-card'>
                        <div class='stat-label'>Importe Total</div>
                        <div class='stat-value'>S/ " . number_format($importeTotal, 2) . "</div>
                    </div>
                </div>
            </div>

            <div class='content-card'>
                <div class='card-header'>
                    <h3 class='card-title'>📋 Lista de Documentos Pendientes</h3>
                </div>
                
                <div class='table-wrapper'>
                    <table class='tabla-ventas'>
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>N° Documento</th>
                                <th>Cliente</th>
                                <th>Cantidad</th>
                                <th>Fecha Emisión</th>
                                <th>Importe Pendiente</th>
                                <th class='text-center'>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
        ";

        foreach ($listaFinal as $item) {
            $cliente = htmlspecialchars($item["CLIENTE_NOMBRE"]);
            $numero = htmlspecialchars($item["NUMERO"]);
            $cantidad = htmlspecialchars($item["CANTIDAD"]);
            $importe = number_format($item["IMPORTE"], 2);
            $fecha = isset($item["FECHA"]) ? $item["FECHA"] : "----";
            $tipo = htmlspecialchars($item["TIPO"]);
            
            $badgeClass = ($tipo === 'Comprobante') ? 'badge-comprobante' : 'badge-proforma';
            
            echo "
                <tr>
                    <td>
                        <span class='badge-tipo {$badgeClass}'>{$tipo}</span>
                    </td>
                    <td><strong>{$numero}</strong></td>
                    <td>{$cliente}</td>
                    <td>{$cantidad}</td>
                    <td>{$fecha}</td>
                    <td class='importe'>S/ {$importe}</td>
                    <td class='text-center'>
                        <form action='getComprobanteProforma.php' method='post'>
                            <input type='hidden' name='tipo' value='{$tipo}'>
                            <input type='hidden' name='numero' value='{$numero}'>
                            <button type='submit' name='botonSeleccion' class='btn-seleccionar'>
                                Ver Detalle
                            </button>
                        </form>
                    </td>
                </tr>
            ";
        }

        echo "
                        </tbody>
                    </table>
                </div>
            </div>

            <div class='footer-actions'>
                <form action='getBotonRegresar.php' method='post'>
                    <input type='hidden' name='btnRegresar' value='1'>
                    <button type='submit' class='btn-regresar'>
                        ← Regresar
                    </button>
                </form>
            </div>
        </div>
        ";

        $this->piePaginaShow();
    }
}
?>