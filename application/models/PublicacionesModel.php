<?php
namespace models;
include_once APP.'entities/Publicaciones.php';
use entities\Publicaciones;
class PublicacionesModel
{
    private $connetion;
    function __construct($con) {
        $this->connetion=$con;
    }
    
    public function getPublicaciones()
    {
        $sql = "SELECT * from publicacion where IS_ACTIVE_YN=1 and IS_DELETED_YN=0 ORDER BY CREATION_DATE DESC";
        $result = mysqli_query($this->connetion, $sql);
        $records = array();

        while ($record = mysqli_fetch_array($result))
        {
            $objectPublicacion = new Publicaciones();
            $objectPublicacion->setPub_id($record['PUB_ID']);
            $objectPublicacion->setPub_pagina($record['PUB_PAGINA']);
            $objectPublicacion->setPub_seccion($record['PUB_SECCION']);
            $objectPublicacion->setPub_titulo($record['PUB_TITULO']);
            $objectPublicacion->setPub_extracto($record['PUB_EXTRACTO']);
            $objectPublicacion->setPub_detalle($record['PUB_DETALLE']);
            $objectPublicacion->setPub_imagen1($record['PUB_IMAGEN1']);
            $objectPublicacion->setPub_imagen2($record['PUB_IMAGEN2']);
            $objectPublicacion->setLastkey_date($record['LASTKEY_DATE']);
            array_push($records,$objectPublicacion);
        }
        
        return $records;
    }
    
    public function getPublicacion($id){
        $sql = "SELECT * from publicacion where PUB_ID=".$id;
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        $objectPublicacion = new Publicaciones();
        $objectPublicacion->setPub_id($record['PUB_ID']);
        $objectPublicacion->setPub_pagina($record['PUB_PAGINA']);
        $objectPublicacion->setPub_seccion($record['PUB_SECCION']);
        $objectPublicacion->setPub_titulo($record['PUB_TITULO']);
        $objectPublicacion->setPub_extracto($record['PUB_EXTRACTO']);
        $objectPublicacion->setPub_detalle($record['PUB_DETALLE']);
        $objectPublicacion->setPub_imagen1($record['PUB_IMAGEN1']);
        $objectPublicacion->setPub_imagen2($record['PUB_IMAGEN2']);
        $objectPublicacion->setLastkey_date($record['LASTKEY_DATE']);
        return $objectPublicacion;
    }

    public function getUltimaPublicacion(){
        $sql = "SELECT * from publicacion where IS_ACTIVE_YN=1 and IS_DELETED_YN=0 ORDER BY CREATION_DATE DESC LIMIT 1";
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        $objectPublicacion = new Publicaciones();
        $objectPublicacion->setPub_id($record['PUB_ID']);
        $objectPublicacion->setPub_pagina($record['PUB_PAGINA']);
        $objectPublicacion->setPub_seccion($record['PUB_SECCION']);
        $objectPublicacion->setPub_titulo($record['PUB_TITULO']);
        $objectPublicacion->setPub_extracto($record['PUB_EXTRACTO']);
        $objectPublicacion->setPub_detalle($record['PUB_DETALLE']);
        $objectPublicacion->setPub_imagen1($record['PUB_IMAGEN1']);
        $objectPublicacion->setPub_imagen2($record['PUB_IMAGEN2']);
        $objectPublicacion->setLastkey_date($record['LASTKEY_DATE']);
        return $objectPublicacion;
    }

    public function getUltimoValor(){
        $sql = "SELECT * from publicacion where IS_ACTIVE_YN=1 and IS_DELETED_YN=0 ORDER BY CREATION_DATE DESC LIMIT 1";
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        return $record['PUB_ID'];
    }

    public function getComprobarValor($valor){
        $sql = "SELECT * from publicacion where PUB_ID=".$valor;
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        return array($record['IS_ACTIVE_YN'],$record['IS_DELETED_YN']);
    }

    public function getCategorias()
    {
        $sql = "SELECT DIC_VALOR from diccionario where ref_id = 17 and IS_ACTIVE_YN=1 and IS_DELETED_YN=0";
        $result = mysqli_query($this->connetion, $sql);
        $valores = array();

        while ($record = mysqli_fetch_array($result))
        {
            array_push($valores,$record['DIC_VALOR']);
        }
        
        return $valores;
    }

    public function getIDCategorias()
    {
        $sql = "SELECT DIC_ID from diccionario where ref_id = 17 and IS_ACTIVE_YN=1 and IS_DELETED_YN=0";
        $result = mysqli_query($this->connetion, $sql);
        $valores = array();

        while ($record = mysqli_fetch_array($result))
        {
            array_push($valores,$record['DIC_ID']);
        }
        
        return $valores;
    }

    
    public function save($product){
        $result = false;
        $sql = "insert into product(description, price, status) values(?,?,?)";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "sds", $val1, $val2, $val3);
        $val1 = $product->getDescription();
        $val2 = $product->getPrice();
        $val3 = $product->getStatus();
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) {
            $result=true;
        }
        return $result;
    }
    public function update($product){
        $result = false;
        $sql = "update product set description = ?, price = ?, status = ? where id=?";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "sdsi", $val1, $val2, $val3, $val4);
        $val1 = $product->getDescription();
        $val2 = $product->getPrice();
        $val3 = $product->getStatus();
        $val4 = $product->getId();
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) {
            $result=true;
        }
        return $result;
    }
    //DELETE FROM `product` WHERE 0
    public function delete($product){
        $result = false;
        $sql = "DELETE FROM product where id=?";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "i", $val1);
        $val1 = $product->getId();
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) {
            $result=true;
        }
        return $result;
    }
}

