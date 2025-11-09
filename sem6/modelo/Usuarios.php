<?php
class Usuarios{

    private $idusuario;
    private $username;
    private $pwd;
    private $level;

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
}








?>