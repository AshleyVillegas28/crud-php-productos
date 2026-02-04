<?php

if (!defined('ROOT')) {
    define('ROOT', dirname(__DIR__));
}

// Rutas de templates y vistas
define('HEADER', ROOT . '/view/estaticos/header.php');
define('FOOTER', ROOT . '/view/estaticos/footer.php');

// Base de datos
define("DBNAME","producto_db");
define("DBUSER","root");
define("DBPASSWORD","");

// Controlador y función predeterminada
define('CONTROLADOR_PRINCIPAL', 'Producto');
define('FUNCION_PRINCIPAL', 'Index');


// Rutas de templates y vistas
define("VPRODUCTO", "../view/Producto/Producto.");