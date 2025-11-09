<?php 
include_once "config.php";
include_once "Users.php";

class DAOUsuarios{

    //Private conexion to DDBB
    private $conexion; 


    //Function conect
    private function conect(){
        try{
            $this->conexion = new mysqli(SERVER,USUARIO,BD);
        }catch(Exception $ex){
            echo "<script>console.log(".$ex->getTraceAsString().")</script>";
        }
    }

    //This function is for close conexion with the DDBB
    private function disconect(){
        $this->conexion->close();
    }

    //Function for Login
    public function Log($Username, $Passwords){
        $sql = "select count(Id_User) as cantidad, Username, Rol ";
        $sql .= "from Users where Username ='$Username' and Passwords='$Passwords'";
        $login = false;
        $this->conect();
        $Result = $this->conexion->query($sql);
        $data = mysqli_fetch_assoc($Result);
        if($data["Count"]==1){
            $login = true;
            session_start();
            $_SESSION["authenticated_user"]["username"]=$data["Username"];
            $_SESSION["authenticated_user"]["Rol"] = $data["Rol"];
        }
        $Result->close();
        $data = null;
        $this->disconect();
        return $login;
        
    }
}
?>