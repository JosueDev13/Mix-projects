<?php
class Usuarios{

    private $idusuario;
    private $username;
    private $pwd;
    private $level;

    private $id_color;
    private $color;

    public function __construct(){

    }

    //metodos GET y SET

    //metodos GETTER
    public function getIdUsuario(){
        return $this->idusuario;
    }
    public function getUserName(){
        return $this->username;
    }
    public function getPwd(){
        return $this->pwd;
    }
    public function getLevel(){
        return $this->level;
    }

    public function getIdColor(){ 
        return $this->id_color;
    }
    public function getColor() {
        return $this->color;
    }

    //SETTER
    public function setIdUsuario($id){
        $this->idusuario=$id;
    }
    public function setUserName($user){
        $this->username = $user;
    }
    public function setPwd($contra){
        $this->pwd = $contra;
    }
    public function setLevel($nivel){
        $this->level = $nivel;
    }

    public function setIdColor($id_color){
        $this->id_color = $id_color;
    }
    public function setColor($color){
        $this->color = $color;
    }
}








?>