<?php
require_once __DIR__ . '/../config/database.php';

class Restaurante {
    private $conn;
    private $table_name = "restaurante_info";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getInfoRestaurante() {
        // Datos estáticos por si no tienes BD aún
        return [
            'nombre' => 'Sabor del Pacífico',
            'descripcion' => 'Mariscos frescos del Pacífico Peruano',
            'direccion' => 'Av. Costanera 123, Playa del Pacífico',
            'telefono' => '+51 999 123 456',
            'email' => 'info@sabordelpacifico.pe'
        ];
    }

    public function getMenu() {
        // Menú estático para que funcione sin BD
        return [
            [
                'nombre' => 'Ceviche Clásico',
                'descripcion' => 'Pescado fresco marinado en limón con ají, cebolla y cancha.',
                'precio' => 35.00,
                'categoria' => 'Entradas',
                'imagen' => 'ceviche.jpg'
            ],
            [
                'nombre' => 'Parihuela',
                'descripcion' => 'Sopa marinera con calamares, choritos, pescado y camarones.',
                'precio' => 28.00,
                'categoria' => 'Sopas',
                'imagen' => 'parihuela.jpg'
            ],
            [
                'nombre' => 'Arroz con Mariscos',
                'descripcion' => 'Arroz infusionado con jugos del mar y mariscos variados.',
                'precio' => 42.00,
                'categoria' => 'Platos Fuertes',
                'imagen' => 'arroz-mariscos.jpg'
            ],
            [
                'nombre' => 'Choros a la Chalaca',
                'descripcion' => 'Choritos frescos con cebolla, limón y rocoto.',
                'precio' => 22.00,
                'categoria' => 'Entradas',
                'imagen' => 'choros.jpg'
            ]
        ];
    }
}
?>