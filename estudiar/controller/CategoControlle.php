<?php 
include_once '../modelo/DAOCatego.php';
//include_once '../modelo/Productos.php';

//variables del controlador
$respuesta = null;
$data = array();  //lo que viene de las vistas
$dao = new DAOCatego();
$usuario = new Categoria();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    if(isset($_POST["key"])){
        $key = $_POST["key"];
        switch($key){
            case 'get':
                $respuesta = $dao->get();
            break;
            
        }
    }
}
echo $respuesta; 


?>