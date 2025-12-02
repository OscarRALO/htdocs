<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioNuevaReceta extends formulario {
    public function formularioNuevaRecetaShow($cliente) {
        $this->cabeceraShow(2);

        $idCliente = htmlspecialchars($cliente['idCliente']);
        $dni = htmlspecialchars($cliente['dni']);
        $nombres = htmlspecialchars($cliente['nombres']);
        ?>
        <div style='width:90%; max-width:700px; margin:20px auto;'>
            <h2 style='text-align:center; color:#0056b3;'>👓 NUEVA RECETA ÓPTICA</h2>

            <!-- INFO CLIENTE -->
            <div style='background:#e7f3ff; padding:15px; border-radius:8px; margin-bottom:20px; border-left:4px solid #007bff;'>
                <strong>Cliente:</strong> <?php echo $nombres; ?> <br>
                <strong>DNI:</strong> <?php echo $dni; ?>
            </div>

            <form action="getReceta.php" method="POST">
                <input type="hidden" name="idCliente" value="<?php echo $idCliente; ?>">

                <!-- OJO DERECHO -->
                <div style='background:white; padding:20px; border-radius:8px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>
                    <h3 style='margin-top:0; color:#28a745;'>👁️ OJO DERECHO (OD)</h3>

                    <div style='display:grid; grid-template-columns:1fr 1fr 1fr; gap:15px;'>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Esfera:</label>
                            <input type="text" name="esfera_od"
                                   placeholder="Ej: -1.50"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Cilindro:</label>
                            <input type="text" name="cilindro_od"
                                   placeholder="Ej: -0.50"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Eje:</label>
                            <input type="text" name="eje_od"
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
                                   placeholder="Ej: -1.75"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Cilindro:</label>
                            <input type="text" name="cilindro_oi"
                                   placeholder="Ej: -0.75"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                        <div>
                            <label style='font-weight:bold; display:block; margin-bottom:5px;'>Eje:</label>
                            <input type="text" name="eje_oi"
                                   placeholder="Ej: 85"
                                   style='width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;'>
                        </div>
                    </div>
                </div>

                <div style='background:#fff3cd; padding:15px; border-radius:8px; margin-bottom:20px; border-left:4px solid #ffc107;'>
                    <strong>Nota:</strong> Complete solo los campos necesarios. Los campos vacíos se guardarán sin valor.
                </div>

                <!-- BOTONES -->
                <div style='text-align:center;'>
                    <button type="submit" name="btnCrearReceta"
                            style='padding:15px 40px; background:#28a745; color:white;
                            border:none; border-radius:6px; cursor:pointer; font-weight:bold; font-size:1.1rem; margin-right:10px;'>
                        💾 GUARDAR RECETA
                    </button>
                    <button type="button" onclick="history.back()"
                            style='padding:15px 40px; background:#6c757d; color:white;
                            border:none; border-radius:6px; cursor:pointer; font-size:1.1rem;'>
                        ❌ Cancelar
                    </button>
                </div>
            </form>
        </div>

        <?php
        $this->piePaginaShow();
    }
}
?>