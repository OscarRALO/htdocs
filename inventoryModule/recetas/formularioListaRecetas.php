<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioListaRecetas extends formulario {
    public function formularioListaRecetasShow($cliente, $listaRecetas) {
        $this->cabeceraShow(2);

        $idCliente = htmlspecialchars($cliente['idCliente']);
        $dni = htmlspecialchars($cliente['dni']);
        $nombres = htmlspecialchars($cliente['nombres']);
        ?>
        <div style='width:95%; margin:20px auto;'>
            <h2 style='text-align:center; color:#0056b3;'>📋 HISTORIAL DE RECETAS</h2>

            <!-- INFO CLIENTE -->
            <div style='background:#e7f3ff; padding:15px; border-radius:8px; margin-bottom:20px; border-left:4px solid #007bff;'>
                <strong>Cliente:</strong> <?php echo $nombres; ?> | <strong>DNI:</strong> <?php echo $dni; ?>
            </div>

            <!-- BOTÓN AGREGAR NUEVA -->
            <div style='margin-bottom:20px; text-align:right;'>
                <form action='getReceta.php' method='POST' style='display:inline;'>
                    <input type='hidden' name='idCliente' value='<?php echo $idCliente; ?>'>
                    <button type='submit' name='btnNuevaReceta'
                            style='padding:12px 25px; background:#28a745; color:white;
                            border:none; border-radius:6px; cursor:pointer; font-weight:bold;'>
                        ➕ AGREGAR NUEVA RECETA
                    </button>
                </form>
            </div>

            <!-- TABLA DE RECETAS -->
            <table border='1' cellspacing='0' cellpadding='12'
                   style='width:100%; border-collapse:collapse; background:white; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>

                <thead>
                <tr style='background:#0056b3; color:white; font-weight:bold;'>
                    <td style='text-align:center;'>Nº</td>
                    <td style='text-align:center;'>FECHA</td>
                    <td>OJO DERECHO (OD)</td>
                    <td>OJO IZQUIERDO (OI)</td>
                    <td style='text-align:center;'>ACCIONES</td>
                </tr>
                </thead>

                <tbody>
                <?php
                if (!empty($listaRecetas)):
                    $contador = count($listaRecetas);
                    foreach($listaRecetas as $receta):
                        $idReceta = htmlspecialchars($receta['idReceta']);
                        $fecha = htmlspecialchars($receta['fechaReceta']);

                        // OD
                        $od = [];
                        if (!empty($receta['esfera_od'])) $od[] = "Esf: " . $receta['esfera_od'];
                        if (!empty($receta['cilindro_od'])) $od[] = "Cil: " . $receta['cilindro_od'];
                        if (!empty($receta['eje_od'])) $od[] = "Eje: " . $receta['eje_od'];
                        $textoOD = !empty($od) ? implode(" | ", $od) : "Sin datos";

                        // OI
                        $oi = [];
                        if (!empty($receta['esfera_oi'])) $oi[] = "Esf: " . $receta['esfera_oi'];
                        if (!empty($receta['cilindro_oi'])) $oi[] = "Cil: " . $receta['cilindro_oi'];
                        if (!empty($receta['eje_oi'])) $oi[] = "Eje: " . $receta['eje_oi'];
                        $textoOI = !empty($oi) ? implode(" | ", $oi) : "Sin datos";

                        // Resaltar la más reciente
                        $esReciente = ($contador == count($listaRecetas));
                        $bgColor = $esReciente ? '#d4edda' : 'white';
                        ?>
                        <tr style='background:<?php echo $bgColor; ?>; border-bottom:1px solid #e0e0e0;'>
                            <td style='text-align:center; font-weight:bold;'>
                                <?php echo $contador; ?>
                                <?php if ($esReciente): ?>
                                    <br><small style='color:#28a745;'>★ Reciente</small>
                                <?php endif; ?>
                            </td>
                            <td style='text-align:center;'>
                                <?php echo date('d/m/Y', strtotime($fecha)); ?>
                            </td>
                            <td><?php echo $textoOD; ?></td>
                            <td><?php echo $textoOI; ?></td>
                            <td style='text-align:center;'>
                                <form action='getReceta.php' method='POST' style='display:inline; margin:0 5px;'>
                                    <input type='hidden' name='idReceta' value='<?php echo $idReceta; ?>'>
                                    <button type='submit' name='btnVerReceta'
                                            style='background:#17a2b8; color:white; border:none;
                                                padding:6px 12px; cursor:pointer; border-radius:4px;'>
                                        👁️ Ver
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php
                        $contador--;
                    endforeach;
                else:
                    ?>
                    <tr>
                        <td colspan='5' style='text-align:center; padding:40px; color:#999; font-style:italic;'>
                            ℹ️ No hay recetas registradas para este cliente.
                            <br><br>
                            <form action='getReceta.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='idCliente' value='<?php echo $idCliente; ?>'>
                                <button type='submit' name='btnNuevaReceta'
                                        style='background:#28a745; color:white; border:none;
                                            padding:10px 20px; cursor:pointer; border-radius:4px; font-weight:bold;'>
                                    ➕ AGREGAR PRIMERA RECETA
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

            <!-- VOLVER -->
            <div style='margin-top:30px; text-align:center;'>
                <form action='../../salesModule/clientes/getCliente.php' method='POST'>
                    <input type='hidden' name='txtDni' value='<?php echo $dni; ?>'>
                    <input type='hidden' name='btnBuscarCliente' value='1'>
                    <button type='submit'
                            style='padding:12px 30px; background:#6c757d; color:white;
                            border:none; border-radius:6px; cursor:pointer; font-size:1rem;'>
                        ⬅️ Volver a datos del cliente
                    </button>
                </form>
            </div>
        </div>

        <?php
        $this->piePaginaShow();
    }
}
?>