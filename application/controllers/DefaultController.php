<?php
namespace controllers;

use core\Controller;
include 'CursoController.php';
include 'ProductoController.php';
include 'PublicacionesController.php';
include 'ContactoController.php';

class DefaultController extends Controller
{
    
    public function index()
    {
        $titulo="MECSISTEL | Inicio";
        $cursos = new CursoController;
        $productos = new ProductoController;
        $publicaciones = new PublicacionesController;
        require_once '../application/views/cabeza.php';
        require_once '../application/views/inicio.php';
        require_once '../application/views/pie.php';
    }
    
    public function nosotros()
    {
        $titulo="MECSISTEL | Nosotros";
        require_once '../application/views/cabeza.php';
        require_once '../application/views/nosotros.php';
        require_once '../application/views/pie.php';
    }

    public function servicios()
    {
        $titulo="MECSISTEL | Servicios";
        require_once '../application/views/cabeza.php';
        require_once '../application/views/servicios.php';
        require_once '../application/views/pie.php';
    }
    
    public function cursos()
    {
        $titulo="MECSISTEL | Cursos";
        $cursos = new CursoController;
        require_once '../application/views/cabeza.php';
        require_once '../application/views/curso.php';
        require_once '../application/views/pie.php';
    }

    public function dispositivos($tipo = 0,$subtipo = 0,$texto = "default",$indiceInicial=1,$indiceFinal=1)
    {
        $titulo="MECSISTEL | Dispositivos";
        $productos = new ProductoController;
        $bandera=0;
        require_once '../application/views/cabeza.php';
        require_once '../application/views/productos/producto.php';
        require_once '../application/views/pie.php';
    }

    public function contacto()
    {
        $titulo="MECSISTEL | Contacto";
        $contacto = new ContactoController;
        require_once '../application/views/cabeza.php';
        require_once '../application/views/contacto.php';
        require_once '../application/views/pie.php';
    }

    public function politica()
    {
        $titulo="MECSISTEL | Pol&iacute;tica";
        require_once '../application/views/cabeza.php';
        require_once '../application/views/politica.php';
        require_once '../application/views/pie.php';
    }
}