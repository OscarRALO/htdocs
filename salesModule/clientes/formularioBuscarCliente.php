<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioBuscarCliente extends formulario {
    public function formularioBuscarClienteShow() {
        $this->cabeceraShow(2);
        ?>
        <div class="card" style="max-width: 600px;">
            <h2>🔍 BUSCAR CLIENTE</h2>

            <form action="getCliente.php" method="POST">
                <div class="form-group">
                    <label>Ingrese DNI del Cliente:</label>
                    <input type="text" name="txtDni" class="form-control"
                           placeholder="Ej: 12345678"
                           maxlength="8"
                           pattern="[0-9]{8}"
                           required
                           autofocus>
                    <small style="color:#666;">Debe tener 8 dígitos numéricos</small>
                </div>

                <div class="form-group">
                    <input type="submit" name="btnBuscarCliente" value="🔍 BUSCAR CLIENTE" class="btn">
                </div>
            </form>

            <div class="divider"></div>

            <div class="form-group" style="text-align:center;">
                <p style="color:#666; margin-bottom:10px;">¿El cliente no está registrado?</p>
                <form action="getCliente.php" method="POST">
                    <input type="submit" name="btnNuevoCliente" value="➕ REGISTRAR NUEVO CLIENTE"
                           style="background:#28a745; color:white; padding:12px 25px; border:none;
                           border-radius:6px; cursor:pointer; font-weight:bold; font-size:1rem;">
                </form>
            </div>

            <div style="margin-top:20px; text-align:center;">
                <a href="../../securityModule/pantallaPanelControl.php"
                   style="color:#6c757d; text-decoration:none;">
                    ⬅️ Volver al panel
                </a>
            </div>
        </div>
        <?php
        $this->piePaginaShow();
    }
}
?>