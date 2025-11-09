<?php
    function sesionValida(){
        $res = (isset($_SESSION['usuario']))?true:false;
return $res;
    }
?>