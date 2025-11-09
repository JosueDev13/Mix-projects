<?php
require_once __DIR__ .'/vendor/autoload.php';
include_once "../modelo/config.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
try{
    $con= new mysqli(SERVER, USUARIO, CONTRA,BD);
    $sql = "
    SELECT p.CategoryID, p.ProductName AS Products, p.Price, c.CategoryName AS Categories
            FROM Products p
            INNER JOIN Categories c ON p.CategoryID = c.CategoryID where  CategoryName = 'Confections'
            ;
    ";
    $res = $con->query($sql);

}
catch(Exception $ex){
    echo "<script>conlose.log(".$ex.")</script>";
}
$excel = new Spreadsheet();//aqui se crea el excel

$hojaActiva = $excel->getActiveSheet();
$hojaActiva->setTitle("Categorias");
$hojaActiva->getStyle('A4:D4')
    ->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK);
//encabezado del documento
$hojaActiva->setCellValue('A2', 'NRC: 000000-13');
$hojaActiva->setCellValue('B2', 'DAW- TDS12-B');
$hojaActiva->setCellValue('C2', 'NIT: 0000-000000-101-2');

//encabezado de la tabla
$hojaActiva->getColumnDimension('A')->setWidth(15);
$hojaActiva->setCellValue('A4', 'CategoryID');
$hojaActiva->getColumnDimension('B')->setWidth(15);
$hojaActiva->setCellValue('B4', 'Products');
$hojaActiva->getColumnDimension('C')->setWidth(30);
$hojaActiva->setCellValue('C4', 'Categories');

$fila = 5;
while ($rows = $res->fetch_assoc()) {
    $hojaActiva->setCellValue('A'.$fila, $rows['CategoryID']);
    $hojaActiva->setCellValue('B'.$fila, $rows['Products']);
    $hojaActiva->setCellValue('C'.$fila, $rows['Categories']);
    $fila++;
}

// redirect output to client browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="reporteCateg.xlsx"');
header('Cache-Control: max-age=0');

$writer = IOFactory::createWriter($excel, 'Xlsx');
$writer->save('php://output');
exit;
?>