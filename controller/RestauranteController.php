<?php
require_once 'models/Restaurante.php';

class RestauranteController
{
    private $model;

    public function __construct()
    {
        $this->model = new Restaurante();
    }

    public function home()
    {
        $data = $this->model->getInfoRestaurante();
        require 'views/layout/header.php';
        require 'views/home.php';
        require 'views/banners.php';
        require 'views/layout/footer.php';
    }

    public function menu()
    {
        $platos = $this->model->getMenu();
        require 'views/layout/header.php';
        require 'views/menu.php';
        require 'views/banners.php';
        require 'views/layout/footer.php';
    }
}
