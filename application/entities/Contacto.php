<?php 
namespace entities;

class Contacto
{
    private $con_id;
    private $con_nombre;
    private $con_email;
    private $con_telefono;
    private $con_empresa;
    private $con_tema;
    
    public function getCon_id()
    {
        return $this->con_id;
    }

    public function getCon_nombre()
    {
        return $this->con_nombre;
    }

    public function getCon_email()
    {
        return $this->con_email;
    }

    public function getCon_telefono()
    {
        return $this->con_telefono;
    }

    public function getCon_empresa()
    {
        return $this->con_empresa;
    }

    public function getCon_tema()
    {
        return $this->con_tema;
    }

    public function setCon_id($con_id)
    {
        $this->con_id = $con_id;
    }

    public function setCon_nombre($con_nombre)
    {
        $this->con_nombre = $con_nombre;
    }

    public function setCon_email($con_email)
    {
        $this->con_email = $con_email;
    }

    public function setCon_telefono($con_telefono)
    {
        $this->con_telefono = $con_telefono;
    }

    public function setCon_empresa($con_empresa)
    {
        $this->con_empresa = $con_empresa;
    }

    public function setCon_tema($con_tema)
    {
        $this->con_tema = $con_tema;
    }
}