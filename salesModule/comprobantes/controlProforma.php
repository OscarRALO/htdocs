 <?php
 class controlProforma {
    public function seleccionarProforma($numero){
    include_once(__DIR__ . "/../../models/proforma.php");
            $objModelo = new proforma();
            $datosDocumento = $objModelo->obtenerDetalleCompletoPorNumero($numero); 
    }
}
?>