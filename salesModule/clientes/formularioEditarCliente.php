<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioEditarCliente extends formulario {
    public function formularioEditarClienteShow($cliente) {
        $this->cabeceraShow(2);

        $id = htmlspecialchars($cliente['idCliente']);
        $dni = htmlspecialchars($cliente['dni']);
        $nombres = htmlspecialchars($cliente['nombres']);
        $direccion = htmlspecialchars($cliente['direccion'] ?? '');
        $telefono = htmlspecialchars($cliente['telefono'] ?? '');
        ?>
        <div class="card" style="max-width: 600px;">
            <h2>✏️ EDITAR CLIENTE</h2>

            <form action="getCliente.php" method="POST">

                <input type="hidden" name="idCliente" value="<?php echo $id; ?>">

                <div class="form-group">
                    <label>DNI:</label>
                    <input type="text" class="form-control" value="<?php echo $dni; ?>" readonly
                           style="background:#f0f0f0; cursor:not-allowed;">
                    <small style="color:#666;">El DNI no se puede modificar</small>
                </div>

                <div class="form-group">
                    <label>Nombres Completos: *</label>
                    <input type="text" name="txtNombres" class="form-control"
                           value="<?php echo $nombres; ?>"
                           maxlength="100"
                           required>
                </div>

                <div class="form-group">
                    <label>Dirección:</label>
                    <input type="text" name="txtDireccion" class="form-control"
                           value="<?php echo $direccion; ?>"
                           maxlength="200">
                </div>

                <div class="form-group">
                    <label>Teléfono:</label>
                    <input type="text" name="txtTelefono" class="form-control"
                           value="<?php echo $telefono; ?>"
                           maxlength="9"
                           pattern="[0-9]{9}">
                    <small style="color:#666;">9 dígitos</small>
                </div>

                <div class="divider"></div>

                <div class="form-group">
                    <input type="submit" name="btnActualizar" value="💾 GUARDAR CAMBIOS" class="btn">
                </div>

                <div class="form-group" style="text-align:center;">
                    <button type="button" onclick="history.back()"
                            style="background:none;border:none;color:#06c;padding:0;cursor:pointer;font-size:1rem;">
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