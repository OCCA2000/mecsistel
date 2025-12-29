<?php
namespace controllers;

use core\Controller;
use models\UserModel;

class UserController extends Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->loadModel("UserModel.php");
        // create new "model" (and pass the database connection)
        $this->con = $this->connectDb();
        $this->model = new UserModel($this->con);
    }
    
    public function index($result = "")
    {
        //$recordsProducts = $this->model->getAllProducts();
        $r=$result;
        require_once '../application/views/user/login.php';
    }
    
    public function login()
    {
        $result="";
        if(isset($_POST['txtUsuario'],$_POST['txtClave']))
        {
            $recordUser = $this->model->getUser($_POST['txtUsuario'],$_POST['txtClave']);
            session_start();
            $_SESSION['user'] = $recordUser->getUsername();
            $_SESSION['id_role'] = $recordUser->getId_role();
            $_SESSION['id_employee'] = $recordUser->getId_employee();
            $_SESSION['status'] = $recordUser->getStatus();
            $_SESSION['user'] = $recordUser->getUsername();
            $_SESSION['user'] = $recordUser->getUsername();
            require_once APP.'controllers/DefaultController.php';
            $defaultController=new DefaultController();
            $defaultController->index();
        }
        else 
        {
            $result="Ingrese usuario y clave.";
            $this->index($result);
        }
    }
    
    public function logout(){
        $result="";
        session_start();
        unset($_SESSION);
        session_destroy();
        $result="Sesi&oacute;n cerrada";
        $this->index($result);
    }
}

