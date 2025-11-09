<?php

namespace App\Controllers;
use App\Models\ArtistaModel;

class Artistas extends BaseController
{
    public function Pagina_Artistas()
    {
        return view('Artistas');
    }
    
    public function create(){
        $datos= $this->request->getPost();
        $arreglo = [
            'nombre' =>$datos['txtNombre'],
            'canciones' =>$datos['txtCanciones'],
            'enlaceFoto' =>$datos['txtenlaceFoto'],
        ];
        $Artista = new ArtistaModel();
        $res = $Artista->createArtista($arreglo);
        print_r($res);
    }

    public function update(){
        $datos= $this->request->getPost();
        $idArtista= $datos['txtidArtista'];
        $arreglo = [
            'nombre' =>$datos['txtNombre'],
            'canciones' =>$datos['txtCanciones'],
            'enlaceFoto' =>$datos['txtenlaceFoto'],
          
        ];
        $Artista = new ArtistaModel();
        $res = $Artista->updateArtista($idArtista, $arreglo);
        print_r($res);
    }

    public function delete(){

        $datos= $this->request->getPost();
        $idArtista= $datos['txtidArtista'];
        $Artista = new ArtistaModel();
        $res = $Artista->deleteArtista($idArtista);
        print_r($res);
    }
    public function read(){
        $Artista = new ArtistaModel();
        $res = $Artista->showArtista();

        echo json_encode($res);
    }
}
