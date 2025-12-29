<?php 
namespace entities;

class Diccionario
{
    private $dic_id;
    private $ref_id;
    private $dic_valor;
    private $dic_codigo;
    private $dic_palabras;

    public function getDic_id()
    {
        return $this->dic_id;
    }

    public function getRef_id()
    {
        return $this->ref_id;
    }

    public function getDic_valor()
    {
        return $this->dic_valor;
    }

    public function getDic_codigo()
    {
        return $this->dic_codigo;
    }
    
    public function getDic_palabras()
    {
        return $this->dic_palabras;
    }

    public function setDic_id($dic_id)
    {
        $this->dic_id = $dic_id;
    }

    public function setRef_id($ref_id)
    {
        $this->ref_id = $ref_id;
    }

    public function setDic_valor($dic_valor)
    {
        $this->dic_valor = $dic_valor;
    }

    public function setDic_codigo($dic_codigo)
    {
        $this->dic_codigo = $dic_codigo;
    }

    public function setDic_palabras($dic_palabras)
    {
        $this->dic_palabras = $dic_palabras;
    }    
    
}
