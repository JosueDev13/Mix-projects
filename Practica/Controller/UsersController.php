<?php
//The Models folder is called, then the file named DAOUsers
include_once '../Models/DAOUsers.php';
// Variables of controller
$Answer = null;
$data = array();
$DAO = new DAOUsers();
$User = new Users();
//Called by method POST

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST["Key"])){
        $Key = $_POST["Key"];
        switch($Key){
            case 'Login':
                parse_str($_POST["data"], $data);
                $User = $data["TxtUser"];
                $Password = $data["TxtPassword"];
                $Answer = $DAO->Logins($User, $Password);
              break;
        }
    }
}
echo $Answer;
?>