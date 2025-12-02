<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioNuevoProducto extends formulario {
    public function formularioNuevoProductoShow() {
        $this->cabeceraShow(2);
        ?>
        <div class="card" style="max-width: 500px;">
            <h2>➕ NUEVO PRODUCTO</h2>

            <form action="getProducto.php" method="POST">

                <div class="form-group">
                    <label>Nombre del Producto:</label>
                    <input type="text" name="txtNombre" class="form-control"
                           placeholder="Ej: Lentes Ray-Ban Aviator"
                           maxlength="100" required>
                </div>

                <div class="form-group">
                    <label>Precio Unitario (S/):</label>
                    <input type="number" name="txtPrecio" class="form-control"
                           placeholder="0.00"
                           min="0.01" step="0.01" required>
                </div>

                <div class="form-group">
                    <label>Stock Inicial:</label>
                    <input type="number" name="txtStock" class="form-control"
                           placeholder="0"
                           min="0" required>
                </div>

                <div class="divider"></div>

                <div class="form-group">
                    <input type="submit" name="btnCrear" value="💾 CREAR PRODUCTO" class="btn">
                </div>

                <div class="form-group" style="text-align:center;">
                    <form action="getProducto.php" method="post" style="display:inline">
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