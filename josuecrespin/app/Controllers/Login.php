<?php 

namespace App\Controllers;
use App\Models\LoginModel;

class Login extends BaseController{
    public function index(){
        return view('login');
    }

    public function login(){
        $datos=$this->request->getPost();

        $where = [
            'nombre'=>$datos['txtUsuario'],
            'clave'=>$datos['txtClave']
        ];

        $login = new LoginModel();
        $res = $login->validarLogin($where);

    if(!empty($res)){
        $this->session->set('usuario',$res);
    return redirect()->to(base_url('/inicio'));
    }
    return redirect()->to(base_url('/'));}


    public function logout(){
        $this->session->destroy();
    return redirect()->to(base_url('/'));
    }

}
?>