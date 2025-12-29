<?php 
namespace entities;

class Publicaciones
{
    private $pub_id;
    private $pub_pagina;
    private $pub_seccion;
    private $pub_titulo;
    private $pub_extracto;
    private $pub_detalle;
    private $pub_imagen1;
    private $pub_imagen2;
    private $pub_orden;
    private $pub_categoria;
    private $lastkey_date;

    public function getPub_id()
    {
        return $this->pub_id;
    }

    public function getPub_pagina()
    {
        return $this->pub_pagina;
    }

    public function getPub_seccion()
    {
        return $this->pub_seccion;
    }

    public function getPub_titulo()
    {
        return $this->pub_titulo;
    }

    public function getPub_extracto()
    {
        return $this->pub_extracto;
    }

    public function getPub_detalle()
    {
        return $this->pub_detalle;
    }

    public function getPub_imagen1()
    {
        return $this->pub_imagen1;
    }

    public function getPub_imagen2()
    {
        return $this->pub_imagen2;
    }

    public function getPub_orden()
    {
        return $this->pub_orden;
    }

    public function getPub_categoria()
    {
        return $this->pub_categoria;
    }

    public function getLastkey_date()
    {
        return $this->lastkey_date;
    }

    public function setPub_id($pub_id)
    {
        $this->pub_id = $pub_id;
    }

    public function setPub_pagina($pub_pagina)
    {
        $this->pub_pagina = $pub_pagina;
    }

    public function setPub_seccion($pub_seccion)
    {
        $this->pub_seccion = $pub_seccion;
    }

    public function setPub_titulo($pub_titulo)
    {
        $this->pub_titulo = $pub_titulo;
    }

    public function setPub_extracto($pub_extracto)
    {
        $this->pub_extracto = $pub_extracto;
    }

    public function setPub_detalle($pub_detalle)
    {
        $this->pub_detalle = $pub_detalle;
    }

    public function setPub_imagen1($pub_imagen1)
    {
        $this->pub_imagen1 = $pub_imagen1;
    }

    public function setPub_imagen2($pub_imagen2)
    {
        $this->pub_imagen2 = $pub_imagen2;
    }

    public function setPub_orden($pub_orden)
    {
        $this->pub_orden = $pub_orden;
    }

    public function setPub_categoria($pub_categoria)
    {
        $this->pub_categoria = $pub_categoria;
    }

    public function setLastkey_date($lastkey_date)
    {
        $this->lastkey_date = $lastkey_date;
    }
}
?>