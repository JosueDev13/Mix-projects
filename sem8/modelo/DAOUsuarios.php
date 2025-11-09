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


    /*

    public function get(){
        $sql ="select * from usuarios";
        $this->conectar();
        $resultado = $this->con->query($sql);
        //Llamamo a concetar

        //armar una tambala HTML con metodo resultado de este metodo

  //armar tabla en htm como resultado de este método
 
         $html = "<table id='tabla' class='table table-hover tabl-sm'>";
         $html .="<thead><tr><th>Id</th><th>Usuario</th><th>Contraseña</th><th>Nivel</th></tr></thead>";
         $html  .="<tbody>";

  //Por cada registro, se esta convirtiendo en un arreglo asociatico, este es por cada line o registro
        while ($fila=mysqli_fetch_assoc($resultado)){

            $html .= "<tr>";
            $html .= "<td>" .$fila['idusuario']."</tr>";
            $html .= "<td>" .$fila['username']."</tr>";
            $html .= "<td>" .$fila['pwd']."</tr>";
            $html .= "<td>" .$fila['level']."</tr>";
            $html .= "</tr>";
        }

             $html .= "</tbody></table>";
             $resultado->close();
             $this->con->close();
             return $html;
    }
*/
public function get(){
    $sql ="select * from usuarios";
    $this->conectar();
    $resultado = $this->con->query($sql);

    //armar tabla en htm como resultado de este método

    $html = "<table id='tabla' class='table table-sm table-dark     '>";
    $html .="<thead><tr><th>Id</th><th>Usuario</th><th>Contraseña</th><th>Nivel</th><th>Acciones</th></tr></thead>";
    $html .="<tbody>";

    while($registro=mysqli_fetch_assoc($resultado)){/*sirve para que por cada registro cada fila se convierta
                                                    en un arreglo asociativo */
       
        $html .="<tr>";
        $html .="<td>" .$registro['idusuario']. "</td>";//son referencia a los nombres de la tabla
        $html .="<td>" .$registro['username']. "</td>";
        $html .="<td>" .$registro['pwd']. "</td>";
        $html .="<td>" .$registro['level']. "</td>";
        $html .="<td> <img src='IMG/Editar.png' style='width: 25px; height:25px;'>";
        $html .= "<a> </a>";
        $html .="<img src='IMG/eliminar.png' style='width: 25px; height:25px;'></td>";
        $html .="</tr>";
    }
    $html .= "</tbody></table>";
    $resultado->close();
    $this->con->close();
    return $html;
}
public function  Agregar(Usuarios  $Us)
{
$this -> conectar();
/* Se enviara in insert y pero se llama statemet pero como vou encontra le puse pato */
//Consulta preparada ese el primer paso
$Pato =
    $this ->con ->prepare("insert into usuarios(username, pwd, level) values(?,?,?)");
//Segundo paso es el establecer parametro(lso valores con simbolos)

    $username = $Us -> getUserName();
    $pwd = $Us ->getPwd();
    $level = $Us ->getLevel();

        //Parametros se establecen aqui, es para la seguridad, Se establece el sss, string o es la primera inicial
    $Pato -> bind_param("sss",$username,$pwd,$level);

    if($Pato ->execute()){
        $Pato->close();
        $this ->desconectar();
        return true;
    }else{
        $Pato->close();
        $this ->desconectar();
        return false;
    }
}

}
?>