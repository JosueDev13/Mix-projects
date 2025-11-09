<?php
class Productos{

    private $id;
    private $nombre;
    private $precio;
    private $categoria_id;

    public function __construct(){

    }

    public function getId(){
        return $this->id;
    }
    public function getNombre(){
        return $this->nombre;
    }
    public function getPrecio(){
        return $this->precio;
    }
    public function getCategoria_Id(){
        return $this->categoria_id;
    }



    public function setId($id){
        $this->id=$id;
    }

    public function setNombre($nombre){
        $this->nombre=$nombre;
    }
    public function setPrecio($precio){
        $this->nombre=$precio;
    }
    public function setCategoria_Id($categoria_id){
        $this->nombre=$categoria_id;
    }
}