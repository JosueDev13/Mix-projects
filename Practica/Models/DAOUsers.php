<?php
//
include_once "Configuration.php";
include_once "Users.php";

class DAOUsers {
    //Declare function of conection to DDBB
    private $Conection;

    private function Conect()
    {
        try{
            $this ->Conection = new mysqli(DB_HOST, DB_USER, DB_PASS,DB_NAME);
        }catch(Exception $e){
            echo "<script>Console.log(".$e->getTraceAsString().")</script>";
        }
    }
    private  function disconnect(){
        $this ->Conection = close();
    }
    public function Login($User, $Passwords){
      $sql = "SELECT COUNT(IdUser) as quantity, Username, Level";
      $sql .= "FROM Users WHERE Username='$User'AND Password= '$Passwords'";
      $Log = false();
      $this->Conect();
      $Result = $this->Conection->query($sql);
      $Data = mysqli_fetch_assoc($Result);
      if($Data["quantity"] ==1){
          $Log = true;
          session_start();
          $_SESSION["Authenticated_User"]["Username"] = $Data["Username"];
          $_SESSION["Authenticated_User"]["Level"] = $Data["Level"];
      }
      $Result ->close();
      $Data = null;
      $this->disconnect();
      return $Log;
    }
}
?>