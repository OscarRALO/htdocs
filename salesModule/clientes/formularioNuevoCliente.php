<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioNuevoCliente extends formulario {
    public function formularioNuevoClienteShow($dniPrefill = '') {
        $this->cabeceraShow(2);
        ?>
        <div class="card" style="max-width: 600px;">
            <h2>➕ REGISTRAR NUEVO CLIENTE</h2>

            <form action="getCliente.php" method="POST">

                <div class="form-group">
                    <label>DNI: *</label>
                    <input type="text" name="txtDni" class="form-control"
                           placeholder="12345678"
                           value="<?php echo htmlspecialchars($dniPrefill); ?>"
                           maxlength="8"
                           pattern="[0-9]{8}"
                           required>
                </div>

                <div class="form-group">
                    <label>Nombres Completos: *</label>
                    <input type="text" name="txtNombres" class="form-control"
                           placeholder="Ej: Juan Carlos Pérez García"
                           maxlength="100"
                           required>
                </div>

                <div class="form-group">
                    <label>Dirección:</label>
                    <input type="text" name="txtDireccion" class="form-control"
                           placeholder="Ej: Av. Principal 123, San Isidro"
                           maxlength="200">
                    <small style="color:#666;">Opcional</small>
                </div>

                <div class="form-group">
                    <label>Teléfono:</label>
                    <input type="text" name="txtTelefono" class="form-control"
                           placeholder="987654321"
                           maxlength="9"
                           pattern="[0-9]{9}">
                    <small style="color:#666;">Opcional - 9 dígitos</small>
                </div>

                <div class="divider"></div>

                <div class="form-group">
                    <input type="submit" name="btnCrearCliente" value="💾 REGISTRAR CLIENTE" class="btn">
                </div>

                <div class="form-group" style="text-align:center;">
                    <form action="getCliente.php" method="post" style="display:inline">
                        <input type="hidden" name="botonEnlace" value="1">
                        <button type="submit" class="btn-link"
                                style="background:none;border:none;color:#06c;padding:0;cursor:pointer;font-size:1rem;">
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