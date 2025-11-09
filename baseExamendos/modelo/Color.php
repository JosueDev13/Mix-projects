<?php


class Color
{

    private $idcolor;
    private $color_name;

    public function __construct()
    {
    }


    public function getIdcolor()
    {
        return $this->idcolor;
    }

    public function setIdcolor($idcolor)
    {
        $this->idcolor = $idcolor;
    }

    public function getColorName()
    {
        return $this->color_name;
    }

    public function setColorName($color_name)
    {
        $this->color_name = $color_name;
    }
}