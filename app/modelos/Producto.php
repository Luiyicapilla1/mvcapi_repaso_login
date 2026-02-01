<?php
namespace Cls\Mvc2app;

class Producto
{
    private $bd;

    public function __construct()
    {
        $this->bd = new Db();
    }

    public function obtenerProductos()
    {
        $this->bd->query("SELECT * FROM productos");
        return $this->bd->registros();
    }

    public function obtenerProducto($num_registro)
    {
        $this->bd->query("SELECT * FROM productos WHERE codProd = :id");
        $this->bd->bind(':id', $num_registro, \PDO::PARAM_INT);
        return $this->bd->registro();
    }

}
