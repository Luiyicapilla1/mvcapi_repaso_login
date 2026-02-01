<?php
namespace Cls\Mvc2app;

class Restaurante{
    private $bd;

    public function __construct()
    {
        $this->bd = new Db();
    }

    public function obtenerRestauranteByCorreo($correo){
        $this->bd->query("SELECT * FROM restaurantes WHERE correo = :correo");
        $this->bd->bind(':correo', $correo);
        return $this->bd->registro();
    }

    public function obtenerArticulo($num_registro){
        $this->bd->query("SELECT * FROM articulos WHERE id_articulo = :id");
        $this->bd->bind(':id', $num_registro, PDO::PARAM_INT);
        return $this->bd->registro();
    }

}

