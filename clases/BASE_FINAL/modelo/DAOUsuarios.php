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

        $sql = "select * from usuarios";
        $this->conectar();
        $resultado = $this->con->query($sql);
        //Armar una tabla en HTML como resultado de este metodo

        $html = "<table id='tabla' class='table table-hover table-sm'>";
        $html .= "<thead><tr><th>ID</th><th>USUARIO</th><th>CONTRASEÑA</th><th>NIVEL</th><th>ACCIONES</th></tr></thead>";
        $html .= "<tbody>";
        while($fila=mysqli_fetch_assoc($resultado)){
            $html .= "<tr>";
            $html .= "<td>" . $fila['idusuario'] . "</td>"; 
            $html .= "<td>" . $fila['username'] . "</td>";
            $html .= "<td> * * * * * </td>";
            $html .= "<td>" . $fila['level'] . "</td>";

            $html .= "<td><a onclick=\"javascript:modificar('".$fila['idusuario'] ."','".$fila['username'] ."','".$fila['pwd'] ."','".$fila['level'] ."')\" style='cursor:pointer;'  data-bs-toggle=\"modal\" data-bs-target=\"#modalUsuarios\">";
            $html .= "<img src='img/modificar.png' style='width:25px; height:25px;'> </a>";

            $html .= "<a onclick=\"javascript:eliminar('".$fila['idusuario'] ."')\" style='cursor:pointer;'>";
            $html .= "<img src='img/eliminar.png' style='width:25px; height:25px;'> </a> </td>";
            $html .= "</tr>";
        }
        $html .= "</tbody></table>";
        $resultado->close();
        $this->con->close();
        return $html;
    
    }

    

    public function agregar(Usuarios $us){
        $this->conectar();
        //para consultas preparadas, el primer paso es crear el statement (consulta preparada)
        $statement = 
        $this->con->prepare("insert into usuarios(username, pwd, level)
                                         values(?,?,?)");
       
        //el 2° paso es establecer parametros (los valores de los simbolos ?)
        $username = $us->getUserName();
        $pwd = $us->getPwd();
        $level = $us->getLevel();
        //establezco parametros
        $statement->bind_param("sss",$username,$pwd,$level);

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

    public function modificar(Usuarios $us){
        $this->conectar();
        //para consultas preparadas, el primer paso es crear el statement (consulta preparada)
        $statement = 
        $this->con->prepare("update usuarios set username=?, pwd=?, level=? where idusuario=?");
        //establezco parametros
       $username=$us->getUserName();
       $pwd = $us->getPwd();
       $level = $us->getLevel();
       $id = $us->getIdUsuario();
       
        $statement->bind_param("sssi",$username,$pwd,$level, $id);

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

    public function reporte1(){

        $sql = "select * from usuarios";
        $this->conectar();
        $resultado = $this->con->query($sql);
        //Armar una tabla en HTML como resultado de este metodo

        $html = "<table id='tabla' style='margin:auto; width:50%;'>";
        $html .= "<thead><tr><th>ID</th><th>USUARIO</th><th>CONTRASEÑA</th><th>NIVEL</th></tr></thead>";
        $html .= "<tbody>";
        while($fila=mysqli_fetch_assoc($resultado)){
            $html .= "<tr>";
            $html .= "<td>" . $fila['idusuario'] . "</td>"; 
            $html .= "<td>" . $fila['username'] . "</td>";
            $html .= "<td>* * * * * </td>";
            $html .= "<td>" . $fila['level'] . "</td>";
           $html .= "</tr>";
        }
        $html .= "</tbody></table>";
        $resultado->close();
        $this->con->close();
        return $html;
    
    }
    







}
?>