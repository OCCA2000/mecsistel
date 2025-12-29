<?php 
namespace entities;

class Pedidos
{
    private $ped_id;
    private $ped_nombre;
    private $ped_telefono;
    private $ped_correo;
    
    public function getPed_id()
    {
        return $this->ped_id;
    }

    public function getPed_nombre()
    {
        return $this->ped_nombre;
    }

    public function getPed_telefono()
    {
        return $this->ped_telefono;
    }

    public function getPed_correo()
    {
        return $this->ped_correo;
    }

    public function setPed_id($ped_id)
    {
        $this->ped_id = $ped_id;
    }

    public function setPed_nombre($ped_nombre)
    {
        $this->ped_nombre = $ped_nombre;
    }

    public function setPed_telefono($ped_telefono)
    {
        $this->ped_telefono = $ped_telefono;
    }

    public function setPed_correo($ped_correo)
    {
        $this->ped_correo = $ped_correo;
    }
}