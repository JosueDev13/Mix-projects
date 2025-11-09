<?php
include_once "config.php";
include_once "Usuarios.php";

class DAOUsuarios{
    private $con; #variable conexion

    private function conectar(){
        try{
            $this->con = new mysqli(SERVER,USUARIO,BD);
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
        //Llamamo a concetar
        $this -> conectar();
        $resultado = $this ->con ->query($sql);





    }





}
?>