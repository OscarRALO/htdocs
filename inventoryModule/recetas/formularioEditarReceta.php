<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioEditarReceta extends formulario {
    public function formularioEditarRecetaShow($receta) {
        $this->cabeceraShow(2);

        $idReceta = htmlspecialchars($receta['idReceta']);
        $idCliente = htmlspecialchars($receta['idCliente']);
        $fecha = htmlspecialchars($receta['fechaReceta']);
        $nombreCliente = htmlspecialchars($receta['nombreCliente'] ?? 'Cliente');

        $esfera_od = htmlspecialchars($receta['esfera_od'] ?? '');
        $cilindro_od = htmlspecialchars($receta['cilindro_od'] ?? '');
        $eje_od = htmlspecialchars($receta['eje_od'] ?? '');

        $esfera_oi = htmlspecialchars($receta['esfera_oi'] ?? '');
        $cilindro_oi = htmlspecialchars($receta['cilindro_oi'] ?? '');
        $eje_oi = htmlspecialchars($receta['eje_oi'] ?? '');
        ?>
        <div style='width:90%; max-width:700px; margin:20px auto;'>
            <h2 style='text-align:center; color:#0056b3;'>✏️ EDITAR RECETA</h2>

            <!-- INFO -->
            <div style='background:#e7f3ff; padding:15px; border-radius:8px; margin-bottom:20px; border-left:4px solid #007bff;'>
                <strong>Cliente:</strong> <?php echo $nombreCliente; ?> |
                <strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($fecha)); ?>
            </div>

            <form action="getReceta.php" method="POST">
                <input type="hidden" name="idReceta" value="<?php echo $idReceta; ?>">

                <!-- OJO DERECHO -->
                <div style='background:white; padding:20px; border-radius:8px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>
                    <h3 style='margin-top:0; color:#28a745;'>👁️ OJO DERECHO (OD)</h3>

                    <div style='display:grid; grid-template-columns:1fr 1fr 1fr; gap:15px;'>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Esfera:</label>
                            <input type="text" name="esfera_od"
                                   value="<?php echo $esfera_od; ?>"
                                   placeholder="Ej: -1.50"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Cilindro:</label>
                            <input type="text" name="cilindro_od"
                                   value="<?php echo $cilindro_od; ?>"
                                   placeholder="Ej: -0.50"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Eje:</label>
                            <input type="text" name="eje_od"
                                   value="<?php echo $eje_od; ?>"
                                   placeholder="Ej: 90"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                    </div>
                </div>

                <!-- OJO IZQUIERDO -->
                <div style='background:white; padding:20px; border-radius:8px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>
                    <h3 style='margin-top:0; color:#dc3545;'>👁️ OJO IZQUIERDO (OI)</h3>

                    <div style='display:grid; grid-template-columns:1fr 1fr 1fr; gap:15px;'>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Esfera:</label>
                            <input type="text" name="esfera_oi"
                                   value="<?php echo $esfera_oi; ?>"
                                   placeholder="Ej: -1.75"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Cilindro:</label>
                            <input type="text" name="cilindro_oi"
                                   value="<?php echo $cilindro_oi; ?>"
                                   placeholder="Ej: -0.75"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Eje:</label>
                            <input type="text" name="eje_oi"
                                   value="<?php echo $eje_oi; ?>"
                                   placeholder="Ej: 85"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                    </div>
                </div>

                <!-- BOTONES -->
                <div style='text-align:center;'>
                    <button type="submit" name="btnActualizarReceta"
                            style='padding:15px 40px; background:#007bff; color:white;
                            border:none; border-radius:6px; cursor:pointer; font-weight:bold; font-size:1.1rem; margin-right:10px;'>
                        💾 GUARDAR CAMBIOS
                    </button>

                    <form action='getReceta.php' method='POST' style='display:inline;'>
                        <input type='hidden' name='idCliente' value='<?php echo $idCliente; ?>'>
                        <input type='hidden' name='btnListarRecetas' value='1'>
                        <button type='submit'
                                style='padding:15px 40px; background:#6c757d; color:white;
                                border:none; border-radius:6px; cursor:pointer; font-size:1.1rem;'>
                            ❌ Cancelar
                        </button>
                    </form>
                </div>
            </form>
        </div>

        <?php
        $this->piePaginaShow();
    }
}
?>