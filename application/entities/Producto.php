<?php 
namespace entities;

class Producto
{
    private $pro_id;
    private $pro_tipo;
    private $pro_subtipo;
    private $pro_codigo;
    private $pro_nombre;
    private $pro_caracteristicas;
    private $pro_palabras;
    private $pro_fob;
    private $pro_costo;
    private $pro_precio;
    private $pro_imagen;
    private $pro_stock;
    private $pro_cantidadminima;
    private $pro_resumen;
    private $pro_especificaciones;
    
    public function getPro_id()
    {
        return $this->pro_id;
    }

    public function getPro_tipo()
    {
        return $this->pro_tipo;
    }

    public function getPro_subtipo()
    {
        return $this->pro_subtipo;
    }

    public function getPro_codigo()
    {
        return $this->pro_codigo;
    }

    public function getPro_nombre()
    {
        return $this->pro_nombre;
    }

    public function getPro_caracteristicas()
    {
        return $this->pro_caracteristicas;
    }

    public function getPro_palabras()
    {
        return $this->pro_palabras;
    }

    public function getPro_fob()
    {
        return $this->pro_fob;
    }

    public function getPro_costo()
    {
        return $this->pro_costo;
    }

    public function getPro_precio()
    {
        return $this->pro_precio;
    }

    public function getPro_imagen()
    {
        return $this->pro_imagen;
    }

    public function getPro_stock()
    {
        return $this->pro_stock;
    }

    public function getPro_cantidadminima()
    {
        return $this->pro_cantidadminima;
    }

    public function getPro_resumen()
    {
        return $this->pro_resumen;
    }

    public function getPro_especificaciones()
    {
        return $this->pro_especificaciones;
    }

    public function setPro_id($pro_id)
    {
        $this->pro_id = $pro_id;
    }

    public function setPro_tipo($pro_tipo)
    {
        $this->pro_tipo = $pro_tipo;
    }

    public function setPro_subtipo($pro_subtipo)
    {
        $this->pro_subtipo = $pro_subtipo;
    }

    public function setPro_codigo($pro_codigo)
    {
        $this->pro_codigo = $pro_codigo;
    }

    public function setPro_nombre($pro_nombre)
    {
        $this->pro_nombre = $pro_nombre;
    }

    public function setPro_caracteristicas($pro_caracteristicas)
    {
        $this->pro_caracteristicas = $pro_caracteristicas;
    }

    public function setPro_palabras($pro_palabras)
    {
        $this->pro_palabras = $pro_palabras;
    }

    public function setPro_fob($pro_fob)
    {
        $this->pro_fob = $pro_fob;
    }

    public function setPro_costo($pro_costo)
    {
        $this->pro_costo = $pro_costo;
    }

    public function setPro_precio($pro_precio)
    {
        $this->pro_precio = $pro_precio;
    }

    public function setPro_imagen($pro_imagen)
    {
        $this->pro_imagen = $pro_imagen;
    }

    public function setPro_stock($pro_stock)
    {
        $this->pro_stock = $pro_stock;
    }

    public function setPro_cantidadminima($pro_cantidadminima)
    {
        $this->pro_cantidadminima = $pro_cantidadminima;
    }

    public function setPro_resumen($pro_resumen)
    {
        $this->pro_resumen = $pro_resumen;
    }

    public function setPro_especificaciones($pro_especificaciones)
    {
        $this->pro_especificaciones = $pro_especificaciones;
    } 
}
