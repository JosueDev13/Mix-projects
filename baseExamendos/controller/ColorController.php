<?php
include_once '../modelo/DAOColor.php';
include_once '../modelo/Color.php';

//variables del controlador
$respuesta = null;
$data = array();  //lo que viene de las vistas
$dao = new DAOColor();
$color = new Color();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["key"])) {
        $key = $_POST["key"];
        switch ($key) {
            case 'get':
                $respuesta = $dao->get();
                break;
        }
    }
}
echo $respuesta;
