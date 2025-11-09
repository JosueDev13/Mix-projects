
<?php 
include_once "config.php";
include_once "Orden.php"; // Incluir el modelo Producto

class DAOOrdenes {
    private $con; // variable conexión

    private function conectar(){
        try {
            $this->con = new mysqli(SERVER, USUARIO, CONTRA, BD);
        } catch(Exception $ex) {
            echo "<script>console.log(".$ex->getTraceAsString().")</script>";
        }
    }

    private function desconectar(){
        $this->con->close();
    }

    public function get() {
        // Consulta SQL para obtener los productos y sus categorías correspondientes
        $sql = "
        SELECT p.ProductName, od.OrderID, od.Quantity
        FROM Products p
        JOIN OrderDetails od ON p.ProductID = od.ProductID
        WHERE od.OrderID = 10254; 
        ";
    
        $this->conectar();
        $resultado = $this->con->query($sql);
    
        // Armar una tabla en HTML como resultado de este método
        $html = "<table id='tabla' class='table table-hover table-sm' style='margin:auto; width:50%;'>";
        $html .= "<thead><tr><th>ID</th><th>Producto</th><th>Precio</th><th>Categoria</th><th>Acciones</th></tr></thead>";
        $html .= "<tbody>";
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $html .= "<tr>";
            $html .= "<td>" . $fila['ProductName'] . "</td>"; 
            $html .= "<td>" . $fila['OrderID'] . "</td>";
            $html .= "<td>" . $fila['Quantity'] . "</td>";
    
            // Agregar acciones (modificar y eliminar)
            $html .= "<td>";
            $html .= "<button onclick=\"javascript:modificar('" . $fila['id'] . "','" . $fila['producto'] . "','" . $fila['precio'] . "','" . $fila['categoria'] . "')\" class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#modalProducto'>Modificar</button>";
            
            $html .= "<button onclick=\"javascript:eliminar('" . $fila['id'] . "')\" class='btn btn-danger'>Eliminar</button>";
            $html .= "</td>";
            $html .= "</tr>";
        }
        $html .= "</tbody></table>";
    
        $resultado->close();
        $this->con->close();
        return $html;
    }

    public function reporte1() {
        // Consulta SQL para obtener los productos y sus categorías correspondientes
        $sql = "
        SELECT p.ProductName, od.OrderID, od.Quantity
        FROM Products p
        JOIN OrderDetails od ON p.ProductID = od.ProductID
        WHERE od.OrderID = 10254; 
        ";
        
        $this->conectar();
        $resultado = $this->con->query($sql);
        
        // Armar una tabla en HTML como resultado de este método
        $html = "<table id='tabla' style='margin:auto; width:50%;'>";
        $html .= "<thead><tr><th>ProductName</th><th>OrderID</th><th>Quantity</th></thead>";
        $html .= "<tbody>";
        while($fila = mysqli_fetch_assoc($resultado)) {
            $html .= "<tr>";
            $html .= "<td>" . $fila['ProductName'] . "</td>"; 
            $html .= "<td>" . $fila['OrderID'] . "</td>";
            $html .= "<td>" . $fila['Quantity'] . "</td>";
            $html .= "</tr>";
        }
        $html .= "</tbody></table>";
        
        $resultado->close();
        $this->con->close();
        return $html;
    }
    
}
?>
