<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioEditarProducto extends formulario {
    public function formularioEditarProductoShow($producto) {
        $this->cabeceraShow(2);

        $id = htmlspecialchars($producto['ID']);
        $nombre = htmlspecialchars($producto['NOMBRE']);
        $precio = $producto['PRECIO'];
        $stock = $producto['STOCK'];
        ?>
        <div class="card" style="max-width: 500px;">
            <h2>✏️ EDITAR PRODUCTO</h2>

            <form action="getProducto.php" method="POST">

                <input type="hidden" name="idProducto" value="<?php echo $id; ?>">

                <div class="form-group">
                    <label>ID Producto:</label>
                    <input type="text" class="form-control" value="<?php echo $id; ?>" readonly
                           style="background:#f0f0f0; cursor:not-allowed;">
                </div>

                <div class="form-group">
                    <label>Nombre del Producto:</label>
                    <input type="text" name="txtNombre" class="form-control"
                           value="<?php echo $nombre; ?>"
                           maxlength="100" required>
                </div>

                <div class="form-group">
                    <label>Precio Unitario (S/):</label>
                    <input type="number" name="txtPrecio" class="form-control"
                           value="<?php echo $precio; ?>"
                           min="0.01" step="0.01" required>
                </div>

                <div class="form-group">
                    <label>Stock:</label>
                    <input type="number" name="txtStock" class="form-control"
                           value="<?php echo $stock; ?>"
                           min="0" required>
                </div>

                <div class="divider"></div>

                <div class="form-group">
                    <input type="submit" name="btnActualizar" value="💾 GUARDAR CAMBIOS" class="btn">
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