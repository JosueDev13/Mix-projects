<?php
class Users {
    private $Id_users;
    private $Username;
    private $Password;
    private $Level;
    /*Open method construct*/
    public function __construct(){

    }
    /*Method Get and Set*/

    //Method Getter
    public function getId_users(){
        return $this->Id_users;
    }
    public function getUsername(){
        return $this-$this->Username;
    }
    public function getPassword(){
        return $this->Password;
    }
    public function getLevel(){
        return $this->Level;
    }

    //Method Setter

    public function setId_users($Id_users){
        $this->Id_users = $Id_users;
    }
    public function setUsername($Username){
        $this->Username = $Username;
    }
    public function setPassword($Password){
        $this->Password = $Password;
    }
    public function setLevel($Level){
        $this->Level = $Level;
    }
}
?>