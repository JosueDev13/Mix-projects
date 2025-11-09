<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function Principal_Page()
    {
        return view('Layout');
    }
}