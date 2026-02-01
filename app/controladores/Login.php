<?php
namespace Cls\Mvc2app;

class Login extends Controlador{

    public function __construct(){
        $this->modelo = $this->modelo('restaurante');
    }

    public function login(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $restaurante_data = $this->modelo->obtenerRestauranteByCorreo($_POST["correo"]);

            if ($restaurante_data->correo == $_POST['correo'] && $restaurante_data->clave == $_POST['contrasena']) {
                return $this->vista("paginas/cars_form");
            }
        }
        return $this->vista("paginas/login");
    }
}
