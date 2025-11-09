<?php

namespace App\Controllers;

class PrimaryPage extends BaseController
{
    public function PrimaryP(): string
    {
        return view('Principal');
    }
}
