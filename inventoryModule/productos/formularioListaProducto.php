<?php
include_once(__DIR__ . "/../../shared/formulario.php");

class formularioListaProducto extends formulario
{
    public function formularioListaProductoShow($listaProductos, $textoBusqueda = null)
    {
        $this->cabeceraShow(2);
        ?>

        <div style='width:95%; margin:20px auto;'>
            <h2 style='text-align:center; color:#0056b3;'>📦 GESTIÓN DE PRODUCTOS</h2>

            <!-- BARRA DE ACCIONES -->
            <div style='margin: 20px 0; padding:15px; background:#fff; border:2px solid #0056b3; border-radius:8px;'>
                <div style='display:flex; justify-content:space-between; align-items:center; gap:15px;'>

                    <!-- BÚSQUEDA -->
                    <form action='getProducto.php' method='POST' style='flex:1; display:flex; gap:10px;'>
                        <input type='text' name='txtBuscarProducto'
                               placeholder='Buscar producto por nombre...'
                               value='<?php echo htmlspecialchars($textoBusqueda ?? ''); ?>'
                               style='flex:1; padding:10px; font-size:14px; border:1px solid #ccc; border-radius:4px;'
                               required>
                        <input type='submit' name='btnBuscarProducto' value='🔍 BUSCAR'
                               style='padding:10px 25px; background:#17a2b8; color:white;
                               border:none; border-radius:4px; cursor:pointer; font-weight:bold;'>
                    </form>

                    <!-- BOTÓN NUEVO PRODUCTO -->
                    <form action='getProducto.php' method='POST' style='margin:0;'>
                        <input type='submit' name='btnNuevoProducto' value='➕ NUEVO PRODUCTO'
                               style='padding:10px 25px; background:#28a745; color:white;
                               border:none; border-radius:4px; cursor:pointer; font-weight:bold; font-size:14px;'>
                    </form>

                    <!-- BOTÓN MOSTRAR TODOS -->
                    <?php if ($textoBusqueda): ?>
                        <form action='getProducto.php' method='POST' style='margin:0;'>
                            <input type='hidden' name='botonEnlace' value='1'>
                            <input type='submit' value='📋 MOSTRAR TODOS'
                                   style='padding:10px 25px; background:#6c757d; color:white;
                               border:none; border-radius:4px; cursor:pointer; font-weight:bold;'>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($textoBusqueda): ?>
                <div style='padding:10px; background:#fff3cd; border-left:4px solid #ffc107; margin-bottom:15px;'>
                    <strong>Resultados de búsqueda:</strong> "<?php echo htmlspecialchars($textoBusqueda); ?>"
                    (<?php echo count($listaProductos); ?> producto(s) encontrado(s))
                </div>
            <?php endif; ?>

            <!-- TABLA DE PRODUCTOS -->
            <table border='1' cellspacing='0' cellpadding='10'
                   style='width:100%; border-collapse:collapse; background:white; box-shadow:0 2px 8px rgba(0,0,0,0.1);'>

                <thead>
                <tr style='background:#0056b3; color:white; font-weight:bold;'>
                    <td style='width:60px; text-align:center;'>ID</td>
                    <td style='width:40%;'>PRODUCTO</td>
                    <td style='width:15%; text-align:center;'>PRECIO</td>
                    <td style='width:15%; text-align:center;'>STOCK</td>
                    <td style='width:25%; text-align:center;'>ACCIONES</td>
                </tr>
                </thead>

                <tbody>
                <?php
                if (!empty($listaProductos)):
                    foreach($listaProductos as $producto):
                        $id = htmlspecialchars($producto['ID']);
                        $nombre = htmlspecialchars($producto['NOMBRE']);
                        $precio = number_format($producto['PRECIO'], 2);
                        $stock = $producto['STOCK'];

                        // Color según stock
                        $colorStock = '#28a745'; // Verde
                        if ($stock < 10) $colorStock = '#ffc107'; // Amarillo
                        if ($stock < 5) $colorStock = '#dc3545'; // Rojo
                        ?>
                        <tr style='border-bottom:1px solid #e0e0e0;'>
                            <td style='text-align:center; font-weight:bold; color:#666;'>
                                <?php echo $id; ?>
                            </td>
                            <td>
                                <strong><?php echo $nombre; ?></strong>
                            </td>
                            <td style='text-align:center; font-weight:bold; color:#0056b3;'>
                                S/ <?php echo $precio; ?>
                            </td>
                            <td style='text-align:center; font-weight:bold; color:<?php echo $colorStock; ?>;'>
                                <?php echo $stock; ?> unidades
                            </td>
                            <td style='text-align:center;'>
                                <div style='display:flex; gap:8px; justify-content:center;'>
                                    <!-- EDITAR -->
                                    <form action='getProducto.php' method='POST' style='margin:0;'>
                                        <input type='hidden' name='idProducto' value='<?php echo $id; ?>'>
                                        <input type='submit' name='btnEditarProducto' value='✏️ Editar'
                                               style='background:#007bff; color:white; border:none;
                                                   padding:6px 12px; cursor:pointer; border-radius:4px; font-weight:bold;'>
                                    </form>

                                    <!-- ELIMINAR -->
                                    <form action='getProducto.php' method='POST' style='margin:0;'
                                          onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                                        <input type='hidden' name='idProducto' value='<?php echo $id; ?>'>
                                        <input type='submit' name='btnEliminarProducto' value='🗑️ Eliminar'
                                               style='background:#dc3545; color:white; border:none;
                                                   padding:6px 12px; cursor:pointer; border-radius:4px; font-weight:bold;'>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php
                    endforeach;
                else:
                    ?>
                    <tr>
                        <td colspan='5' style='text-align:center; padding:40px; color:#999; font-style:italic;'>
                            ℹ️ No hay productos registrados en el sistema.
                            <?php if (!$textoBusqueda): ?>
                                <br><br>
                                <form action='getProducto.php' method='POST' style='display:inline;'>
                                    <input type='submit' name='btnNuevoProducto' value='➕ CREAR PRIMER PRODUCTO'
                                           style='background:#28a745; color:white; border:none;
                                           padding:10px 20px; cursor:pointer; border-radius:4px; font-weight:bold;'>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>

            <!-- BOTÓN VOLVER -->
            <div style='margin-top:30px; text-align:center;'>
                <a href='../../securityModule/pantallaPanelControl.php'
                   style='background:#6c757d; color:white; padding:12px 30px;
                   text-decoration:none; display:inline-block; font-size:1.1em;
                   border-radius:5px; font-weight:bold;'>⬅️ VOLVER AL PANEL</a>
            </div>
        </div>

        <?php
        $this->piePaginaShow();
    }
}
?>