<?php
namespace controllers;

use core\Controller;
use models\ContactoModel;
use entities\Contacto;

class ContactoController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->loadModel("ContactoModel.php");
        // create new "model" (and pass the database connection)
        $this->con = $this->connectDb();
        $this->model = new ContactoModel($this->con);
    }
    
    public function __destruct()
    {
        $this->disconnectDb($this->con);
    }
    
    public function index()
    {
        $titulo="MECSISTEL | Contacto";
        $contacto = $this;
        require_once '../application/views/cabeza.php';
        require_once '../application/views/contacto.php';
        require_once '../application/views/pie.php';
    }

    public function validar($nombre,$correo,$tema)
    {
        $errores=array();

        if (!preg_match('/^[A-ZÁÉÍÓÚÑ ]+$/', strtoupper($nombre)))
            array_push($errores,0);
        else
            array_push($errores,1);

        if (!preg_match('/[-0-9a-zA-Z.+_]+@[-0-9a-zA-Z.+_]+.[a-zA-Z]{2,4}/', $correo))
            array_push($errores,0);
        else
            array_push($errores,1);

        if ($tema=="")
            array_push($errores,0);
        else
            array_push($errores,1);

        return $errores;
    }

    public function registrar($nombre,$correo,$tema)
    {
        $this->model->guardar($nombre,$correo,$tema);
    }
}