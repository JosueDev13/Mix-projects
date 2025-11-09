<?php

namespace App\Controllers;

use App\Models\LoginModel;

class Login extends BaseController
{
    public function LoginP()
    {
        return view('Login');
        
    }
    public function Login(){
    
    $datos = $this->request->getPost();

    $were =[
        'nombre' => $datos['txtUsuario'],
        'clave'  => $datos['txtClave']
    ];

    $Login = new LoginModel();
    $res  = $Login->validarLogin($were);

    if(!empty($res)){
        $this->session->set('usuario', $res); 
        return redirect()->to(base_url('/HomeOne'));
    }
    return redirect()->to(base_url('/LoginOne'));
    
    }
    public function Loginout(){
        $this->session->destroy();
         return redirect()->to(base_url('/LoginOne'));
        
        
    }
}
   
