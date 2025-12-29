<?php
namespace models;
include_once APP.'entities/User.php';
use entities\User;
class UserModel
{
    private $connetion;
    function __construct($con) {
        $this->connetion=$con;
    }
    public function getAllUsers(){
        $sql = "SELECT * from product where status='A'";
        $result = mysqli_query($this->connetion, $sql);
        $records = array();

        while ($record = mysqli_fetch_array($result)) {
            $objectProduct = new Product();
            $objectProduct->setId($record['id']) ;
            $objectProduct->setDescription($record['description']);
            $objectProduct->setPrice($record['price']);
            $objectProduct->setStatus($record['status']);
            array_push($records,$objectProduct);
        }
        
        return $records;
    }
    public function getUser($usuario,$clave){
        $sql = "SELECT * from usuario where usuario='".$usuario."' and clave = password('".$clave."')";
        $result = mysqli_query($this->connetion, $sql);
        //$records = array();
        
            $record = mysqli_fetch_array($result);
            $objectUser = new User();
            $objectUser->setId($record['id']) ;
            $objectUser->setUsername($record['usuario']);
            $objectUser->setPassword($record['clave']);
            $objectUser->setId_employee($record['idempleado']);
            $objectUser->setId_role($record['idperfil']);
            //array_push($records,$objectUser);
        
        
            return $objectUser;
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

