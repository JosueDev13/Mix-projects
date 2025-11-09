<?php
require_once __DIR__ .'/vendor/autoload.php';
include_once "../modelo/config.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;

try{
    $con= new mysqli(SERVER, USUARIO, CONTRA,BD);
    $sql = "
            SELECT p.id, p.nombre AS producto, p.precio, c.nombre AS categoria
            FROM productos p
            LEFT JOIN categorias c ON p.categoria_id = c.id";
    $res = $con->query($sql);

}
catch(Exception $ex){
    echo "<script>conlose.log(".$ex.")</script>";
}
$excel = new Spreadsheet();//aqui se crea el excel

$hojaActiva = $excel->getActiveSheet();
$hojaActiva->setTitle("REPORTE DE PRODUCTOS EXISTENTES");
$hojaActiva->getStyle('A4:D4')
    ->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
//encabezado del documento
$hojaActiva->setCellValue('A2', 'NRC: 000000-5');
$hojaActiva->setCellValue('B2', 'DAW- TDS12-B');
$hojaActiva->setCellValue('C2', 'NIT: 0000-000000-101-2');

//encabezado de la tabla
$hojaActiva->getColumnDimension('A')->setWidth(15);
$hojaActiva->setCellValue('A4', 'ID PRODUCTO');
$hojaActiva->getColumnDimension('B')->setWidth(30);
$hojaActiva->setCellValue('B4', 'PRODUCTO');
$hojaActiva->getColumnDimension('C')->setWidth(15);
$hojaActiva->setCellValue('C4', 'PRECIO');
$hojaActiva->getColumnDimension('D')->setWidth(15);
$hojaActiva->setCellValue('D4', 'CATEGORIA');

$fila = 5;
while ($rows = $res->fetch_assoc()) {
    $hojaActiva->setCellValue('A'.$fila, $rows['id']);
        //$style = $hojaActiva->getStyle('A'.$fila);
        //$style->getNumberFormat()->setFormatCode('0');
    $hojaActiva->setCellValue('B'.$fila, $rows['producto']);
    $hojaActiva->setCellValue('C'.$fila, $rows['precio']);
    $hojaActiva->setCellValue('D'.$fila, $rows['categoria']);
    $fila++;
}

// redirect output to client browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporteProdu.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($excel, 'Xlsx');
$writer->save('php://output');
exit;
?>