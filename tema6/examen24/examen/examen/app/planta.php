<?php

class Planta{
    private int $id;
    private string $nombre;
    private string $pais;
    private string $familia;
    private string $color_flor;
    private bool $peligro;
    private string $descubridos;

    public function __construct(int $id,string $nombre,string $pais,string $familia,string $color_flor,bool $peligro,string $descubridos){
        $this->id = $id;
        $this->nombre = $nombre;
        $this->pais = $pais;
        $this->familia = $familia;
        $this->color_flor = $color_flor;
        $this->peligro = $peligro;
        $this->descubridos = $descubridos;
    }

    public function getId():int{
        return $this->id;
    }

    public function getNombre():string{
        return $this->nombre;
    }
    public function getPais():string{
        return $this->pais;
    }
    public function getPeligro():bool{
        return $this->peligro;
    }
    public function setPeligro(bool $peligro){
        $this->peligro=$peligro;
    }


  

}