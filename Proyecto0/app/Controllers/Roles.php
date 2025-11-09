<?php

namespace App\Controllers;

use App\Models\RolesModel;

class Roles extends BaseController
{
    public function RolesP()
    {
        if(!sesionValida()){
            return redirect()->to(base_url());
            }            
        return view('RolesOne');
    }
    
    public function create(){

        $datos= $this->request->getPost();

        $arreglo = [
            'nombre' =>$datos['txtNombre'],
            'descripcion' =>$datos['txtDescripcion']
        ];

        $roles = new RolesModel();
        $res = $roles->createRol($arreglo);

        print_r($res);
    }

    public function update(){

        $datos= $this->request->getPost();

        $idRol= $datos['txtId'];
        
        $arreglo = [
            'nombre' =>$datos['txtNombre'],
            'descripcion' =>$datos['txtDescripcion']
        ];

        $roles = new RolesModel();
        $res = $roles->updateRol($idRol, $arreglo);

        print_r($res);
    }

    public function delete(){

        $datos= $this->request->getPost();

        $idRol= $datos['txtId'];


        $roles = new RolesModel();
        $res = $roles->deleteRol($idRol);

        print_r($res);
    }

    public function read(){
        $roles = new RolesModel();
        $res = $roles->showRol();

        echo json_encode($res);
    }

}
