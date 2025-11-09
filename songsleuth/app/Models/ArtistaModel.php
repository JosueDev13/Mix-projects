<?php

    namespace App\Models;
    use CodeIgniter\Model;

    class ArtistaModel extends Model{
        protected $table = 'Artista';

        protected $primaryKey = 'idArtista';

        protected $allowedFields = ['nombre','canciones','enlaceFoto'];

        public function createArtista($datos){
            return $this->insert($datos);
        }

        public function updateArtista($idArtista, $datos){
            return $this->update($idArtista, $datos);
        }

        public function deleteArtista($idArtista){
            return $this->delete($idArtista);
        }

        public function showArtista(){
            return $this->findAll();
        }
    }
?>