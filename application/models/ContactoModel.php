<?php
namespace models;
include_once APP.'entities/Contacto.php';
use entities\Contacto;
class ContactoModel
{
    private $connetion;
    function __construct($con) {
        $this->connetion=$con;
    }
    
    public function guardar($nombre,$correo,$tema)
    {
        $result = false;
        $sql = "insert into contacto(CON_NOMBRE, CON_EMAIL, CON_TEMA) values(?,?,?)";
        $query = mysqli_prepare($this->connetion, $sql);
        mysqli_stmt_bind_param($query, "sss", $val1, $val2, $val3);
        $val1 = $nombre;
        $val2 = $correo;
        $val3 = $tema;
        mysqli_stmt_execute($query);
        if (mysqli_affected_rows($this->connetion) > 0) 
        {
            $result=true;
        }
        return $result;
    }
}