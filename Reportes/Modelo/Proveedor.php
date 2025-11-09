<?php
class Proveedor{

    private $orderDetailID;
    private $orderID;
    private $productID;
    private $quantity;

    public function __construct(){

    }

    public function getId(){
        return $this->orderDetailID;
    }
    public function getOrderID(){
        return $this->orderID;
    }
    public function getProductID(){
        return $this->productID;
    }
    public function getQuantity(){
        return $this->quantity;
    }



    public function setId($id){
        $this->orderDetailID=$id;
    }

    public function setNombre($orderID){
        $this->orderID=$orderID;
    }
    public function setPrecio($productID){
        $this->productID=$productID;
    }
    public function setCategoria_Id($quantity){
        $this->quantity=$quantity;
    }
}