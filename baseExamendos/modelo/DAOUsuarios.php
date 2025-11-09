<?php 
include_once "config.php";
include_once "Usuarios.php";

class DAOUsuarios{
    private $con; #variable conexion

    private function conectar(){
        try{
            $this->con = new mysqli(SERVER,USUARIO,CONTRA,BD);
        }catch(Exception $ex){
            echo "<script>console.log(".$ex->getTraceAsString().")</script>";
        }
    }
    private function desconectar(){
        $this->con->close();
    }

    public function loguear($usuario, $contra){
        $sql = "select count(idusuario) as cantidad, username, level ";
        $sql .= "from usuarios where username ='$usuario' and pwd='$contra'";
        $login = false;
        $this->conectar();
        $resultado = $this->con->query($sql);

        $data = mysqli_fetch_assoc($resultado);

        if($data["cantidad"]==1){
            $login = true;
            session_start();
            $_SESSION["usuario_autenticado"]["username"]=$data["username"];
            $_SESSION["usuario_autenticado"]["level"] = $data["level"];
        }
        $resultado->close();
        $data = null;
        $this->desconectar();
        return $login;
        
    }

    public function get(){

        $sql = "select * from productos";
        $this->conectar();
        $resultado = $this->con->query($sql);
        //Armar una tabla en HTML como resultado de este metodo

        $html = "<table id='tabla' class='table table-striped table-dark'>";
        $html .= "<thead><tr><th>ID C</th><th>NOMBRE</th><th>COSTO</th><th>PRECIO</th><th>STOCK</th><th>ACCIONES</th></tr></thead>";
        $html .= "<tbody>";
        while($fila=mysqli_fetch_assoc($resultado)){
            $html .= "<tr>";
            $html .= "<td>" . $fila['idproducto'] . "</td>";
            $html .= "<td>" . $fila['nombre'] . "</td>";
            $html .= "<td>" . $fila['costo'] . "</td>";
            $html .= "<td>" . $fila['precio'] . "</td>";
            $html .= "<td>" . $fila['stock'] . "</td>";
            $html .= "<td> 
            <img src='img/modificar.png' style='width:25px; height:25px; cursor: pointer;' onclick='editar(" . $fila['idproducto'] . ")'>
                <a onclick=\"javascript:eliminar('" . $fila['idproducto'] . "')\" style='cursor:pointer;'>
                <img src='img/eliminar.png' style='width:25px; height:25px;'> </a> 
            </td>";
            $html .= "</tr>";
        }
        $html .= "</tbody></table>";
        $resultado->close();
        $this->con->close();
        return $html;
    
    }

    // public function getUser($id){
    //     $this->conectar();
    //     //para consultas preparadas, el primer paso es crear el statement (consulta preparada)
    //     $statement = 
    //     $this->con->prepare("select u.*, c.idcolor from usuarios u inner join color c on u.idcolor = c.idcolor where idusuario=?");
    //     //establezco parametros
    //     $statement->bind_param("i",$id);

    //     $statement->execute();

    //     $result = $statement->get_result();

    //     $data = $result->fetch_assoc();

    //     return json_encode($data);
    // }

    public function agregar(Productos $prod){
        $this->conectar();
        //para consultas preparadas, el primer paso es crear el statement (consulta preparada)
        $statement = 
        $this->con->prepare("INSERT into usuarios(nombre, costo, precio, stock, categoria) values(?,?,?,?)");
        //el 2° paso es establecer parametros (los valores de los simbolos ?)
        $nombre = $prod->getNombre();
        $costo = $prod->getCosto();
        $precio = $prod->getPrecio();
        $stock = $prod->getStock();
        $idCa = $prod->getIdCatego();
        //establezco parametros
        $statement->bind_param("sddii",$nombre,$costo,$precio,$stock,$idCa);

        if($statement->execute()){
            $statement->close();
            $this->desconectar();
            return true;
        }else{
            $statement->close();
            $this->desconectar();
            return false;
        }

    }

    public function guardarCambios(Usuarios $us){
        $this->conectar();
        
        $statement = $this->con->prepare("UPDATE usuarios SET username=?, pwd=?, level=?, idcolor=? WHERE idusuario=?");
       
        $id = $us->getIdUsuario();
        $username = $us->getUserName();
        $pwd = $us->getPwd();
        $level = $us->getLevel();
        $color = $us->getIdColor();
        
        $statement->bind_param("sssii", $username, $pwd, $level,$color,$id);

        if($statement->execute()){
            $statement->close();
            $this->desconectar();
            return true;
        }else{
            $statement->close();
            $this->desconectar();
            return false;
        }

    }

    public function modificar(Usuarios $us) {
        
    }

    public function eliminar($id){
        $this->conectar();
        //para consultas preparadas, el primer paso es crear el statement (consulta preparada)
        $statement = 
        $this->con->prepare("delete from usuarios where idusuario=?");
        //establezco parametros
        $statement->bind_param("i",$id);

        if($statement->execute()){
            $statement->close();
            $this->desconectar();
            return true;
        }else{
            $statement->close();
            $this->desconectar();
            return false;
        }

    }

}