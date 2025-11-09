<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function HomeP()
    {
        if(!sesionValida()){
            return redirect()->to(base_url());
            }            
        return view('HomeOne');
    }
    
}

