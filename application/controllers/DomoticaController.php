<?php
namespace controllers;

use core\Controller;
include 'DispositivosController.php';
include 'ActuadoresController.php';

class DomoticaController extends Controller
{
    public function index()
    {
        $dispositivos = new dispositivosController;
        $cantidadDispositivos = $dispositivos->obtenerCantidadDispositivos();
        $actuadores = new actuadoresController;
        $titulo="MECSISTEL | Dom&oacute;tica";
        require_once '../application/views/cabeza.php';
        require_once '../application/views/domotica.php';
        require_once '../application/views/pie.php';
    }

    public function estado($dispositivo)
    {
        $dispositivos = new dispositivosController;
        $actuadores = new actuadoresController;
        require_once '../application/views/estado.php';
    }   
}