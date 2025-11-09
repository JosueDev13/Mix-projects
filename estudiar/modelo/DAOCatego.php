<?php 
include_once "config.php";
include_once "Categoria.php"; // Incluir el modelo Producto

class DAOCatego {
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
        $sql = "select * from categorias";
    
        $this->conectar();
        $resultado = $this->con->query($sql);
    
        // Armar una tabla en HTML como resultado de este método
        $html = "<table id='tabla' class='table table-hover table-sm' style='margin:auto; width:50%;'>";
        $html .= "<thead><tr><th>ID</th><th>NOMBRE</th><th>DESCRIPCIÓN</th><th>Acciones</th></tr></thead>";
        $html .= "<tbody>";
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $html .= "<tr>";
            $html .= "<td>" . $fila['id'] . "</td>";
            $html .= "<td>" . $fila['nombre'] . "</td>";
            $html .= "<td>" . $fila['descripcion'] . "</td>";
    
            // Agregar acciones (modificar y eliminar)
            $html .= "<td>";
            $html .= "<button onclick=\"javascript:modificar('" . $fila['id'] . "','" . $fila['nombre'] . "','" . $fila['descripcion'] . "')\" class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#modalCategoria'>Modificar</button>";
            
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
        $sql = "select * from categorias";
    
        $this->conectar();
        $resultado = $this->con->query($sql);
    
        // Armar una tabla en HTML como resultado de este método
        $html = "<table id='tabla' class='table table-hover table-sm' style='margin:auto; width:50%;'>";
        $html .= "<thead><tr><th>ID</th><th>NOMBRE</th><th>DESCRIPCIÓN</th></tr></thead>";
        $html .= "<tbody>";
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $html .= "<tr>";
            $html .= "<td>" . $fila['id'] . "</td>";
            $html .= "<td>" . $fila['nombre'] . "</td>";
            $html .= "<td>" . $fila['descripcion'] . "</td>";
    
            // Agregar acciones (modificar y eliminar)
            
        }
        $html .= "</tbody></table>";
    
        $resultado->close();
        $this->con->close();
        return $html;
    }
}
?>
