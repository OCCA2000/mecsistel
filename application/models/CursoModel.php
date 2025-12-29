<?php
namespace models;
include_once APP.'entities/Curso.php';
use entities\Curso;
class CursoModel
{
    private $connetion;
    function __construct($con) {
        $this->connetion=$con;
    }
    
    public function getCursos()
    {
        $sql = "SELECT * from curso where IS_ACTIVE_YN=1 and IS_DELETED_YN=0";
        $result = mysqli_query($this->connetion, $sql);
        $records = array();

        while ($record = mysqli_fetch_array($result))
        {
            $objectCurso = new Curso();
            $objectCurso->setCur_id($record['CUR_ID']) ;
            $objectCurso->setCur_nombre($record['CUR_NOMBRE']);
            $objectCurso->setCur_titulo($record['CUR_TITULO']);
            $objectCurso->setCur_extracto($record['CUR_EXTRACTO']);
            $objectCurso->setCur_detalle($record['CUR_DETALLE']);
            $objectCurso->setCur_imagen1($record['CUR_IMAGEN1']);
            $objectCurso->setCur_imagen2($record['CUR_IMAGEN2']);
            $objectCurso->setCur_video($record['CUR_VIDEO']);
            $objectCurso->setCur_precio($record['CUR_PRECIO']);
            array_push($records,$objectCurso);
        }
        
        return $records;
    }
    public function getCurso($id)
    {
        $sql = "SELECT * from curso where CUR_ID=".$id;
        $result = mysqli_query($this->connetion, $sql);
        $record = mysqli_fetch_array($result);
        $objectCurso = new Curso();
        $objectCurso->setCur_id($record['CUR_ID']) ;
        $objectCurso->setCur_nombre($record['CUR_NOMBRE']);
        $objectCurso->setCur_titulo($record['CUR_TITULO']);
        $objectCurso->setCur_extracto($record['CUR_EXTRACTO']);
        $objectCurso->setCur_detalle($record['CUR_DETALLE']);
        $objectCurso->setCur_imagen1($record['CUR_IMAGEN1']);
        $objectCurso->setCur_imagen2($record['CUR_IMAGEN2']);
        $objectCurso->setCur_video($record['CUR_VIDEO']);
        $objectCurso->setCur_precio($record['CUR_PRECIO']);
        return $objectCurso;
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

