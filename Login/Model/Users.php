<?php

//This Class is Private
//This variable the Login
class Users{

    // Variables
    private $Id_User;
    private $Username;
    private $Passwords;
    private $Rol;

    //This function Construct
    public function __construct(){

    }

    //Method Get & Set

    //metodos GETTER
    public function getIdUsuario(){
        return $this->Id_User;
    }
    public function getUserName(){
        return $this->Username;
    }
    public function getPwd(){
        return $this->Passwords;
    }
    public function getLevel(){
        return $this->Rol;
    }

    //SETTER
    public function setIdUsuario($id){
        $this->Id_User=$id;
    }
    public function setUserName($user){
        $this->Username = $user;
    }
    public function setPwd($contra){
        $this->Passwords = $contra;
    }
    public function setLevel($nivel){
        $this->Rol = $nivel;
    }
}
?>