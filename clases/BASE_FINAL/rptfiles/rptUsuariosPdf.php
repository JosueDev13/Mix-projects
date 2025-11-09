<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once '../modelo/DAOUsuarios.php';

use Mpdf\Mpdf; //Utilizo el namespace de mpdf

$pdf = new Mpdf;
$dao = new DAOUsuarios();
//insumos a insertar
$img = "<img src='img/php.jpg' style ='width:50px; height:50px;'>";

$encabezado ="<table>
<tr>
<td><h3>Reportes de Usuarios del Sistema</h3></td><td>".$img."</td>
</tr>
</table>";
$data = $dao->reporte1();
$fecha = date('Y-m-d H:i:s');

//creando el documento
$pdf ->WriteHTML($encabezado);
$pdf->WriteHTML("<hr><h4>Datos Registrados: </h4><hr>");
$pdf->WriteHTML($data);

$pdf ->WriteHTML("<footer style='margin-top: 90%'>".$fecha."</footer>");

//Visualizando documento
//$pdf ->Output(); //salida que se ve en el navegador
$pdf ->Output("ReporteUsuarios1.pdf","D");


?>