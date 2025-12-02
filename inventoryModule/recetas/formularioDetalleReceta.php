<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioDetalleReceta extends formulario {
    public function formularioDetalleRecetaShow($receta) {
        $this->cabeceraShow(2);

        $idReceta = htmlspecialchars($receta['idReceta']);
        $idCliente = htmlspecialchars($receta['idCliente']);
        $fecha = htmlspecialchars($receta['fechaReceta']);
        $nombreCliente = htmlspecialchars($receta['nombreCliente'] ?? 'Cliente');

        $esfera_od = htmlspecialchars($receta['esfera_od'] ?? '--');
        $cilindro_od = htmlspecialchars($receta['cilindro_od'] ?? '--');
        $eje_od = htmlspecialchars($receta['eje_od'] ?? '--');

        $esfera_oi = htmlspecialchars($receta['esfera_oi'] ?? '--');
        $cilindro_oi = htmlspecialchars($receta['cilindro_oi'] ?? '--');
        $eje_oi = htmlspecialchars($receta['eje_oi'] ?? '--');
        ?>
        <div style='width:90%; max-width:700px; margin:20px auto;'>
            <h2 style='text-align:center; color:#0056b3;'>📄 DETALLE DE RECETA</h2>

            <!-- INFO GENERAL -->
            <div style='background:#e7f3ff; padding:15px; border-radius:8px; margin-bottom:20px; border-left:4px solid #007bff;'>
                <strong>Cliente:</strong> <?php echo $nombreCliente; ?><br>
                <strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($fecha)); ?>
            </div>

            <!-- MEDIDAS -->
            <div style='background:white; padding:25px; border-radius:8px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>

                <!-- OJO DERECHO -->
                <div style='margin-bottom:25px; padding-bottom:20px; border-bottom:2px solid #28a745;'>
                    <h3 style='margin-top:0; color:#28a745;'>👁️ OJO DERECHO (OD)</h3>
                    <table style='width:100%;'>
                        <tr>
                            <td style='padding:8px 0; width:30%; font-weight:bold;'>Esfera:</td>
                            <td style='padding:8px 0; font-size:1.2em;'><?php echo $esfera_od; ?></td>
                        </tr>
                        <tr>
                            <td style='padding:8px 0; font-weight:bold;'>Cilindro:</td>
                            <td style='padding:8px 0; font-size:1.2em;'><?php echo $cilindro_od; ?></td>
                        </tr>
                        <tr>
                            <td style='padding:8px 0; font-weight:bold;'>Eje:</td>
                            <td style='padding:8px 0; font-size:1.2em;'><?php echo $eje_od; ?>°</td>
                        </tr>
                    </table>
                </div>

                <!-- OJO IZQUIERDO -->
                <div>
                    <h3 style='margin-top:0; color:#dc3545;'>👁️ OJO IZQUIERDO (OI)</h3>
                    <table style='width:100%;'>
                        <tr>
                            <td style='padding:8px 0; width:30%; font-weight:bold;'>Esfera:</td>
                            <td style='padding:8px 0; font-size:1.2em;'><?php echo $esfera_oi; ?></td>
                        </tr>
                        <tr>
                            <td style='padding:8px 0; font-weight:bold;'>Cilindro:</td>
                            <td style='padding:8px 0; font-size:1.2em;'><?php echo $cilindro_oi; ?></td>
                        </tr>
                        <tr>
                            <td style='padding:8px 0; font-weight:bold;'>Eje:</td>
                            <td style='padding:8px 0; font-size:1.2em;'><?php echo $eje_oi; ?>°</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- BOTONES DE ACCIÓN -->
            <div style='text-align:center;'>
                <form action='getReceta.php' method='POST' style='display:inline; margin:0 5px;'>
                    <input type='hidden' name='idReceta' value='<?php echo $idReceta; ?>'>
                    <button type='submit' name='btnEditarReceta'
                            style='padding:12px 25px; background:#007bff; color:white;
                            border:none; border-radius:6px; cursor:pointer; font-weight:bold;'>
                        ✏️ EDITAR
                    </button>
                </form>

                <form action='getReceta.php' method='POST' style='display:inline; margin:0 5px;'
                      onsubmit="return confirm('¿Está seguro de eliminar esta receta?');">
                    <input type='hidden' name='idReceta' value='<?php echo $idReceta; ?>'>
                    <button type='submit' name='btnEliminarReceta'
                            style='padding:12px 25px; background:#dc3545; color:white;
                            border:none; border-radius:6px; cursor:pointer; font-weight:bold;'>
                        🗑️ ELIMINAR
                    </button>
                </form>

                <form action='getReceta.php' method='POST' style='display:inline; margin:0 5px;'>
                    <input type='hidden' name='idCliente' value='<?php echo $idCliente; ?>'>
                    <button type='submit' name='btnListarRecetas'
                            style='padding:12px 25px; background:#6c757d; color:white;
                            border:none; border-radius:6px; cursor:pointer;'>
                        ⬅️ VOLVER AL HISTORIAL
                    </button>
                </form>
            </div>
        </div>

        <?php
        $this->piePaginaShow();
    }
}
?>