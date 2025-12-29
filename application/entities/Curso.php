<?php 
namespace entities;

class Curso
{
    private $cur_id;
    private $cur_nombre;
    private $cur_titulo;
    private $cur_extracto;
    private $cur_detalle;
    private $cur_imagen1;
    private $cur_imagen2;
    private $cur_video;
    private $cur_precio;
    
    public function getCur_id()
    {
        return $this->cur_id;
    }

    public function getCur_nombre()
    {
        return $this->cur_nombre;
    }

    public function getCur_titulo()
    {
        return $this->cur_titulo;
    }

    public function getCur_extracto()
    {
        return $this->cur_extracto;
    }

    public function getCur_detalle()
    {
        return $this->cur_detalle;
    }

    public function getCur_imagen1()
    {
        return $this->cur_imagen1;
    }

    public function getCur_imagen2()
    {
        return $this->cur_imagen2;
    }

    public function getCur_video()
    {
        return $this->cur_video;
    }

    public function getCur_precio()
    {
        return $this->cur_precio;
    }

    public function setCur_id($cur_id)
    {
        $this->cur_id = $cur_id;
    }

    public function setCur_nombre($cur_nombre)
    {
        $this->cur_nombre = $cur_nombre;
    }

    public function setCur_titulo($cur_titulo)
    {
        $this->cur_titulo = $cur_titulo;
    }

    public function setCur_extracto($cur_extracto)
    {
        $this->cur_extracto = $cur_extracto;
    }

    public function setCur_detalle($cur_detalle)
    {
        $this->cur_detalle = $cur_detalle;
    }

    public function setCur_imagen1($cur_imagen1)
    {
        $this->cur_imagen1 = $cur_imagen1;
    }

    public function setCur_imagen2($cur_imagen2)
    {
        $this->cur_imagen2 = $cur_imagen2;
    }

    public function setCur_video($cur_video)
    {
        $this->cur_video = $cur_video;
    }

    public function setCur_precio($cur_precio)
    {
        $this->cur_precio = $cur_precio;
    }
}
?>