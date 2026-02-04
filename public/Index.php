<?php
require_once __DIR__ . '/../config/Config.php';

$controlador = (!empty($_REQUEST['c']))
    ? htmlentities($_REQUEST['c'])
    : CONTROLADOR_PRINCIPAL;

$controlador = ucwords(strtolower($controlador)) . 'Controller';

$funcion = (!empty($_REQUEST['f']))
    ? htmlentities($_REQUEST['f'])
    : FUNCION_PRINCIPAL;

require_once ROOT . '/controller/' . $controlador . '.php';

$cont = new $controlador();
$cont->$funcion();