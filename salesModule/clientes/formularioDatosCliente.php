<?php
include_once(__DIR__ . '/../../shared/formulario.php');

class formularioDatosCliente extends formulario {
    public function formularioDatosClienteShow($cliente) {
        $this->cabeceraShow(2);

        $id = htmlspecialchars($cliente['idCliente']);
        $dni = htmlspecialchars($cliente['dni']);
        $nombres = htmlspecialchars($cliente['nombres']);
        $direccion = htmlspecialchars($cliente['direccion'] ?? 'No registrada');
        $telefono = htmlspecialchars($cliente['telefono'] ?? 'No registrado');
        ?>

        <div style='width:90%; max-width:800px; margin:20px auto;'>
            <h2 style='text-align:center; color:#0056b3;'>👤 DATOS DEL CLIENTE</h2>

            <!-- INFORMACIÓN DEL CLIENTE -->
            <div style='background:white; padding:25px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); margin-bottom:20px;'>
                <table style='width:100%; border-collapse:collapse;'>
                    <tr style='border-bottom:1px solid #e0e0e0;'>
                        <td style='padding:15px; font-weight:bold; width:30%; color:#555;'>DNI:</td>
                        <td style='padding:15px; font-size:1.1em;'><?php echo $dni; ?></td>
                    </tr>
                    <tr style='border-bottom:1px solid #e0e0e0;'>
                        <td style='padding:15px; font-weight:bold; color:#555;'>Nombres:</td>
                        <td style='padding:15px; font-size:1.1em;'><?php echo $nombres; ?></td>
                    </tr>
                    <tr style='border-bottom:1px solid #e0e0e0;'>
                        <td style='padding:15px; font-weight:bold; color:#555;'>Dirección:</td>
                        <td style='padding:15px;'><?php echo $direccion; ?></td>
                    </tr>
                    <tr>
                        <td style='padding:15px; font-weight:bold; color:#555;'>Teléfono:</td>
                        <td style='padding:15px;'><?php echo $telefono; ?></td>
                    </tr>
                </table>
            </div>

            <!-- OPCIONES DE ACCIÓN -->
            <div style='background:#f8f9fa; padding:20px; border-radius:10px; margin-bottom:20px;'>
                <h3 style='margin-top:0; color:#333;'>⚙️ Opciones</h3>

                <div style='display:grid; grid-template-columns:1fr 1fr; gap:15px;'>

                    <!-- EDITAR DATOS -->
                    <form action='getCliente.php' method='POST'>
                        <input type='hidden' name='idCliente' value='<?php echo $id; ?>'>
                        <button type='submit' name='btnEditarCliente'
                                style='width:100%; padding:15px; background:#007bff; color:white;
                                border:none; border-radius:6px; cursor:pointer; font-weight:bold; font-size:1rem;'>
                            ✏️ EDITAR DATOS
                        </button>
                    </form>

                    <!-- AGREGAR RECETA -->
                    <form action='../../inventoryModule/recetas/getReceta.php' method='POST'>
                        <input type='hidden' name='idCliente' value='<?php echo $id; ?>'>
                        <button type='submit' name='btnNuevaReceta'
                                style='width:100%; padding:15px; background:#28a745; color:white;
                                border:none; border-radius:6px; cursor:pointer; font-weight:bold; font-size:1rem;'>
                            ➕ AGREGAR RECETA
                        </button>
                    </form>

                    <!-- VER HISTORIAL -->
                    <form action='../../inventoryModule/recetas/getReceta.php' method='POST' style='grid-column:1 / -1;'>
                        <input type='hidden' name='idCliente' value='<?php echo $id; ?>'>
                        <button type='submit' name='btnListarRecetas'
                                style='width:100%; padding:15px; background:#17a2b8; color:white;
                                border:none; border-radius:6px; cursor:pointer; font-weight:bold; font-size:1rem;'>
                            📋 VER HISTORIAL DE RECETAS
                        </button>
                    </form>

                </div>
            </div>

            <!-- VOLVER -->
            <div style='text-align:center;'>
                <form action='getCliente.php' method='POST'>
                    <input type='hidden' name='botonEnlace' value='1'>
                    <button type='submit'
                            style='padding:12px 30px; background:#6c757d; color:white;
                            border:none; border-radius:6px; cursor:pointer; font-size:1rem;'>
                        ⬅️ Buscar otro cliente
                    </button>
                </form>
            </div>
        </div>

        <?php
        $this->piePaginaShow();
    }
}
?>