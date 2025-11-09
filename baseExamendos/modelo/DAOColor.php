<?php
include_once "config.php";
include_once "Usuarios.php";

class DAOColor
{
    private $con; #variable conexion

    private function conectar()
    {
        try {
            $this->con = new mysqli(SERVER, USUARIO, CONTRA, BD);
        } catch (Exception $ex) {
            echo "<script>console.log(" . $ex->getTraceAsString() . ")</script>";
        }
    }
    private function desconectar()
    {
        $this->con->close();
    }
    public function get()
    {

        $json = '';
        $sql = "select * from color";
        $this->conectar();
        $resultado = $this->con->query($sql);
        //Armar una tabla en HTML como resultado de este metodo
        if ($resultado->num_rows > 0) {

            while ($row = $resultado->fetch_assoc()) {
                $json .= json_encode($row) . ",";
            }

            $json = substr($json, 0, strlen($json) - 1);
            return "[" . $json . "]";
        } else {
            return "[]";
        }
    }
}