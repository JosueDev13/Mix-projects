<?php
$encabezados=file_get_contents('Headers.php');
?>
<style>
.Contener{
  display: flex;
  place-items: center;
  margin-top: 25%;
  margin-left: 20%;
  
}
</style>
<?=$encabezados?>
<div class="Contener">
<div class="flex">
<a href="../rptfiles/rptCategoExcel.php" target="_blank">
                        <input type="button" id="btnPDF" value="Reporte de categoria Excel"
                        class="btn btn-success"></a>
</div>
<br>
<div class="flex">
<a href="../rptfiles/rpt.Orden.php" target="_blank">
                        <input type="button" id="btnPDF" value="Reporte Detalle Orden PDF"
                        class="btn btn-danger"></a>
</div>
<br>
<div class="flex">
<a href="../rptfiles/rpt.Proveedor.php" target="_blank">
                        <input type="button" id="btnPDF" value="Reporte de Proveedor PDF"
                        class="btn btn-danger"></a>
</div>
<br>
<div class="flex">
<a href="../rptfiles/rpt.VentaExcel.php" target="_blank">
                        <input type="button" id="btnPDF" value="Reporte de venta más cara Excel"
                        class="btn btn-success"></a>
</div>
</div>

