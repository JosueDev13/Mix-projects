<?php

namespace App\Controllers;

use App\Models\RolesModel;


class Roles extends BaseController
{
    public function roles()
    {
        if(!sesionValida()){
            return redirect()->to(base_url());
        }
        return view('roles');
    }

    public function create(){
        //capturando todos los datos
        $datos= $this->request->getPost();

        //creamos un arreglo asociativo
        //cada nombre de la clave debe ser igual al nombre de la columna en la base de datos
        $arreglo = [
            'nombre' =>$datos['txtNombre'],
            'descripcion' =>$datos['txtDescripcion']
        ];

        //verificamos que los datos hayan sido capturados
        //print_r($arreglo);

        //aqui se llamara al modelo para insertar en la db
        $roles = new RolesModel();
        $res = $roles->createRol($arreglo);

        print_r($res);
    }

    public function update(){
        //capturando todos los datos
        $datos= $this->request->getPost();

        //guardamos el idRol del cliente a editar
        $idRol= $datos['txtId'];

        //creamos un arreglo asociativo
        //cada nombre de la clave debe ser igual al nombre de la columna en la base de datos
        $arreglo = [
            'nombre' =>$datos['txtNombre'],
            'descripcion' =>$datos['txtDescripcion']
        ];

        //verificamos que los datos hayan sido capturados
        //print_r($arreglo);
        //print_r($idRol);;


        //aqui se llamara al modelo para insertar en la db
        $roles = new RolesModel();
        $res = $roles->updateRol($idRol, $arreglo);

        print_r($res);
    }

    public function delete(){
        //capturando todos los datos
        $datos= $this->request->getPost();

        //guardamos el idRol del cliente a editar
        $idRol= $datos['txtId'];

        //verificamos que los datos hayan sido capturados
        //print_r($idRol);


        //aqui se llamara al modelo para insertar en la db
        $roles = new RolesModel();
        $res = $roles->deleteRol($idRol);

        print_r($res);
    }

    public function read(){
        $roles = new RolesModel();
        $res = $roles->showRol();

        //print_r($res);
        echo json_encode($res);
    }
}