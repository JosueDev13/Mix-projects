
            <?php 
include_once "config.php";
include_once "Productos.php"; // Incluir el modelo Producto

class DAOProdu {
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
        SELECT p.CategoryID, p.ProductName AS Products, p.Price, c.CategoryName AS Categories
        FROM Products p
        LEFT JOIN Categories c ON p.CategoryID = c.CategoryID;
        ";
    
        $this->conectar();
        $resultado = $this->con->query($sql);
    
        // Armar una tabla en HTML como resultado de este método
        $html = "<table id='tabla' class='table table-hover table-sm' style='margin:auto; width:50%;'>";
        $html .= "<thead><tr><th>ID</th><th>Producto</th><th>Precio</th><th>Categoria</th><th>Acciones</th></tr></thead>";
        $html .= "<tbody>";
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $html .= "<tr>";
            $html .= "<td>" . $fila['id'] . "</td>";
            $html .= "<td>" . $fila['producto'] . "</td>";
            $html .= "<td>" . $fila['precio'] . "</td>";
            $html .= "<td>" . $fila['categoria'] . "</td>";
    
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
            SELECT p.id, p.nombre AS producto, p.precio, c.nombre AS categoria
            FROM productos p
            LEFT JOIN categorias c ON p.categoria_id = c.id
        ";
        
        $this->conectar();
        $resultado = $this->con->query($sql);
        
        // Armar una tabla en HTML como resultado de este método
        $html = "<table id='tabla' style='margin:auto; width:50%;'>";
        $html .= "<thead><tr><th>ID</th><th>Producto</th><th>Precio</th><th>Categoria</th></tr></thead>";
        $html .= "<tbody>";
        while($fila = mysqli_fetch_assoc($resultado)) {
            $html .= "<tr>";
            $html .= "<td>" . $fila['id'] . "</td>"; 
            $html .= "<td>" . $fila['producto'] . "</td>";
            $html .= "<td>" . $fila['precio'] . "</td>";
            $html .= "<td>" . $fila['categoria'] . "</td>";
            $html .= "</tr>";
        }
        $html .= "</tbody></table>";
        
        $resultado->close();
        $this->con->close();
        return $html;
    }
    
}
?>
