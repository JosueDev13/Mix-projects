<?php
require 'vendor/autoload.php'; // Asegúrate de que esta línea está presente y correcta
require 'config.php';

use Mpdf\Mpdf;
// undefined type  Mpdf\Mpdf; 
try {
    // Crear instancia de mPDF
    $mpdf = new Mpdf();

    // Consulta a la base de datos
    $sql = "SELECT ProductID, ProductName, QuantityPerUnit, UnitPrice, UnitsInStock FROM products";
    $result = $conn->query($sql);

    // Construir el HTML
    $html = '<html>
    <head>
        <link rel="stylesheet" href="templates/style.css">
    </head>
    <body>
        <h1>Reporte de Productos</h1>
        <table>
            <thead>
                <tr>
                    <th>ID del Producto</th>
                    <th>Nombre del Producto</th>
                    <th>Cantidad por Unidad</th>
                    <th>Precio por Unidad</th>
                    <th>Unidades en Stock</th>
                </tr>
            </thead>
            <tbody>';

    while($row = $result->fetch_assoc()) {
        $html .= '<tr>
                    <td>' . $row["ProductID"] . '</td>
                    <td>' . $row["ProductName"] . '</td>
                    <td>' . $row["QuantityPerUnit"] . '</td>
                    <td>' . $row["UnitPrice"] . '</td>
                    <td>' . $row["UnitsInStock"] . '</td>
                  </tr>';
    }

    $html .= '</tbody>
        </table>
    </body>
    </html>';

    // Cerrar la conexión a la base de datos
    $conn->close();

    // Escribir contenido HTML al PDF
    $mpdf->WriteHTML($html);

    // Output del PDF al navegador
    $mpdf->Output('reporte_productos.pdf', 'D');
} catch (\Mpdf\MpdfException $e) {
    echo $e->getMessage();
}
?>
