<?php

class Producto{
    private $id_producto;
    private $nombre;
    private $precio;
    private $stock;
    private $created_at;

    function __construct(){

    }

    function getId_producto(){
        return $this->id_producto;
    }

    function getNombre(){
        return $this->nombre;
    }

    function getPrecio(){
        return $this->precio;
    }

    function getStock(){
        return $this->stock;
    }

    function getCreated_AT(){
        return $this->created_at;
    }

    function setId_producto($id_producto) { 
        $this->id_producto = $id_producto; 
    }

    function setNombre($nombre) { 
        $this->nombre = $nombre; 
    }

    function setPrecio($precio) { 
        $this->precio = $precio; 
    }

    function setStock($stock) { 
        $this->stock = $stock; 
    }

    function setCreated_at($created_at) { 
        $this->created_at = $created_at; 
    }

    // Métodos get y set parametrizados
    public function __set($nombre, $valor) {
        if (property_exists('Vela', $nombre)) {
            $this->$nombre = $valor;
        } else {
            echo $nombre . " No existe.";
        }
    }

    public function __get($nombre) {
        if (property_exists('Vela', $nombre)) {
            return $this->$nombre;
        }
        return NULL;
    }
}